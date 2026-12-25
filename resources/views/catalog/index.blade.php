@php
    use App\Support\Label;
    $active = collect();
    if ($model) {
        $active->push(['label' => $model->fullName().(isset($filters['year']) ? ' '.$filters['year'] : ''), 'drop' => ['model', 'year', 'brand', 'type']]);
    } elseif ($filters['brand'] ?? null) {
        $active->push(['label' => 'Merek: '.(\App\Models\VehicleBrand::find($filters['brand'])?->name), 'drop' => ['brand', 'type']]);
    } elseif ($filters['type'] ?? null) {
        $active->push(['label' => \App\Models\VehicleType::find($filters['type'])?->name, 'drop' => ['type']]);
    }
    if ($filters['q'] ?? null) $active->push(['label' => '"'.$filters['q'].'"', 'drop' => ['q']]);
    if ($category) $active->push(['label' => $category->name, 'drop' => ['category']]);
    foreach ($filters['condition'] ?? [] as $c) $active->push(['label' => Label::CONDITION[$c], 'drop_condition' => $c]);
    if ($filters['min'] ?? null) $active->push(['label' => 'Mulai '.Label::rupiah($filters['min']), 'drop' => ['min']]);
    if ($filters['max'] ?? null) $active->push(['label' => 'Sampai '.Label::rupiah($filters['max']), 'drop' => ['max']]);

    $without = function ($item) {
        $query = request()->except(['page']);
        foreach ($item['drop'] ?? [] as $k) unset($query[$k]);
        if (isset($item['drop_condition'])) {
            $query['condition'] = array_values(array_diff($query['condition'] ?? [], [$item['drop_condition']]));
        }
        return route('catalog', $query);
    };
@endphp
<x-layouts.app :title="$category?->name ?? ($model ? 'Part '.$model->fullName() : 'Katalog')">
<script type="application/json" id="vehicle-data">@json($vehicles)</script>

