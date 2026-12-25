@php use App\Support\Label; $user = auth()->user(); @endphp
<x-layouts.app title="Checkout">
<div class="container-page pt-10">
    <nav class="crumbs" aria-label="Jejak"><a href="{{ route('cart.index') }}">Keranjang</a> / Checkout</nav>
    <h1 class="title-1 mt-4">Checkout</h1>
    <div class="mt-6"><x-flash /></div>

    <form method="post" action="{{ route('checkout.store') }}" class="mt-8 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_380px]" novalidate>
        @csrf
        <div class="grid gap-8">
            @php $pick = old('address_id', $addresses->first()?->id ?? 'lain'); @endphp
            <section class="panel grid gap-4" aria-labelledby="kirim-ke" x-data="{ pick: '{{ $pick }}' }">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h2 id="kirim-ke" class="title-3">Kirim ke</h2>
                    <a class="link-quiet" href="{{ route('account.profile') }}">Kelola alamat</a>
                </div>
                @if ($addresses->isNotEmpty())
                    <fieldset class="grid gap-2">
                        <legend class="sr-only">Pilih alamat</legend>
                        @foreach ($addresses as $a)
                            <label class="choice"><input type="radio" name="address_id" value="{{ $a->id }}" x-model="pick">
                                <span><strong class="block">{{ $a->label }}@if ($a->is_primary) <span class="text-xs font-semibold text-graphite">(utama)</span>@endif</strong>
                                <span class="text-sm text-graphite">{{ $a->recipient_name }} · {{ $a->phone }} · {{ $a->fullText() }}</span></span></label>
                        @endforeach
                        <label class="choice"><input type="radio" name="address_id" value="lain" x-model="pick"> <span class="font-semibold">Kirim ke alamat lain</span></label>
                    </fieldset>
                @else
                    <input type="hidden" name="address_id" value="lain">
                @endif
                <div class="grid gap-4" x-show="pick === 'lain'" @if ($addresses->isNotEmpty() && $pick !== 'lain') x-cloak @endif>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-field name="recipient_name" label="Nama penerima" required>
                        <input id="recipient_name" name="recipient_name" class="input" value="{{ old('recipient_name', $user->name) }}" autocomplete="name" required>
                    </x-field>
                    <x-field name="recipient_phone" label="Nomor HP penerima" required>
                        <input id="recipient_phone" name="recipient_phone" type="tel" class="input" value="{{ old('recipient_phone', $user->phone) }}" autocomplete="tel" required>
                    </x-field>
                </div>
                <x-field name="shipping_address" label="Alamat lengkap" help="Jalan dan nomor rumah, kecamatan, kota, dan kode pos." required>
                    <textarea id="shipping_address" name="shipping_address" class="textarea" autocomplete="street-address" required aria-describedby="shipping_address-help">{{ old('shipping_address') }}</textarea>
                </x-field>
                </div>
            </section>

            <section class="panel" aria-labelledby="cara-bayar">
                <h2 id="cara-bayar" class="title-3">Cara bayar</h2>
                <fieldset class="mt-4 grid gap-3">
                    <legend class="sr-only">Metode pembayaran</legend>
                    <label class="choice">
                        <input type="radio" name="payment_method" value="cod" @checked($codAvailable) @disabled(! $codAvailable)>
                        <span><strong class="block">Bayar di tempat (COD)</strong><span class="text-sm text-graphite">Bayar tunai ke kurir saat barang tiba. Maksimal {{ Label::rupiah($codMax) }} per toko.</span></span>
                    </label>
                </fieldset>
                @unless ($codAvailable)
                    <div class="notice n-wait mt-4"><div><strong>COD belum bisa dipakai untuk keranjang ini.</strong>
                        @foreach ($groups as $g) @if ($g['cod_reason']) {{ $g['store']->name }}: {{ $g['cod_reason'] }} @endif @endforeach
                        Hapus barang dari toko tersebut di keranjang, atau kurangi jumlahnya sampai di bawah batas COD.</div></div>
                @endunless
            </section>

            @foreach ($groups as $g)
                <section class="panel !p-0" aria-label="Pesanan ke {{ $g['store']->name }}">
                    <header class="flex flex-wrap items-baseline justify-between gap-2 border-b border-line px-5 py-4">
                        <span><span class="text-sm text-graphite">Pesanan ke</span> <strong>{{ $g['store']->name }}</strong></span>
                        <span class="text-sm text-graphite">dikonfirmasi penjual maks. 1x24 jam</span>
                    </header>
                    <ul>
                        @foreach ($g['items'] as $item)
                            <li class="flex items-center justify-between gap-4 border-b border-line px-5 py-3 text-sm last:border-b-0">
                                <span>{{ $item->product->name }} <span class="num text-graphite">x{{ $item->quantity }}</span></span>
                                <span class="num font-semibold">{{ Label::rupiah($item->product->price * $item->quantity) }}</span>
                            </li>
                        @endforeach
                        <li class="flex items-center justify-between gap-4 bg-paper px-5 py-3 text-sm"><span class="text-graphite">Ongkir tetap toko</span><span class="num">{{ Label::rupiah($g['store']->shipping_fee) }}</span></li>
                    </ul>
                </section>
            @endforeach
        </div>

        <aside class="sheet lg:sticky lg:top-24" aria-label="Total pembayaran">
            <div class="sheet-head"><h2>Total</h2><span class="sheet-no">{{ $groups->count() }} pesanan</span></div>
            <dl>
                <div class="row"><dt>Harga barang</dt><dd class="num text-right">{{ Label::rupiah($itemsTotal) }}</dd></div>
                <div class="row"><dt>Ongkir</dt><dd class="num text-right">{{ Label::rupiah($shippingTotal) }}</dd></div>
                <div class="row"><dt class="font-bold !text-ink">Dibayar</dt><dd class="price num text-right">{{ Label::rupiah($itemsTotal + $shippingTotal) }}</dd></div>
            </dl>
            <div class="border-t border-ink p-4">
                <button class="btn btn-primary btn-lg btn-block" type="submit" @disabled(! $codAvailable) data-loading="Membuat pesanan...">Buat pesanan</button>
                <p class="mt-3 text-xs text-graphite">Stok barang dikurangi saat pesanan dibuat dan dikembalikan kalau pesanan batal.</p>
            </div>
        </aside>
    </form>
</div>
</x-layouts.app>
