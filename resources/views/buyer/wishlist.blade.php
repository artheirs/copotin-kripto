<x-layouts.app title="Wishlist">
<div class="container-page pt-10">
    <h1 class="title-1">Wishlist</h1>
    <p class="lede mt-3">Barang yang Anda simpan untuk dilihat kembali. Stok barang bekas umumnya terbatas.</p>
    <div class="mt-6"><x-flash /></div>

    @if ($products->isEmpty())
        <div class="panel mt-8 max-w-xl">
            <p class="title-3">Wishlist masih kosong.</p>
            <p class="mt-2 text-graphite">Tekan "Simpan ke wishlist" di halaman barang mana pun.</p>
            <a class="btn btn-primary mt-5" href="{{ route('catalog') }}">Cari barang</a>
        </div>
    @else
        <div class="cards mt-8">
            @foreach ($products as $product)
                @if ($product->status === 'tayang')
                    <x-product-card :product="$product" />
                @else
                    <div class="card opacity-70">
                        <x-photo :image="$product->coverImage" :alt="'Foto '.$product->name" />
                        <div class="card-body">
                            <div class="card-title">{{ $product->name }}</div>
                            <p class="text-sm font-semibold text-bad-fg">{{ $product->status === 'habis' ? 'Stok habis' : 'Sudah tidak dijual' }}</p>
                            <form method="post" action="{{ route('wishlist.toggle', $product->id) }}">@csrf<button class="btn btn-sm" type="submit">Hapus dari wishlist</button></form>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endif
</div>
</x-layouts.app>
