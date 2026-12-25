@php use App\Support\Label; @endphp
<x-layouts.app title="Pesanan saya">
<div class="container-page pt-10">
    <h1 class="title-1">Pesanan saya</h1>
    <div class="mt-6"><x-flash /></div>
    @if ($orders->isEmpty())
        <div class="panel mt-8 max-w-xl">
            <p class="title-3">Belum ada pesanan.</p>
            <p class="mt-2 text-graphite">Pesanan muncul di sini setelah checkout. Satu checkout bisa menjadi beberapa pesanan kalau barangnya dari toko berbeda.</p>
            <a class="btn btn-primary mt-5" href="{{ route('catalog') }}">Cari barang</a>
        </div>
    @else
        <div class="table-wrap mt-8">
            <table class="data">
                <caption class="sr-only">Daftar pesanan</caption>
                <thead><tr><th scope="col">Pesanan</th><th scope="col">Toko</th><th scope="col">Barang</th><th scope="col">Status</th><th scope="col">Pembayaran</th><th scope="col" class="amt">Total</th><th scope="col"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td><span class="num font-semibold">{{ $order->code }}</span><br><span class="text-xs text-graphite">{{ $order->created_at->translatedFormat('j M Y, H.i') }}</span></td>
                            <td>{{ $order->store->name }}</td>
                            <td class="max-w-[260px]">{{ $order->items->pluck('product_name')->join(', ') }}</td>
                            <td><span class="badge {{ $order->statusTone() }}">{{ $order->statusLabel() }}</span></td>
                            <td><span class="badge {{ $order->paymentTone() }}">{{ $order->paymentLabel() }}</span></td>
                            <td class="amt font-semibold">{{ Label::rupiah($order->total) }}</td>
                            <td><a class="btn btn-sm" href="{{ route('orders.show', $order) }}">Lihat</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-8">{{ $orders->links() }}</div>
    @endif
</div>
</x-layouts.app>
