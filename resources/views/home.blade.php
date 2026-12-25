<x-layouts.app title="Cari part bekas tanpa was-was">
<script type="application/json" id="vehicle-data">@json($vehicles)</script>

<section class="hero" aria-labelledby="judul-utama">
    <div class="container-page grid items-center gap-10 py-12 lg:grid-cols-[minmax(0,1fr)_minmax(0,470px)] lg:gap-16 lg:py-20">
        <div>
            @if (session('status') || $errors->any())<div class="mb-8"><x-flash /></div>@endif
            <h1 id="judul-utama" class="display max-w-[13ch]">Cari part bekas tanpa was-was.</h1>
            <p class="lede mt-5">Suku cadang motor dan mobil bekas dari penjual terverifikasi, lengkap dengan catatan kondisi setiap barang.</p>
            <ul class="hero-points mt-8">
                <li><x-icon name="check" size="18" />Penjual terverifikasi</li>
                <li><x-icon name="check" size="18" />Kondisi dan cacat dirinci</li>
                <li><x-icon name="check" size="18" />Cocokkan dengan kendaraan Anda</li>
            </ul>
        </div>

        <form action="{{ route('catalog') }}" method="get" class="search-card" aria-labelledby="judul-cari" data-no-loading x-data="vehiclePicker()">
            <h2 id="judul-cari" class="title-3">Cari part untuk kendaraan Anda</h2>
            <fieldset class="mt-5">
                <legend class="sr-only">Jenis kendaraan</legend>
                <div class="grid grid-cols-2 gap-2">
                    @foreach ($vehicles['types'] as $type)
                        <label class="choice !items-center !py-2.5"><input type="radio" name="type" value="{{ $type->id }}" x-model="type" @change="resetBelow('type')" class="!mt-0"> {{ $type->name }}</label>
                    @endforeach
                </div>
            </fieldset>
            <div class="mt-4 grid grid-cols-2 gap-3">
                <div class="field">
                    <label class="field-label" for="cari-merek">Merek</label>
                    <select id="cari-merek" name="brand" class="select" x-model="brand" @change="resetBelow('brand')">
                        <option value="">Semua merek</option>
                        <template x-for="b in brands" :key="b.id"><option :value="b.id" x-text="b.name"></option></template>
                    </select>
                </div>
                <div class="field">
                    <label class="field-label" for="cari-model">Model</label>
                    <select id="cari-model" name="model" class="select" x-model="model" @change="resetBelow('model')">
                        <option value="">Semua model</option>
                        <template x-for="m in modelOptions" :key="m.id"><option :value="m.id" x-text="m.brand_name + ' ' + m.name"></option></template>
                    </select>
                </div>
                <div class="field">
                    <label class="field-label" for="cari-tahun">Tahun</label>
                    <select id="cari-tahun" name="year" class="select" x-model="year" :disabled="!model">
                        <option value="" x-text="model ? 'Semua tahun' : 'Pilih model dulu'">Pilih model dulu</option>
                        <template x-for="y in years" :key="y"><option :value="y" x-text="y"></option></template>
                    </select>
                </div>
                <div class="field">
                    <label class="field-label" for="cari-kata">Nama part</label>
                    <input id="cari-kata" name="q" class="input" placeholder="Opsional">
                </div>
            </div>
            <button class="btn btn-primary btn-lg btn-block mt-5" type="submit"><x-icon name="search" size="18" />Cari part yang cocok</button>

            @if ($myVehicles->isNotEmpty())
                <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-line pt-4 text-sm">
                    <span class="text-graphite">Kendaraan Anda:</span>
                    @foreach ($myVehicles as $v)
                        <a class="btn btn-sm" href="{{ route('catalog', ['model' => $v->vehicle_model_id, 'year' => $v->year]) }}">{{ $v->label() }}</a>
                    @endforeach
                </div>
            @endif
        </form>
    </div>
</section>

<section id="kategori" class="container-page home-block !mt-14" aria-labelledby="judul-kategori">
    <div class="section-head">
        <h2 id="judul-kategori" class="title-2">Belanja per kategori</h2>
        <a class="link-quiet" href="{{ route('catalog') }}">Lihat katalog</a>
    </div>
    <ul class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach ($categories as $cat)
            <li>
                <a href="{{ route('catalog', ['category' => $cat->slug]) }}" class="cat-tile">
                    <x-part-icon :slug="$cat->slug" size="34" />
                    <span class="min-w-0 font-semibold leading-snug">{{ $cat->name }}
                        @if ($cat->products_count)<small><span class="num">{{ $cat->products_count }}</span> barang</small>@endif
                    </span>
                </a>
            </li>
        @endforeach
    </ul>
</section>

<section class="container-page home-block" aria-labelledby="judul-baru">
    <div class="section-head">
        <h2 id="judul-baru" class="title-2">Baru tayang</h2>
        <a class="link-quiet" href="{{ route('catalog') }}">Lihat semua barang</a>
    </div>
    @if ($latest->isEmpty())
        <div class="panel py-12 text-center">
            <p class="title-3">Belum ada barang yang tayang.</p>
            <p class="mx-auto mt-2 max-w-md text-graphite">Barang dari penjual akan tampil di sini. Punya suku cadang bekas untuk dijual? Pasang barang pertama Anda.</p>
            <a class="btn mt-6" href="{{ route('seller.start') }}">Mulai berjualan</a>
        </div>
    @else
        <div class="cards">
            @foreach ($latest as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    @endif
</section>

<section id="kenapa" class="container-page home-block" aria-labelledby="judul-kenapa">
    <div class="grid gap-10 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] lg:gap-16">
        <div class="lg:pt-2">
            <h2 id="judul-kenapa" class="title-1">Belanja part bekas dengan lebih tenang.</h2>
            <p class="lede mt-4">Setiap barang di {{ config('app.name') }} dijual oleh toko yang sudah diverifikasi dan dilengkapi catatan kondisi yang sama rinci, sehingga Anda dapat menilai barang sebelum membeli.</p>
        </div>
        <ul class="why">
            @foreach ([
                ['shield', 'Penjual terverifikasi', 'Nomor WhatsApp, nama pemilik, dan alamat setiap toko dikonfirmasi sebelum toko dapat berjualan.'],
                ['clipboard', 'Kondisi tertulis rinci', 'Tingkat kondisi, cacat, kelengkapan, dan status fungsi dicantumkan bersama foto dari beberapa sisi.'],
                ['wrench', 'Cocok dengan kendaraan', 'Simpan kendaraan Anda, lalu lihat langsung apakah sebuah part tercatat cocok untuk model dan tahunnya.'],
                ['box', 'Konfirmasi setelah diterima', 'Pembeli menilai kesesuaian barang setelah diterima. Hasilnya tampil di halaman setiap toko.'],
            ] as [$icon, $head, $body])
                <li>
                    <span class="why-icon" aria-hidden="true"><x-icon :name="$icon" size="22" /></span>
                    <h3 class="mt-4 text-lg font-bold">{{ $head }}</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-graphite">{{ $body }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<section class="container-page home-block" aria-labelledby="judul-jual">
    <div class="seller-cta">
        <div class="max-w-xl">
            <h2 id="judul-jual" class="title-1">Punya suku cadang bekas untuk dijual?</h2>
            <p class="mt-3">Buka toko gratis, verifikasi nomor WhatsApp sekali, lalu pasang barang dengan catatan kondisinya.</p>
        </div>
        <a class="btn btn-lg" href="{{ route('seller.start') }}">Mulai berjualan <x-icon name="arrow" size="18" /></a>
    </div>
</section>
</x-layouts.app>
