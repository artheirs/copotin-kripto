@php
    use App\Support\Label;
    $isNew = ! $product->exists;
    $compat = old('compat', $isNew ? [['vehicle_model_id' => '', 'year_start' => '', 'year_end' => '']] : $product->compatibilities->map->only(['vehicle_model_id', 'year_start', 'year_end'])->values()->all());
    $imagesByAngle = $isNew ? collect() : $product->images->groupBy('angle');
    $init = [
        'name' => old('name', $product->name),
        'grade' => old('condition_grade', $product->condition_grade),
        'defects' => (string) old('has_defects', $isNew ? '' : (int) $product->has_defects),
        'defectNotes' => old('defect_notes', $product->defect_notes),
        'completeness' => old('completeness', $product->completeness),
        'functional' => old('functional_status', $product->functional_status),
        'compat' => $compat,
    ];
@endphp
<x-layouts.dashboard :title="$isNew ? 'Tambah barang' : 'Ubah barang'">
<script type="application/json" id="vehicle-data">@json($vehicles)</script>
<script>
    // Form listing: pratinjau lembar kondisi dan baris kecocokan kendaraan.
    window.productForm = (init) => ({
        ...init,
        models: JSON.parse(document.getElementById('vehicle-data').textContent).models,
        labels: @json(Label::CONDITION),
        levels: @json(Label::CONDITION_LEVEL),
        functionals: @json(Label::FUNCTIONAL),
        previews: {},
        addRow() { if (this.compat.length < 10) this.compat.push({ vehicle_model_id: '', year_start: '', year_end: '' }); },
        removeRow(i) { if (this.compat.length > 1) this.compat.splice(i, 1); },
        modelOf(row) { return this.models.find((m) => String(m.id) === String(row.vehicle_model_id)); },
        yearsOf(row) {
            const m = this.modelOf(row);
            if (!m) return [];
            const out = [];
            for (let y = m.year_end ?? new Date().getFullYear(); y >= m.year_start; y--) out.push(y);
            return out;
        },
        preview(event, key) {
            const file = event.target.files[0];
            if (this.previews[key]) URL.revokeObjectURL(this.previews[key]);
            this.previews[key] = file ? URL.createObjectURL(file) : null;
        },
    });
</script>

<nav class="crumbs" aria-label="Jejak"><a href="{{ route('seller.products.index') }}">Barang saya</a> / {{ $isNew ? 'Tambah barang' : $product->name }}</nav>
<div class="mt-4 flex flex-wrap items-end justify-between gap-4">
    <h1 class="title-1">{{ $isNew ? 'Tambah barang' : 'Ubah barang' }}</h1>
    @unless ($isNew)<x-badge :map="Label::PRODUCT_STATUS" :value="$product->status" />@endunless
</div>

@if (! $isNew && $product->status === 'ditolak' && $product->latestModeration)
    <div class="notice n-bad mt-6"><div><strong>Ditolak admin: {{ Label::REJECT_REASON[$product->latestModeration->reason_code] ?? '' }}</strong>{{ $product->latestModeration->note }} Perbaiki lalu ajukan ulang.</div></div>
@elseif (! $isNew && in_array($product->status, ['tayang', 'nonaktif', 'habis']))
    <div class="notice n-info mt-6"><div><strong>Aturan ubah listing</strong>Harga dan stok langsung berlaku. Mengubah data kondisi, foto, atau kecocokan kendaraan membuat listing kembali ke antrean moderasi.</div></div>
@endif

