@php use App\Support\Label; @endphp
<x-layouts.app title="Keranjang">
<div class="container-page pt-10">
    <h1 class="title-1">Keranjang</h1>
    <div class="mt-6"><x-flash /></div>

    @if ($items->isEmpty())
        <div class="panel mt-8 max-w-xl">
            <p class="title-3">Keranjang Anda masih kosong.</p>
            <p class="mt-2 text-graphite">Cari part berdasarkan kendaraan Anda, lalu masukkan ke keranjang dari halaman barang.</p>
            <a class="btn btn-primary mt-5" href="{{ route('catalog') }}">Cari barang</a>
        </div>
    @else
        <div class="mt-8 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_360px]">
            <div class="grid gap-6">
                @foreach ($groups as $storeItems)
                    @php $store = $storeItems->first()->product->store; @endphp
                    <section class="panel !p-0" aria-label="Barang dari {{ $store->name }}">
                        <header class="flex flex-wrap items-center justify-between gap-2 border-b border-line px-5 py-4">
                            <a href="{{ route('store.show', $store) }}" class="font-bold no-underline hover:underline">{{ $store->name }}</a>
                            <span class="text-sm text-graphite">{{ $store->city }} · ongkir {{ Label::rupiah($store->shipping_fee) }}</span>
                        </header>
                        <ul>
                            @foreach ($storeItems as $item)
                                @php $p = $item->product; $unavailable = $p->trashed() || $p->status !== 'tayang'; @endphp
                                <li class="grid grid-cols-[88px_minmax(0,1fr)] gap-4 border-b border-line px-5 py-4 last:border-b-0 sm:grid-cols-[112px_minmax(0,1fr)_auto]">
                                    <x-photo :image="$p->coverImage" alt="" class="rounded-[6px] border border-line" />
                                    <div class="min-w-0">
                                        <a href="{{ route('product.show', $p) }}" class="font-bold no-underline hover:underline">{{ $p->name }}</a>
                                        <div class="mt-1"><x-meter :product="$p" /></div>
                                        <p class="price mt-2 !text-base">{{ Label::rupiah($p->price) }}</p>
                                        @if ($unavailable)<p class="error-text mt-1">Sudah tidak dijual. Hapus dari keranjang.</p>@endif
                                    </div>
                                    <div class="col-span-2 flex flex-wrap items-center gap-2 sm:col-span-1 sm:flex-col sm:items-end">
                                        <form method="post" action="{{ route('cart.update', $item) }}" class="flex items-center gap-2" data-no-loading>
                                            @csrf @method('patch')
                                            <label for="qty-{{ $item->id }}" class="sr-only">Jumlah {{ $p->name }}</label>
                                            <input id="qty-{{ $item->id }}" name="quantity" type="number" min="1" max="{{ max(1, $p->stock) }}" value="{{ $item->quantity }}" class="input num !w-20 !min-h-[40px]" @disabled($unavailable)>
                                            <button class="btn btn-sm" type="submit" @disabled($unavailable)>Ubah</button>
                                        </form>
                                        <form method="post" action="{{ route('cart.destroy', $item) }}">@csrf @method('delete')<button class="btn btn-sm btn-ghost" type="submit" aria-label="Hapus {{ $p->name }} dari keranjang">Hapus</button></form>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>

            @php
                $available = $items->filter(fn ($i) => ! $i->product->trashed() && $i->product->status === 'tayang');
                $sub = $available->sum(fn ($i) => $i->product->price * $i->quantity);
                $ship = $available->groupBy(fn ($i) => $i->product->store_id)->sum(fn ($g) => $g->first()->product->store->shipping_fee);
                $blocked = $available->count() !== $items->count();
            @endphp
            <aside class="sheet lg:sticky lg:top-24" aria-label="Ringkasan belanja">
                <div class="sheet-head"><h2>Ringkasan</h2><span class="sheet-no">{{ $groups->count() }} toko</span></div>
                <dl>
                    <div class="row"><dt>Harga barang</dt><dd class="num text-right">{{ Label::rupiah($sub) }}</dd></div>
                    <div class="row"><dt>Ongkir</dt><dd class="num text-right">{{ Label::rupiah($ship) }}</dd></div>
                    <div class="row"><dt class="!text-ink font-bold">Total</dt><dd class="price num text-right">{{ Label::rupiah($sub + $ship) }}</dd></div>
                </dl>
                <div class="border-t border-ink p-4">
                    @if ($blocked)
                        <p class="error-text mb-3">Hapus dulu barang yang sudah tidak dijual.</p>
                        <button class="btn btn-primary btn-block" type="button" disabled>Lanjut ke checkout</button>
                    @else
                        <a class="btn btn-primary btn-block" href="{{ route('checkout.create') }}">Lanjut ke checkout</a>
                    @endif
                    <p class="mt-3 text-xs text-graphite">Pesanan dipecah per toko. Tiap toko mengirim barangnya sendiri.</p>
                </div>
            </aside>
        </div>
    @endif
</div>
</x-layouts.app>
