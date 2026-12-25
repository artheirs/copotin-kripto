<x-layouts.app :title="$store->name">
<div class="container-page pt-8">
    <nav class="crumbs" aria-label="Jejak"><a href="{{ route('home') }}">Beranda</a> / Toko / {{ $store->name }}</nav>
    <div class="mt-6 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_380px]">
        <div>
            <div class="flex flex-wrap items-center gap-3"><x-stamp>Penjual terverifikasi</x-stamp><span class="text-sm text-graphite">sejak {{ $store->verified_at?->translatedFormat('j M Y') }}</span></div>
            <h1 class="title-1 mt-4">{{ $store->name }}</h1>
            <p class="mt-2 text-graphite">{{ $store->city }}</p>
            @if ($store->description)<p class="lede mt-5 whitespace-pre-line">{{ $store->description }}</p>@endif
            <div class="mt-6 flex flex-wrap gap-2">
                <a class="btn" href="{{ $store->whatsappLink('Halo '.$store->name.', saya lihat toko Anda di '.config('app.name').'.') }}" target="_blank" rel="noopener"><x-icon name="chat" size="18" /> Hubungi lewat WhatsApp</a>
            </div>
        </div>
        <section class="sheet" aria-label="Catatan toko">
            <div class="sheet-head"><h2>Catatan toko</h2><span class="sheet-no">dari data pesanan</span></div>
            <div class="p-4">@include('partials.store-scores')</div>
            <div class="sheet-foot"><span>Ongkir tetap {{ \App\Support\Label::rupiah($store->shipping_fee) }}</span><span>COD {{ $store->cod_enabled ? 'tersedia' : 'tidak tersedia' }}</span></div>
        </section>
    </div>

    <section class="mt-16" aria-labelledby="barang-toko">
        <div class="section-head"><h2 id="barang-toko" class="title-2">Barang dari toko ini</h2><span class="num text-sm text-graphite">{{ $products->total() }} tayang</span></div>
        @if ($products->isEmpty())
            <p class="text-graphite">Toko ini belum punya barang yang tayang.</p>
        @else
            <div class="cards">@foreach ($products as $product)<x-product-card :product="$product" />@endforeach</div>
            <div class="mt-10">{{ $products->links() }}</div>
        @endif
    </section>
</div>
</x-layouts.app>