<form method="post" action="{{ $isNew ? route('seller.products.store') : route('seller.products.update', $product->id) }}" enctype="multipart/form-data"
      class="mt-8 grid items-start gap-8 xl:grid-cols-[minmax(0,1fr)_360px]" x-data="productForm(@js($init))" novalidate>
    @csrf
    @unless ($isNew) @method('put') @endunless

    <div class="grid gap-8">
        <section class="panel grid gap-4" aria-labelledby="b1">
            <h2 id="b1" class="title-3"><span class="num text-graphite">1.</span> Barang</h2>
            <x-field name="name" label="Nama barang" help="Sebut nama part dan kendaraannya, contoh: Lampu depan Vario 125." required>
                <input id="name" name="name" class="input" x-model="name" required aria-describedby="name-help">
            </x-field>
            <x-field name="category_id" label="Kategori" required>
                <select id="category_id" name="category_id" class="select" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $parent)
                        <optgroup label="{{ $parent->name }}">
                            @foreach ($parent->children as $child)<option value="{{ $child->id }}" @selected(old('category_id', $product->category_id) == $child->id)>{{ $child->name }}</option>@endforeach
                        </optgroup>
                    @endforeach
                </select>
            </x-field>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-field name="part_brand" label="Merek part (opsional)" help="contoh: AHM, Denso, aftermarket">
                    <input id="part_brand" name="part_brand" class="input" value="{{ old('part_brand', $product->part_brand) }}">
                </x-field>
                <x-field name="part_number" label="Nomor part (opsional)" help="Biasanya tercetak di bodi part.">
                    <input id="part_number" name="part_number" class="input num" value="{{ old('part_number', $product->part_number) }}">
                </x-field>
                <x-field name="price" label="Harga (Rp)" required>
                    <input id="price" name="price" type="number" inputmode="numeric" min="1000" step="500" class="input num" value="{{ old('price', $product->price) }}" required>
                </x-field>
                <x-field name="stock" label="Stok" required>
                    <input id="stock" name="stock" type="number" inputmode="numeric" min="0" max="999" class="input num" value="{{ old('stock', $product->stock) }}" required>
                </x-field>
            </div>
            <x-field name="description" label="Deskripsi" help="Asal barang, alasan dijual, dan hal lain yang perlu diketahui pembeli. Minimal 30 karakter." required>
                <textarea id="description" name="description" class="textarea" rows="5" required aria-describedby="description-help">{{ old('description', $product->description) }}</textarea>
            </x-field>
        </section>

        <section class="panel grid gap-5" aria-labelledby="b2">
            <h2 id="b2" class="title-3"><span class="num text-graphite">2.</span> Lembar kondisi</h2>
            <fieldset @class(['has-error' => $errors->has('condition_grade')])>
                <legend class="field-label mb-2">Tingkat kondisi <span class="req" aria-hidden="true">*</span></legend>
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach (Label::CONDITION as $key => $label)
                        <label class="choice"><input type="radio" name="condition_grade" value="{{ $key }}" x-model="grade"> <x-meter :grade="$key" /></label>
                    @endforeach
                </div>
                @error('condition_grade')<p class="error-text mt-1">{{ $message }}</p>@enderror
            </fieldset>
            <fieldset>
                <legend class="field-label mb-2">Ada cacat fisik? <span class="req" aria-hidden="true">*</span></legend>
                <div class="grid gap-2 sm:grid-cols-2">
                    <label class="choice"><input type="radio" name="has_defects" value="0" x-model="defects"> Tidak ada cacat</label>
                    <label class="choice"><input type="radio" name="has_defects" value="1" x-model="defects"> Ada cacat</label>
                </div>
                @error('has_defects')<p class="error-text mt-1">{{ $message }}</p>@enderror
            </fieldset>
            <div x-show="defects === '1'" x-cloak>
                <x-field name="defect_notes" label="Uraian cacat" help="Letak, ukuran, dan seberapa parah. Foto close-up cacatnya di bagian foto." required>
                    <textarea id="defect_notes" name="defect_notes" class="textarea" x-model="defectNotes" placeholder="contoh: baret halus 2 cm di sisi kiri mika, tidak tembus" aria-describedby="defect_notes-help"></textarea>
                </x-field>
            </div>
            <x-field name="completeness" label="Kelengkapan" help="Apa saja yang ikut: baut, soket, kabel, bracket." required>
                <input id="completeness" name="completeness" class="input" x-model="completeness" required aria-describedby="completeness-help">
            </x-field>
            <x-field name="functional_status" label="Status fungsi" required>
                <select id="functional_status" name="functional_status" class="select" x-model="functional" required>
                    <option value="">Pilih status fungsi</option>
                    @foreach (Label::FUNCTIONAL as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach
                </select>
            </x-field>
        </section>

        <section class="panel grid gap-4" aria-labelledby="b3">
            <div>
                <h2 id="b3" class="title-3"><span class="num text-graphite">3.</span> Foto</h2>
                <p class="mt-1 text-sm text-graphite">Tiga sisi wajib. JPG, PNG, atau WEBP, maks. 5 MB per foto. Foto besar diperkecil otomatis.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-3">
                @foreach (['depan', 'belakang_samping', 'detail'] as $angle)
                    @php $existing = $imagesByAngle->get($angle)?->first(); @endphp
                    <div @class(['field', 'has-error' => $errors->has("photos.$angle")])>
                        <span class="field-label">{{ Label::ANGLE[$angle] }} <span class="req" aria-hidden="true">*</span></span>
                        <label for="foto-{{ $angle }}" class="frame grid place-items-center rounded-[6px] border border-dashed border-line-strong text-center text-xs font-semibold text-graphite hover:border-ink">
                            <img x-show="previews['{{ $angle }}']" :src="previews['{{ $angle }}']" alt="Pratinjau {{ Label::ANGLE[$angle] }}" class="absolute inset-0 h-full w-full object-cover" x-cloak>
                            @if ($existing)
                                <img x-show="!previews['{{ $angle }}']" src="{{ $existing->url() }}" alt="{{ Label::ANGLE[$angle] }} saat ini" class="absolute inset-0 h-full w-full object-cover" width="{{ $existing->width }}" height="{{ $existing->height }}">
                            @else
                                <span x-show="!previews['{{ $angle }}']" class="grid justify-items-center gap-1 p-3"><x-icon name="upload" /> Pilih foto</span>
                            @endif
                        </label>
                        <input id="foto-{{ $angle }}" name="photos[{{ $angle }}]" type="file" accept="image/jpeg,image/png,image/webp" class="text-sm file:mr-3 file:rounded-[6px] file:border file:border-ink file:bg-surface file:px-3 file:py-2 file:font-semibold" @change="preview($event, '{{ $angle }}')">
                        @if ($existing)<p class="help">Biarkan kosong untuk memakai foto saat ini.</p>@endif
                        @error("photos.$angle")<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            </div>
            @php $extras = $imagesByAngle->get('lainnya', collect()); @endphp
            @if ($extras->isNotEmpty())
                <fieldset>
                    <legend class="field-label mb-2">Foto tambahan saat ini</legend>
                    <div class="flex flex-wrap gap-3">
                        @foreach ($extras as $img)
                            <label class="grid w-28 gap-1 text-xs"><img src="{{ $img->url() }}" alt="Foto tambahan" class="aspect-[4/3] w-full rounded-[6px] border border-line object-cover" width="112" height="84">
                                <span class="flex items-center gap-2"><input type="checkbox" name="remove_images[]" value="{{ $img->id }}" class="h-4 w-4 accent-ink"> Hapus</span></label>
                        @endforeach
                    </div>
                </fieldset>
            @endif
            <x-field name="extra_photos" label="Foto tambahan (opsional)" for="extra_photos" help="Maksimal 8 foto per listing termasuk 3 foto wajib.">
                <input id="extra_photos" name="extra_photos[]" type="file" multiple accept="image/jpeg,image/png,image/webp" class="text-sm file:mr-3 file:rounded-[6px] file:border file:border-ink file:bg-surface file:px-3 file:py-2 file:font-semibold" aria-describedby="extra_photos-help">
            </x-field>
        </section>

        <section class="panel grid gap-4" aria-labelledby="b4">
            <div>
                <h2 id="b4" class="title-3"><span class="num text-graphite">4.</span> Cocok untuk kendaraan</h2>
                <p class="mt-1 text-sm text-graphite">Tulis hanya kendaraan yang Anda yakini cocok. Data ini dipakai pembeli untuk menyaring katalog.</p>
            </div>
            @error('compat')<p class="error-text">{{ $message }}</p>@enderror
            <template x-for="(row, i) in compat" :key="i">
                <fieldset class="grid gap-3 rounded-[6px] border border-line p-4 sm:grid-cols-[minmax(0,1.4fr)_minmax(0,0.8fr)_minmax(0,0.8fr)_auto] sm:items-end">
                    <legend class="sr-only" x-text="'Kendaraan ' + (i + 1)"></legend>
                    <div class="field">
                        <label class="field-label" :for="'cm-' + i">Model kendaraan</label>
                        <select class="select" :id="'cm-' + i" :name="'compat[' + i + '][vehicle_model_id]'" x-model="row.vehicle_model_id" @change="row.year_start = ''; row.year_end = ''">
                            <option value="">Pilih model</option>
                            <template x-for="m in models" :key="m.id"><option :value="m.id" x-text="m.brand_name + ' ' + m.name" :selected="String(m.id) === String(row.vehicle_model_id)"></option></template>
                        </select>
                    </div>
                    <div class="field">
                        <label class="field-label" :for="'cs-' + i">Tahun dari</label>
                        <select class="select" :id="'cs-' + i" :name="'compat[' + i + '][year_start]'" x-model="row.year_start" :disabled="!row.vehicle_model_id">
                            <option value="">Tahun</option>
                            <template x-for="y in yearsOf(row).slice().reverse()" :key="y"><option :value="y" x-text="y" :selected="String(y) === String(row.year_start)"></option></template>
                        </select>
                    </div>
                    <div class="field">
                        <label class="field-label" :for="'ce-' + i">sampai</label>
                        <select class="select" :id="'ce-' + i" :name="'compat[' + i + '][year_end]'" x-model="row.year_end" :disabled="!row.year_start">
                            <option value="">Sekarang</option>
                            <template x-for="y in yearsOf(row).filter(y => !row.year_start || y >= row.year_start).slice().reverse()" :key="y"><option :value="y" x-text="y" :selected="String(y) === String(row.year_end)"></option></template>
                        </select>
                    </div>
                    <button type="button" class="btn btn-ghost" @click="removeRow(i)" :disabled="compat.length === 1" :aria-label="'Hapus kendaraan ' + (i + 1)">Hapus</button>
                </fieldset>
            </template>
            @foreach ($errors->get('compat.*') as $key => $messages)
                <p class="error-text">Kendaraan {{ ((int) explode('.', $key)[1]) + 1 }}: {{ $messages[0] }}</p>
            @endforeach
            <button type="button" class="btn justify-self-start" @click="addRow()" :disabled="compat.length >= 10">Tambah kendaraan</button>
        </section>
    </div>

    {{-- Pratinjau lembar kondisi: bentuk yang sama dengan yang dilihat pembeli dan admin. --}}
    <aside class="grid gap-4 xl:sticky xl:top-24">
        <section class="sheet" aria-label="Pratinjau lembar kondisi" aria-live="polite">
            <div class="sheet-head"><h2 x-text="name || 'Nama barang'">Pratinjau</h2><span class="sheet-no">{{ $isNew ? 'Listing baru' : 'Listing #'.$product->listingNumber() }}</span></div>
            <dl>
                <div class="row"><dt>Tingkat kondisi</dt><dd>
                    <span class="meter" x-show="grade"><span class="seg" aria-hidden="true"><template x-for="n in 5"><i :class="n <= (levels[grade] ?? 0) && 'on'"></i></template></span><span x-text="labels[grade]"></span></span>
                    <span x-show="!grade" class="font-normal text-graphite">Belum dipilih</span></dd></div>
                <div class="row"><dt>Cacat fisik</dt><dd x-text="defects === '1' ? ('Ada. ' + (defectNotes || '...')) : (defects === '0' ? 'Tidak ada cacat yang dicatat penjual' : 'Belum dipilih')"></dd></div>
                <div class="row"><dt>Kelengkapan</dt><dd x-text="completeness || 'Belum diisi'"></dd></div>
                <div class="row"><dt>Status fungsi</dt><dd x-text="functionals[functional] ?? 'Belum dipilih'"></dd></div>
            </dl>
            <div class="sheet-foot"><x-stamp soft>Belum dimoderasi</x-stamp><span>Cap terverifikasi muncul setelah admin setuju</span></div>
        </section>

        <div class="panel grid gap-3 !p-5">
            @error('intent')<p class="error-text">{{ $message }}</p>@enderror
            @if ($store->isVerified() && ($isNew || in_array($product->status, ['draf', 'ditolak'])))
                <button class="btn btn-primary btn-block" type="submit" name="intent" value="ajukan" data-loading="Mengunggah...">Simpan dan ajukan ke moderasi</button>
                <button class="btn btn-block" type="submit" name="intent" value="draf" data-loading="Menyimpan...">Simpan sebagai draf</button>
            @else
                <button class="btn btn-primary btn-block" type="submit" name="intent" value="draf" data-loading="Menyimpan...">{{ $isNew ? 'Simpan sebagai draf' : 'Simpan perubahan' }}</button>
                @unless ($store->isVerified())<p class="text-xs text-graphite">Tombol ajukan muncul setelah verifikasi penjual disetujui.</p>@endunless
            @endif
            <a class="btn btn-ghost btn-block" href="{{ route('seller.products.index') }}">Batal</a>
        </div>
    </aside>
</form>
</x-layouts.dashboard>
