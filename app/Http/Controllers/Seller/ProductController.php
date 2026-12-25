<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\VehicleModel;
use App\Support\ImageStore;
use App\Support\Label;
use App\Support\VehicleOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    private const REQUIRED_ANGLES = ['depan', 'belakang_samping', 'detail'];

    private function own(Request $request, Product $product): void
    {
        abort_unless($product->store_id === $request->user()->store->id, 404);
    }

    public function index(Request $request)
    {
        $status = $request->query('status');
        $store = $request->user()->store;

        return view('seller.products.index', [
            'products' => $store->products()
                ->when($status && isset(Label::PRODUCT_STATUS[$status]), fn ($q) => $q->where('status', $status))
                ->with(['coverImage', 'latestModeration'])
                ->latest('updated_at')->paginate(15)->withQueryString(),
            'counts' => $store->products()->selectRaw('status, COUNT(*) AS jumlah')->groupBy('status')->pluck('jumlah', 'status'),
            'status' => $status,
            'store' => $store,
        ]);
    }

    public function create(Request $request)
    {
        return view('seller.products.form', $this->formData($request, new Product(['stock' => 1])));
    }

    public function edit(Request $request, Product $product)
    {
        $this->own($request, $product);
        abort_unless($product->isEditableBySeller(), 403, 'Listing yang diturunkan admin tidak bisa diubah.');
        $product->load(['images', 'compatibilities', 'latestModeration']);

        return view('seller.products.form', $this->formData($request, $product));
    }

    private function formData(Request $request, Product $product): array
    {
        return [
            'product' => $product,
            'store' => $request->user()->store,
            'categories' => Category::with('children')->whereNull('parent_id')->orderBy('name')->get(),
            'vehicles' => VehicleOptions::payload(),
        ];
    }

    private function rules(?Product $product): array
    {
        $isNew = $product === null;
        $rules = [
            'name' => ['required', 'string', 'min:5', 'max:150'],
            'category_id' => ['required', Rule::exists('categories', 'id')->whereNotNull('parent_id')],
            'part_brand' => ['nullable', 'string', 'max:80'],
            'part_number' => ['nullable', 'string', 'max:60'],
            'description' => ['required', 'string', 'min:30', 'max:3000'],
            'price' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:999'],
            'condition_grade' => ['required', Rule::in(array_keys(Label::CONDITION))],
            'has_defects' => ['required', 'in:0,1'],
            'defect_notes' => ['required_if:has_defects,1', 'nullable', 'string', 'min:10', 'max:1000'],
            'completeness' => ['required', 'string', 'min:3', 'max:255'],
            'functional_status' => ['required', Rule::in(array_keys(Label::FUNCTIONAL))],
            'compat' => ['required', 'array', 'min:1', 'max:10'],
            'compat.*.vehicle_model_id' => ['required', 'exists:vehicle_models,id'],
            'compat.*.year_start' => ['required', 'integer', 'between:1970,2100'],
            'compat.*.year_end' => ['nullable', 'integer', 'between:1970,2100', 'gte:compat.*.year_start'],
            'photos' => ['array'],
            'extra_photos' => ['nullable', 'array', 'max:5'],
            'extra_photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
        ];

        // Foto 3 sisi wajib. Saat mengubah listing, foto lama boleh dipakai lagi.
        foreach (self::REQUIRED_ANGLES as $angle) {
            $has = $product?->images->firstWhere('angle', $angle);
            $rules["photos.$angle"] = [$isNew || ! $has ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'defect_notes.required_if' => 'Uraikan cacatnya: letak, ukuran, dan seberapa parah.',
            'compat.required' => 'Tambahkan minimal satu kendaraan yang cocok.',
            'compat.*.year_end.gte' => 'Tahun akhir tidak boleh lebih kecil dari tahun awal.',
            'photos.*.required' => 'Foto :attribute wajib diunggah.',
            'description.min' => 'Deskripsi minimal 30 karakter. Ceritakan asal barang dan kondisinya.',
            'category_id.exists' => 'Pilih subkategori, bukan kategori induknya.',
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(null), $this->messages(), $this->photoAttributes());
        $this->checkCompatYears($data['compat']);
        $store = $request->user()->store;
        $submit = $request->input('intent') === 'ajukan';

        if ($submit && ! $store->isVerified()) {
            throw ValidationException::withMessages(['intent' => 'Listing baru bisa diajukan setelah verifikasi penjual disetujui. Simpan sebagai draf dulu.']);
        }

        $product = DB::transaction(function () use ($store, $data, $request, $submit) {
            $product = $store->products()->create($this->attributes($data) + [
                'slug' => $this->slug($data['name']),
                'status' => $submit ? 'menunggu_moderasi' : 'draf',
                'submitted_at' => $submit ? now() : null,
            ]);
            $this->syncCompat($product, $data['compat']);
            $this->syncPhotos($product, $request);

            return $product;
        });

        return redirect()->route('seller.products.index')->with('status', $submit
            ? '"'.$product->name.'" masuk antrean moderasi. Admin menargetkan pemeriksaan 1x24 jam.'
            : '"'.$product->name.'" disimpan sebagai draf.');
    }

    public function update(Request $request, Product $product)
    {
        $this->own($request, $product);
        abort_unless($product->isEditableBySeller(), 403);
        $product->load(['images', 'compatibilities']);

        $data = $request->validate($this->rules($product), $this->messages(), $this->photoAttributes());
        $this->checkCompatYears($data['compat']);

        DB::transaction(function () use ($product, $data, $request) {
            $attrs = $this->attributes($data);
            $product->fill($attrs);

            // Perubahan data kondisi, foto, atau kecocokan mengembalikan listing ke moderasi.
            $compatChanged = $this->compatSignature($product->compatibilities->toArray()) !== $this->compatSignature($data['compat']);
            $photoChanged = collect($request->file('photos', []))->filter()->isNotEmpty()
                || ! empty($request->file('extra_photos')) || ! empty($data['remove_images']);
            $moderatedChanged = collect(Product::MODERATED_FIELDS)->contains(fn ($f) => $product->isDirty($f));

            if (in_array($product->status, ['tayang', 'nonaktif', 'habis'], true) && ($compatChanged || $photoChanged || $moderatedChanged)) {
                $product->status = 'menunggu_moderasi';
                $product->submitted_at = now();
                $product->published_at = null;
                session()->flash('status', 'Perubahan disimpan. Karena data kondisi, foto, atau kecocokan berubah, listing kembali ke antrean moderasi.');
            } elseif (in_array($product->status, ['draf', 'ditolak'], true) && $request->input('intent') === 'ajukan') {
                if (! $request->user()->store->isVerified()) {
                    throw ValidationException::withMessages(['intent' => 'Listing hanya bisa diajukan oleh penjual terverifikasi.']);
                }
                $product->status = 'menunggu_moderasi';
                $product->submitted_at = now();
                session()->flash('status', '"'.$product->name.'" disimpan dan masuk antrean moderasi.');
            } elseif ($product->status === 'tayang' && $product->stock === 0) {
                $product->status = 'habis';
            } elseif ($product->status === 'habis' && $product->stock > 0) {
                $product->status = 'tayang';
            }

            $product->save();
            if ($compatChanged) {
                $this->syncCompat($product, $data['compat']);
            }
            $this->syncPhotos($product, $request);
        });

        return redirect()->route('seller.products.index')->with('status', session('status') ?? 'Perubahan "'.$product->name.'" disimpan.');
    }

    public function submit(Request $request, Product $product)
    {
        $this->own($request, $product);
        $store = $request->user()->store;

        if (! $store->isVerified()) {
            return back()->withErrors(['intent' => 'Ajukan verifikasi penjual dulu. Listing hanya bisa diajukan oleh penjual terverifikasi.']);
        }
        abort_unless(in_array($product->status, ['draf', 'ditolak'], true), 409);

        $missing = collect(self::REQUIRED_ANGLES)->reject(fn ($a) => $product->images()->where('angle', $a)->exists());
        if ($missing->isNotEmpty()) {
            return back()->withErrors(['photos' => 'Foto belum lengkap: '.$missing->map(fn ($a) => Label::ANGLE[$a])->join(', ').'.']);
        }

        $product->update(['status' => 'menunggu_moderasi', 'submitted_at' => now()]);

        return back()->with('status', '"'.$product->name.'" diajukan ke moderasi.');
    }

    public function deactivate(Request $request, Product $product)
    {
        $this->own($request, $product);
        abort_unless($product->status === 'tayang', 409);
        $product->update(['status' => 'nonaktif']);

        return back()->with('status', '"'.$product->name.'" ditarik dari katalog. Bisa ditayangkan lagi kapan saja tanpa moderasi ulang.');
    }

    public function activate(Request $request, Product $product)
    {
        $this->own($request, $product);
        abort_unless($product->status === 'nonaktif', 409);
        $product->update(['status' => $product->stock > 0 ? 'tayang' : 'habis']);

        return back()->with('status', '"'.$product->name.'" tayang lagi.');
    }

    public function destroy(Request $request, Product $product)
    {
        $this->own($request, $product);
        abort_unless(in_array($product->status, ['draf', 'ditolak', 'nonaktif'], true), 409, 'Tarik listing dulu sebelum menghapus.');
        $product->delete();

        return redirect()->route('seller.products.index')->with('status', '"'.$product->name.'" dihapus.');
    }

    private function attributes(array $data): array
    {
        // Browser mengirim baris baru textarea sebagai CRLF. Disamakan dulu jadi LF supaya teks yang tidak diubah
        // tidak terbaca "berubah" dan memicu moderasi ulang.
        $nl = fn (?string $t) => $t === null ? null : str_replace("\r\n", "\n", $t);
        $data['description'] = $nl($data['description']);
        $data['defect_notes'] = $nl($data['defect_notes'] ?? null);

        return [
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'part_brand' => $data['part_brand'] ?? null,
            'part_number' => $data['part_number'] ?? null,
            'description' => $data['description'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'condition_grade' => $data['condition_grade'],
            'has_defects' => $data['has_defects'] === '1',
            'defect_notes' => $data['has_defects'] === '1' ? $data['defect_notes'] : null,
            'completeness' => $data['completeness'],
            'functional_status' => $data['functional_status'],
        ];
    }

    private function photoAttributes(): array
    {
        return collect(Label::ANGLE)->mapWithKeys(fn ($l, $k) => ["photos.$k" => strtolower($l)])->all();
    }

    /** Tahun kecocokan harus berada di masa produksi model kendaraannya. */
    private function checkCompatYears(array $rows): void
    {
        $models = VehicleModel::whereIn('id', array_column($rows, 'vehicle_model_id'))->get()->keyBy('id');
        $errors = [];
        foreach ($rows as $i => $row) {
            $m = $models[$row['vehicle_model_id']];
            $end = $row['year_end'] ?? null;
            if ($row['year_start'] < $m->year_start || ($m->year_end && $row['year_start'] > $m->year_end)
                || ($end && $m->year_end && $end > $m->year_end)) {
                $errors["compat.$i.year_start"] = "{$m->name} diproduksi {$m->year_start} sampai ".($m->year_end ?? 'sekarang').'. Sesuaikan tahunnya.';
            }
        }
        if ($errors) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function compatSignature(array $rows): string
    {
        return collect($rows)->map(fn ($r) => $r['vehicle_model_id'].':'.$r['year_start'].':'.($r['year_end'] ?? ''))->sort()->join('|');
    }

    private function syncCompat(Product $product, array $rows): void
    {
        $product->compatibilities()->delete();
        foreach (collect($rows)->unique(fn ($r) => $r['vehicle_model_id'].':'.$r['year_start']) as $row) {
            $product->compatibilities()->create([
                'vehicle_model_id' => $row['vehicle_model_id'],
                'year_start' => $row['year_start'],
                'year_end' => $row['year_end'] ?? null,
            ]);
        }
    }

    private function syncPhotos(Product $product, Request $request): void
    {
        $dir = 'barang/'.$product->id;

        foreach ($request->input('remove_images', []) as $id) {
            $image = $product->images()->where('angle', 'lainnya')->find($id);
            if ($image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }
        }

        foreach (self::REQUIRED_ANGLES as $order => $angle) {
            $file = $request->file("photos.$angle");
            if (! $file) {
                continue;
            }
            $old = $product->images()->where('angle', $angle)->first();
            if ($old) {
                Storage::disk('public')->delete($old->path);
                $old->delete();
            }
            $saved = ImageStore::put($file, $dir);
            $product->images()->create($saved + ['angle' => $angle, 'sort_order' => $order]);
        }

        $existingExtra = $product->images()->where('angle', 'lainnya')->count();
        foreach (array_slice($request->file('extra_photos', []), 0, max(0, 5 - $existingExtra)) as $i => $file) {
            $saved = ImageStore::put($file, $dir);
            $product->images()->create($saved + ['angle' => 'lainnya', 'sort_order' => 10 + $existingExtra + $i]);
        }
    }

    private function slug(string $name): string
    {
        return Str::slug(Str::limit($name, 150, '')).'-'.Str::lower(Str::random(5));
    }
}