<div class="container-page pt-8" x-data="{ filterOpen: false }">
    <nav class="crumbs" aria-label="Jejak"><a href="{{ route('home') }}">Beranda</a> / Katalog</nav>
    <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="title-1">{{ $model ? 'Part untuk '.$model->fullName().(isset($filters['year']) ? ' '.$filters['year'] : '') : ($category?->name ?? 'Semua barang') }}</h1>
            @if ($products->total())<p class="mt-2 text-graphite"><span class="num">{{ $products->total() }}</span> barang tersedia</p>@endif
        </div>
        <form method="get" action="{{ route('catalog') }}" class="flex items-center gap-2" data-no-loading>
            @foreach (request()->except(['sort', 'page']) as $k => $v)
                @if (is_array($v)) @foreach ($v as $vv)<input type="hidden" name="{{ $k }}[]" value="{{ $vv }}">@endforeach
                @else <input type="hidden" name="{{ $k }}" value="{{ $v }}"> @endif
            @endforeach
            <label for="urut" class="text-sm font-semibold">Urutkan</label>
            <select id="urut" name="sort" class="select !min-h-[40px] w-auto !text-sm" onchange="this.form.submit()">
                <option value="terbaru" @selected(($filters['sort'] ?? '') === 'terbaru')>Terbaru tayang</option>
                <option value="termurah" @selected(($filters['sort'] ?? '') === 'termurah')>Harga terendah</option>
                <option value="termahal" @selected(($filters['sort'] ?? '') === 'termahal')>Harga tertinggi</option>
            </select>
            <noscript><button class="btn btn-sm" type="submit">Terapkan</button></noscript>
        </form>
    </div>

    @if ($active->isNotEmpty())
        <div class="mt-5 flex flex-wrap items-center gap-2" aria-label="Filter aktif">
            @foreach ($active as $item)
                <a class="btn btn-sm !bg-paper-2 !border-line-strong" href="{{ $without($item) }}" aria-label="Hapus filter {{ $item['label'] }}">{{ $item['label'] }} <x-icon name="close" size="14" /></a>
            @endforeach
            <a class="link-quiet ml-1" href="{{ route('catalog') }}">Hapus semua filter</a>
        </div>
    @endif

    @if ($myVehicles->isNotEmpty())
        <div class="mt-5 flex flex-wrap items-center gap-2 text-sm" aria-label="Saring dengan kendaraan saya">
            <span class="font-semibold">Kendaraan saya:</span>
            @foreach ($myVehicles as $v)
                @php $on = $model?->id === $v->vehicle_model_id && (int) ($filters['year'] ?? 0) === $v->year; @endphp
                <a class="btn btn-sm" href="{{ route('catalog', ['model' => $v->vehicle_model_id, 'year' => $v->year]) }}" @if ($on) aria-current="page" @endif>{{ $v->label() }}</a>
            @endforeach
        </div>
    @endif

    <button type="button" class="btn mt-5 lg:hidden" @click="filterOpen = !filterOpen" :aria-expanded="filterOpen.toString()" aria-controls="panel-filter">
        <x-icon name="filter" size="18" /> Filter @if ($active->count())<span class="num">({{ $active->count() }})</span>@endif
    </button>

    <div class="mt-6 grid gap-8 lg:grid-cols-[264px_minmax(0,1fr)]">
        <aside id="panel-filter" class="hidden lg:block" :class="filterOpen && '!block'" aria-label="Filter barang">
            <form method="get" action="{{ route('catalog') }}" class="panel grid gap-6 !p-5 lg:sticky lg:top-24" data-no-loading
                  x-data="vehiclePicker({ type: '{{ $filters['type'] ?? '' }}', brand: '{{ $filters['brand'] ?? ($model?->vehicle_brand_id ?? '') }}', model: '{{ $model?->id ?? '' }}', year: '{{ $filters['year'] ?? '' }}' })">
                @if ($filters['q'] ?? null)<input type="hidden" name="q" value="{{ $filters['q'] }}">@endif
                @if ($filters['sort'] ?? null)<input type="hidden" name="sort" value="{{ $filters['sort'] }}">@endif

                <fieldset class="grid gap-3">
                    <legend class="title-3 mb-1 !text-base">Kendaraan</legend>
                    <div class="field">
                        <label class="field-label" for="f-jenis">Jenis</label>
                        <select id="f-jenis" name="type" class="select" x-model="type" @change="resetBelow('type')">
                            <option value="">Motor dan mobil</option>
                            @foreach ($vehicles['types'] as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label class="field-label" for="f-merek">Merek</label>
                        <select id="f-merek" name="brand" class="select" x-model="brand" @change="resetBelow('brand')">
                            <option value="">Semua merek</option>
                            <template x-for="b in brands" :key="b.id"><option :value="b.id" x-text="b.name" :selected="String(b.id) === String(brand)"></option></template>
                        </select>
                    </div>
                    <div class="field">
                        <label class="field-label" for="f-model">Model</label>
                        <select id="f-model" name="model" class="select" x-model="model" @change="resetBelow('model')">
                            <option value="">Semua model</option>
                            <template x-for="m in modelOptions" :key="m.id"><option :value="m.id" x-text="m.name" :selected="String(m.id) === String(model)"></option></template>
                        </select>
                    </div>
                    <div class="field">
                        <label class="field-label" for="f-tahun">Tahun</label>
                        <select id="f-tahun" name="year" class="select" x-model="year" :disabled="!model">
                            <option value="">Semua tahun</option>
                            <template x-for="y in years" :key="y"><option :value="y" x-text="y" :selected="String(y) === String(year)"></option></template>
                        </select>
                    </div>
                </fieldset>

                <div class="field">
                    <label class="field-label" for="f-kategori">Kategori</label>
                    <select id="f-kategori" name="category" class="select">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $cat)<option value="{{ $cat->slug }}" @selected($category?->id === $cat->id)>{{ $cat->name }}</option>@endforeach
                    </select>
                </div>

                <fieldset class="grid gap-2">
                    <legend class="field-label mb-1">Tingkat kondisi</legend>
                    @foreach (Label::CONDITION as $key => $label)
                        <label class="flex items-center gap-3 text-sm"><input type="checkbox" name="condition[]" value="{{ $key }}" class="h-5 w-5 accent-ink" @checked(in_array($key, $filters['condition'] ?? []))> <x-meter :grade="$key" /></label>
                    @endforeach
                </fieldset>

                <fieldset>
                    <legend class="field-label mb-2">Harga (Rp)</legend>
                    <div class="grid grid-cols-2 gap-2">
                        <div><label for="f-min" class="sr-only">Harga minimum</label><input id="f-min" name="min" type="number" inputmode="numeric" min="0" step="1000" class="input num" placeholder="Min" value="{{ $filters['min'] ?? '' }}"></div>
                        <div><label for="f-max" class="sr-only">Harga maksimum</label><input id="f-max" name="max" type="number" inputmode="numeric" min="0" step="1000" class="input num" placeholder="Maks" value="{{ $filters['max'] ?? '' }}"></div>
                    </div>
                </fieldset>

                <button class="btn btn-dark btn-block" type="submit">Terapkan filter</button>
            </form>
        </aside>

        <section aria-label="Hasil pencarian">
            @if ($products->isEmpty() && collect($filters)->except('sort')->filter()->isEmpty() && ! $category && ! $model)
                <div class="panel">
                    <h2 class="title-3">Belum ada barang yang tayang.</h2>
                    <p class="mt-2 text-graphite">Barang dari penjual akan tampil di sini. Punya suku cadang bekas untuk dijual?</p>
                    <a class="btn mt-5" href="{{ route('seller.start') }}">Mulai berjualan</a>
                </div>
            @elseif ($products->isEmpty())
                <div class="panel">
                    <h2 class="title-3">Belum ada barang yang cocok.</h2>
                    <p class="mt-2 text-graphite">Coba ubah pencarian Anda:</p>
                    <ul class="mt-2 list-disc pl-5 text-sm leading-7">
                        @if ($filters['year'] ?? null)<li><a class="link-quiet" href="{{ route('catalog', request()->except(['year', 'page'])) }}">Cari tanpa filter tahun</a></li>@endif
                        @if ($filters['condition'] ?? null)<li><a class="link-quiet" href="{{ route('catalog', request()->except(['condition', 'page'])) }}">Tampilkan semua tingkat kondisi</a></li>@endif
                        @if ($filters['q'] ?? null)<li>Gunakan kata yang lebih umum, misalnya "lampu" daripada "lampu depan LED".</li>@endif
                        <li><a class="link-quiet" href="{{ route('catalog') }}">Lihat semua barang</a></li>
                    </ul>
                </div>
            @else
                <div class="cards !grid-cols-2 md:!grid-cols-3">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" :eager="$loop->first" />
                    @endforeach
                </div>
                <div class="mt-10">{{ $products->links() }}</div>
            @endif
        </section>
    </div>
</div>
</x-layouts.app>
