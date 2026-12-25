@php use App\Support\Label; @endphp
<x-layouts.dashboard :title="'Pesanan '.$order->code">
    <nav class="crumbs" aria-label="Jejak"><a href="{{ route('seller.orders.index') }}">Pesanan masuk</a> / <span class="num">{{ $order->code }}</span></nav>
    <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
        <h1 class="title-1">Pesanan <span class="num">{{ $order->code }}</span></h1>
        <div class="flex flex-wrap gap-2"><span class="badge {{ $order->statusTone() }}">{{ $order->statusLabel() }}</span><span class="badge {{ $order->paymentTone() }}">{{ $order->paymentLabel() }}</span></div>
    </div>

    <div class="mt-8 grid items-start gap-8 xl:grid-cols-[minmax(0,1fr)_340px]">
        <div class="grid gap-8">
            @if ($order->status === 'menunggu_konfirmasi')
                <section class="panel">
                    <h2 class="title-3">Konfirmasi pesanan ini</h2>
                    <p class="mt-2 text-sm text-graphite">Batas sampai <strong class="text-ink">{{ $order->confirm_deadline_at->translatedFormat('j M Y, H.i') }}</strong>. Pastikan barang masih ada dan kondisinya sama dengan lembar kondisi.</p>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <form method="post" action="{{ route('seller.orders.confirm', $order) }}">@csrf<button class="btn btn-primary" type="submit">Konfirmasi dan kemas</button></form>
                        <button class="btn btn-danger" type="button" data-open-dialog="dialog-tolak">Tolak pesanan</button>
                    </div>
                    <dialog id="dialog-tolak" class="modal" aria-labelledby="judul-tolak">
                        <form method="post" action="{{ route('seller.orders.reject', $order) }}">
                            @csrf
                            <div class="dialog-body grid gap-4"><h2 id="judul-tolak" class="title-3">Tolak pesanan {{ $order->code }}?</h2><p class="text-sm text-graphite">Stok kembali dan pembeli melihat alasan Anda.</p>
                                <x-field name="reason" label="Alasan" for="alasan-tolak" required><input id="alasan-tolak" name="reason" class="input" required placeholder="contoh: barang sudah laku di toko offline"></x-field></div>
                            <div class="dialog-actions"><button type="button" class="btn" data-close-dialog>Kembali</button><button type="submit" class="btn btn-danger">Ya, tolak</button></div>
                        </form>
                    </dialog>
                </section>
            @elseif ($order->status === 'diproses')
                <form method="post" action="{{ route('seller.orders.ship', $order) }}" class="panel grid gap-4" novalidate>
                    @csrf
                    <h2 class="title-3">Kirim barang</h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-field name="courier" label="Nama kurir" required><input id="courier" name="courier" class="input" value="{{ old('courier') }}" placeholder="contoh: JNE REG" required></x-field>
                        <x-field name="tracking_number" label="Nomor resi" required><input id="tracking_number" name="tracking_number" class="input num" value="{{ old('tracking_number') }}" required></x-field>
                    </div>
                    <button class="btn btn-primary justify-self-start" type="submit">Tandai sudah dikirim</button>
                </form>
            @elseif ($order->status === 'dikirim' && $order->payment_status === 'cod_menunggu')
                <section class="panel">
                    <h2 class="title-3">Status COD</h2>
                    <p class="mt-2 text-sm text-graphite">Dikirim lewat {{ $order->courier }}, resi <span class="num">{{ $order->tracking_number }}</span>. Catat hasil pembayaran setelah kurir mengabari.</p>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <form method="post" action="{{ route('seller.orders.cod-paid', $order) }}">@csrf<button class="btn btn-primary" type="submit">Uang COD sudah diterima</button></form>
                        <button class="btn btn-danger" type="button" data-open-dialog="dialog-cod">Pembeli menolak barang</button>
                    </div>
                    <dialog id="dialog-cod" class="modal" aria-labelledby="judul-cod">
                        <form method="post" action="{{ route('seller.orders.cod-failed', $order) }}">
                            @csrf
                            <div class="dialog-body grid gap-4"><h2 id="judul-cod" class="title-3">Catat COD gagal?</h2><p class="text-sm text-graphite">Pesanan dibatalkan dan stok kembali.</p>
                                <x-field name="reason" label="Keterangan dari kurir" for="alasan-cod" required><input id="alasan-cod" name="reason" class="input" required></x-field></div>
                            <div class="dialog-actions"><button type="button" class="btn" data-close-dialog>Kembali</button><button type="submit" class="btn btn-danger">Ya, COD gagal</button></div>
                        </form>
                    </dialog>
                </section>
            @elseif (in_array($order->status, ['diterima', 'selesai']) && $order->payment_status === 'cod_menunggu')
                <form method="post" action="{{ route('seller.orders.cod-paid', $order) }}" class="panel flex flex-wrap items-center justify-between gap-3">@csrf<p class="text-sm">Barang sudah sampai. Catat kalau uang COD sudah Anda terima.</p><button class="btn btn-primary" type="submit">Uang COD sudah diterima</button></form>
            @endif

            @if ($order->conformity)
                <div class="notice {{ $order->conformity->is_conform ? 'n-ok' : 'n-bad' }}"><div><strong>Jawaban pembeli: {{ $order->conformity->is_conform ? 'sesuai deskripsi' : 'tidak sesuai deskripsi' }}</strong>{{ $order->conformity->reason }}@if ($order->conformity->complaint) Laporan: {{ $order->conformity->complaint->status }}. @endif</div></div>
            @endif

            @include('partials.order-items')
        </div>
        <aside class="grid gap-6">
            <section class="panel text-sm">
                <h2 class="title-3 mb-3">Kirim ke</h2>
                <p class="font-semibold">{{ $order->checkout->recipient_name }}</p>
                <p class="num">{{ $order->checkout->recipient_phone }}</p>
                <p class="mt-2 whitespace-pre-line text-graphite">{{ $order->checkout->shipping_address }}</p>
            </section>
            <section class="panel"><h2 class="title-3 mb-4">Riwayat status</h2>@include('partials.order-timeline')</section>
        </aside>
    </div>
</x-layouts.dashboard>
