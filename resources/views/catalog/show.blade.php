@php use App\Support\Label; @endphp
<x-layouts.app :title="$product->name">
<div class="container-page pt-8">
    <nav class="crumbs" aria-label="Jejak">
        <a href="{{ route('home') }}">Beranda</a> /
        <a href="{{ route('catalog', ['category' => $product->category->parent?->slug ?? $product->category->slug]) }}">{{ $product->category->parent?->name ?? $product->category->name }}</a> /
        <span aria-current="page">{{ $product->name }}</span>
    </nav>

    @if ($product->status !== 'tayang')
        <div class="notice n-wait mt-4"><div><strong>Pratinjau penjual</strong>Listing ini berstatus "{{ Label::text(Label::PRODUCT_STATUS, $product->status) }}" dan belum terlihat oleh pembeli.</div></div>
    @endif
    <div class="mt-4"><x-flash /></div>

    <div class="mt-6 grid items-start gap-10 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,0.9fr)] lg:gap-14">
        {{-- Galeri: tombol per sisi foto. --}}
        <div x-data="gallery({{ $product->images->count() }})">
            <div class="frame overflow-hidden rounded-[8px] border border-line" aria-live="polite">
                @forelse ($product->images as $i => $image)
                    <img src="{{ $image->url() }}" alt="{{ $image->angleLabel() }}: {{ $product->name }}" width="{{ $image->width ?? 800 }}" height="{{ $image->height ?? 600 }}"
                         @if ($i === 0) fetchpriority="high" @else loading="lazy" x-cloak @endif
                         x-show="active === {{ $i }}" class="absolute inset-0">
                @empty
                    <div class="frame-empty h-full">Belum ada foto</div>
                @endforelse
            </div>
            @if ($product->images->count() > 1)
                <div class="mt-3 grid grid-cols-4 gap-2 sm:grid-cols-5" role="group" aria-label="Pilih foto">
                    @foreach ($product->images as $i => $image)
                        <button type="button" class="group overflow-hidden rounded-[6px] border-2 bg-paper-2 text-left transition-colors"
                                :class="active === {{ $i }} ? 'border-ink' : 'border-transparent hover:border-line-strong'"
                                :aria-pressed="(active === {{ $i }}).toString()" @click="go({{ $i }})" aria-label="Tampilkan {{ $image->angleLabel() }}">
                            <img src="{{ $image->url() }}" alt="" width="160" height="120" loading="lazy" class="aspect-[4/3] w-full object-cover">
                        </button>
                    @endforeach
                </div>
                <p class="mt-2 text-sm text-graphite" x-text="{{ \Illuminate\Support\Js::from($product->images->map(fn ($im) => $im->angleLabel())->values()) }}[active]"></p>
            @endif
        </div>

        <div>
            @if ($product->status === 'tayang' && $product->published_at)
                <div class="flex flex-wrap items-center gap-3"><x-stamp>Listing terverifikasi</x-stamp><span class="text-sm text-graphite">Tayang sejak {{ $product->published_at->translatedFormat('j M Y') }}</span></div>
            @endif
            <h1 class="title-1 mt-4">{{ $product->name }}</h1>
            <p class="mt-2 text-sm text-graphite">{{ $product->category->name }}@if ($product->part_brand) · Merek part {{ $product->part_brand }}@endif</p>
            <p class="price mt-5 !text-[2.25rem] !leading-none">{{ Label::rupiah($product->price) }}</p>
            <div class="mt-4"><x-meter :product="$product" large /></div>

            @if ($fit)
                @if ($fit['match'])
                    <div class="notice n-ok mt-6"><x-icon name="check" class="mt-0.5 shrink-0" /><div><strong>Cocok dengan kendaraan Anda</strong>{{ $fit['vehicle']->label() }} masuk data kecocokan penjual ({{ $fit['match']->vehicleModel->name }}, {{ $fit['match']->years() }}).</div></div>
                @else
                    <div class="notice n-wait mt-6"><div><strong>Belum tercatat cocok dengan {{ $fit['vehicle']->label() }}</strong>Penjual tidak mencantumkan kendaraan Anda. Tanyakan dulu sebelum membeli.</div></div>
                @endif
            @elseif (auth()->check())
                <p class="mt-6 text-sm text-graphite"><a class="link-quiet" href="{{ route('vehicles.index') }}">Simpan kendaraan Anda</a> agar halaman ini menunjukkan apakah part ini cocok.</p>
            @endif

            <dl class="mt-6 grid grid-cols-3 border-y border-line text-sm">
                <div class="py-3 pr-3"><dt class="text-graphite">Stok</dt><dd class="num font-bold">{{ $product->stock }}</dd></div>
                <div class="border-x border-line px-3 py-3"><dt class="text-graphite">Ongkir tetap</dt><dd class="num font-bold">{{ Label::rupiah($store->shipping_fee) }}</dd></div>
                <div class="py-3 pl-3"><dt class="text-graphite">Bayar di tempat</dt><dd class="font-bold">{{ $store->cod_enabled ? 'Tersedia' : 'Tidak tersedia' }}</dd></div>
            </dl>

            <div class="mt-6 grid gap-3">
                @auth
                    @if ($store->user_id === auth()->id())
                        <a class="btn btn-dark btn-lg" href="{{ route('seller.products.edit', $product->id) }}">Ubah listing ini</a>
                    @elseif ($product->status === 'tayang' && $product->stock > 0)
                        <form method="post" action="{{ route('cart.store') }}" class="flex gap-2">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            @if ($product->stock > 1)
                                <label for="jumlah" class="sr-only">Jumlah</label>
                                <input id="jumlah" name="quantity" type="number" min="1" max="{{ $product->stock }}" value="1" class="input num !w-24">
                            @endif
                            <button class="btn btn-primary btn-lg flex-1" type="submit" data-loading="Menambahkan...">{{ $inCart ? 'Tambah lagi ke keranjang' : 'Masukkan ke keranjang' }}</button>
                        </form>
                        @if ($inCart)<a class="link-quiet text-center" href="{{ route('cart.index') }}">Barang ini sudah di keranjang, lihat keranjang</a>@endif
                        <form method="post" action="{{ route('wishlist.toggle', $product->id) }}">
                            @csrf
                            <button class="btn btn-block" type="submit" aria-pressed="{{ $inWishlist ? 'true' : 'false' }}"><x-icon name="bookmark" size="18" /> {{ $inWishlist ? 'Tersimpan di wishlist' : 'Simpan ke wishlist' }}</button>
                        </form>
                    @else
                        <button class="btn btn-lg" type="button" disabled>Stok habis</button>
                    @endif
                @else
                    <a class="btn btn-primary btn-lg" href="{{ route('login') }}">Masuk untuk membeli</a>
                @endauth
                <a class="btn" href="{{ $store->whatsappLink('Halo, saya tertarik dengan '.$product->name.' (listing #'.$product->listingNumber().').') }}" target="_blank" rel="noopener">
                    <x-icon name="chat" size="18" /> Tanya penjual lewat WhatsApp
                </a>
            </div>

            <section class="panel mt-8" aria-label="Penjual">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <a href="{{ route('store.show', $store) }}" class="font-bold no-underline hover:underline">{{ $store->name }}</a>
                        <p class="text-sm text-graphite">{{ $store->city }} · terverifikasi sejak {{ $store->verified_at?->translatedFormat('M Y') }}</p>
                    </div>
                    <x-stamp>Penjual terverifikasi</x-stamp>
                </div>
                <hr class="rule !my-4">
                @include('partials.store-scores')
            </section>
        </div>
    </div>

    <div class="mt-16 grid items-start gap-10 lg:grid-cols-2 lg:gap-14">
        <x-condition-sheet :product="$product" />
        <div>
            <div class="section-head !mb-4"><h2 class="title-3">Cocok untuk</h2></div>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th scope="col">Kendaraan</th><th scope="col">Tahun</th></tr></thead>
                    <tbody>
                        @foreach ($product->compatibilities as $c)
                            <tr><td>{{ $c->vehicleModel->fullName() }} <span class="text-graphite">({{ strtolower($c->vehicleModel->type->name) }})</span></td><td class="num">{{ $c->years() }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="section-head !mb-4 mt-10"><h2 class="title-3">Deskripsi penjual</h2></div>
            <div class="max-w-prose whitespace-pre-line leading-relaxed">{{ $product->description }}</div>
        </div>
    </div>

    <section class="mt-16" aria-labelledby="ulasan">
        <div class="section-head"><h2 id="ulasan" class="title-3">Ulasan pembeli toko ini</h2></div>
        @if ($reviews->isEmpty())
            <p class="text-graphite">Belum ada ulasan untuk toko ini. Ulasan hanya bisa ditulis pembeli yang pesanannya sudah selesai.</p>
        @else
            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($reviews as $review)
                    @php $buyer = $review->order->checkout->buyer; $parts = explode(' ', $buyer->name); @endphp
                    <article class="panel !p-5">
                        <div class="flex flex-wrap items-baseline justify-between gap-2 text-sm">
                            <strong>{{ $parts[0] }} {{ isset($parts[1]) ? mb_substr($parts[1], 0, 1).'.' : '' }}</strong>
                            <span class="text-graphite"><span class="num">{{ $review->rating }}/5</span>@if ($review->order->conformity) · {{ $review->order->conformity->is_conform ? 'sesuai deskripsi' : 'dilaporkan tidak sesuai' }}@endif</span>
                        </div>
                        @if ($review->comment)<p class="mt-2 text-sm">{{ $review->comment }}</p>@endif
                        <p class="mt-2 text-xs text-graphite">{{ $review->created_at->translatedFormat('j M Y') }}</p>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
</x-layouts.app>
