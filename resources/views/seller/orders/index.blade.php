@php use App\Support\Label; @endphp
<x-layouts.dashboard title="Pesanan masuk">
    <h1 class="title-1">Pesanan masuk</h1>
    <nav class="mt-6 flex flex-wrap gap-2" aria-label="Saring status">
        <a class="btn btn-sm" href="{{ route('seller.orders.index') }}" @if (! $status) aria-current="page" @endif>Semua</a>
        @foreach (['menunggu_konfirmasi', 'diproses', 'dikirim', 'diterima', 'selesai', 'bermasalah', 'dibatalkan'] as $key)
            <a class="btn btn-sm" href="{{ route('seller.orders.index', ['status' => $key]) }}" @if ($status === $key) aria-current="page" @endif>{{ Label::text(Label::ORDER_STATUS, $key) }}</a>
        @endforeach
    </nav>
    @if ($orders->isEmpty())
        <div class="panel mt-8 max-w-xl"><p class="title-3">Belum ada pesanan{{ $status ? ' dengan status ini' : '' }}.</p><p class="mt-2 text-graphite">Pesanan baru harus dikonfirmasi dalam 1x24 jam. Lewat dari itu, sistem membatalkannya.</p></div>
    @else
        <div class="table-wrap mt-6">
            <table class="data">
                <thead><tr><th scope="col">Pesanan</th><th scope="col">Barang</th><th scope="col">Status</th><th scope="col">Pembayaran</th><th scope="col" class="amt">Total</th><th scope="col"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($orders as $o)
                        <tr>
                            <td><span class="num font-semibold">{{ $o->code }}</span><br><span class="text-xs text-graphite">{{ $o->created_at->translatedFormat('j M Y, H.i') }}</span></td>
                            <td class="max-w-[280px]">{{ $o->items->pluck('product_name')->join(', ') }}</td>
                            <td><span class="badge {{ $o->statusTone() }}">{{ $o->statusLabel() }}</span></td>
                            <td><span class="badge {{ $o->paymentTone() }}">{{ $o->paymentLabel() }}</span></td>
                            <td class="amt">{{ Label::rupiah($o->total) }}</td>
                            <td><a class="btn btn-sm {{ $o->status === 'menunggu_konfirmasi' ? 'btn-dark' : '' }}" href="{{ route('seller.orders.show', $o) }}">{{ in_array($o->status, ['menunggu_konfirmasi', 'diproses']) ? 'Proses' : 'Lihat' }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-8">{{ $orders->links() }}</div>
    @endif
</x-layouts.dashboard>
