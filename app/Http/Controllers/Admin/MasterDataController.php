<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Category;
use App\Models\VehicleBrand;
use App\Models\VehicleModel;
use App\Models\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Data master: kategori suku cadang dan kendaraan. Data yang sudah dipakai tidak bisa dihapus. */
class MasterDataController extends Controller
{
    public function categories()
    {
        return view('admin.master.categories', [
            'parents' => Category::whereNull('parent_id')
                ->with(['children' => fn ($q) => $q->withCount('products')->orderBy('name')])
                ->withCount('children')->orderBy('name')->get(),
        ]);
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'parent_id' => ['nullable', Rule::exists('categories', 'id')->whereNull('parent_id')],
        ], [], ['parent_id' => 'kategori induk']);

        $parent = isset($data['parent_id']) ? Category::find($data['parent_id']) : null;
        $slug = Str::slug(($parent ? $parent->name.' ' : '').$data['name']);
        if (Category::where('slug', $slug)->exists()) {
            return back()->withInput()->withErrors(['name' => 'Kategori dengan nama ini sudah ada.']);
        }
        $category = Category::create($data + ['slug' => $slug]);
        AdminActivityLog::record('tambah_kategori', $category, null, ['nama' => $category->name]);

        return back()->with('status', 'Kategori "'.$category->name.'" ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:80']]);
        $old = $category->name;
        $category->update($data);
        AdminActivityLog::record('ubah_kategori', $category, ['nama' => $old], ['nama' => $category->name]);

        return back()->with('status', 'Kategori diganti nama menjadi "'.$category->name.'".');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->products()->withTrashed()->exists() || $category->children()->exists()) {
            return back()->withErrors(['category' => '"'.$category->name.'" masih dipakai barang atau punya subkategori, jadi tidak bisa dihapus.']);
        }
        AdminActivityLog::record('hapus_kategori', $category, ['nama' => $category->name]);
        $category->delete();

        return back()->with('status', 'Kategori dihapus.');
    }

    public function vehicles(Request $request)
    {
        $brand = $request->query('merek');

        return view('admin.master.vehicles', [
            'types' => VehicleType::orderBy('id')->get(),
            'brands' => VehicleBrand::withCount('models')->orderBy('name')->get(),
            'models' => VehicleModel::with(['brand', 'type'])
                ->when($brand, fn ($q) => $q->where('vehicle_brand_id', $brand))
                ->withCount(['compatibilities' => fn ($q) => $q])
                ->get()->sortBy(fn ($m) => $m->brand->name.' '.$m->name),
            'brandFilter' => $brand,
        ]);
    }

    public function storeBrand(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:60', 'unique:vehicle_brands,name']], [], ['name' => 'nama merek']);
        $brand = VehicleBrand::create($data);
        AdminActivityLog::record('tambah_merek', $brand, null, ['nama' => $brand->name]);

        return back()->with('status', 'Merek "'.$brand->name.'" ditambahkan.');
    }

    private function modelRules(?VehicleModel $model = null): array
    {
        return [
            'vehicle_type_id' => ['required', 'exists:vehicle_types,id'],
            'vehicle_brand_id' => ['required', 'exists:vehicle_brands,id'],
            'name' => ['required', 'string', 'max:80', Rule::unique('vehicle_models', 'name')
                ->where(fn ($q) => $q->where('vehicle_brand_id', request('vehicle_brand_id'))->where('vehicle_type_id', request('vehicle_type_id')))
                ->ignore($model?->id)],
            'year_start' => ['required', 'integer', 'between:1960,'.(now()->year + 1)],
            'year_end' => ['nullable', 'integer', 'between:1960,'.(now()->year + 1), 'gte:year_start'],
        ];
    }

    private function modelNames(): array
    {
        return ['vehicle_type_id' => 'jenis', 'vehicle_brand_id' => 'merek', 'name' => 'nama model', 'year_start' => 'tahun mulai produksi', 'year_end' => 'tahun akhir produksi'];
    }

    public function storeModel(Request $request)
    {
        $model = VehicleModel::create($request->validateWithBag('modelBaru', $this->modelRules(), [], $this->modelNames()));
        AdminActivityLog::record('tambah_model_kendaraan', $model, null, $model->only(['name', 'year_start', 'year_end']));

        return back()->with('status', 'Model "'.$model->name.'" ditambahkan.');
    }

    public function updateModel(Request $request, VehicleModel $model)
    {
        $data = $request->validateWithBag('model'.$model->id, $this->modelRules($model), [], $this->modelNames());
        $old = $model->only(['name', 'year_start', 'year_end']);
        $model->update($data);
        AdminActivityLog::record('ubah_model_kendaraan', $model, $old, $model->only(['name', 'year_start', 'year_end']));

        return back()->with('status', 'Model "'.$model->name.'" diperbarui.');
    }

    public function destroyModel(VehicleModel $model)
    {
        if ($model->compatibilities()->exists() || \App\Models\UserVehicle::where('vehicle_model_id', $model->id)->exists()) {
            return back()->withErrors(['model' => '"'.$model->name.'" masih dipakai di listing atau kendaraan pengguna, jadi tidak bisa dihapus.']);
        }
        AdminActivityLog::record('hapus_model_kendaraan', $model, $model->only(['name']));
        $model->delete();

        return back()->with('status', 'Model kendaraan dihapus.');
    }
}
