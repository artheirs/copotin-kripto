@php use App\Support\Label; @endphp
<x-layouts.dashboard title="Semua pesanan" area="admin">
    <h1 class="title-1">Semua pesanan</h1>
    <form method="get" class="mt-6 flex flex-wrap items-end gap-2" role="search" data-no-loading>
        <div class="field min-w-[200px] flex-1"><label class="field-label" for="cari-kode">Kode pesanan</label><input id="cari-kode" name="q" value="{{ $q }}" class="input num" placeholder="PS-..."></div>
        <div class="field"><label class="field-label" for="saring-status">Status pesanan</label>
            <select id="saring-status" name="status" class="select"><option value="">Semua</option>@foreach (Label::ORDER_STATUS as $k => [$l])<option value="{{ $k }}" @selected($status === $k)>{{ $l }}</option>@endforeach</select></div>
        <div class="field"><label class="field-label" for="saring-bayar">Status bayar</label>
            <select id="saring-bayar" name="bayar" class="select"><option value="">Semua</option>@foreach (Label::PAYMENT_STATUS as $k => [$l])<option value="{{ $k }}" @selected($pay === $k)>{{ $l }}</option>@endforeach</select></div>
        <button class="btn" type="submit">Terapkan</button>
    </form>
    @if ($orders->isEmpty())
        <div class="panel mt-8 max-w-xl"><p class="title-3">Belum ada pesanan{{ $q || $status || $pay ? ' yang cocok dengan saringan ini' : '' }}.</p></div>
    @else
        <div class="table-wrap mt-6">
            <table class="data">
                <thead><tr><th scope="col">Pesanan</th><th scope="col">Pembeli</th><th scope="col">Toko</th><th scope="col">Status</th><th scope="col">Pembayaran</th><th scope="col" class="amt">Total</th></tr></thead>
                <tbody>
                    @foreach ($orders as $o)
                        <tr>
                            <td><span class="num font-semibold">{{ $o->code }}</span><br><span class="text-xs text-graphite">{{ $o->created_at->translatedFormat('j M Y, H.i') }} · {{ $o->items->pluck('product_name')->join(', ') }}</span></td>
                            <td>{{ $o->checkout->buyer->name }}</td>
                            <td>{{ $o->store->name }}</td>
                            <td><span class="badge {{ $o->statusTone() }}">{{ $o->statusLabel() }}</span></td>
                            <td><span class="badge {{ $o->paymentTone() }}">{{ $o->paymentLabel() }}</span></td>
                            <td class="amt font-semibold">{{ Label::rupiah($o->total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-8">{{ $orders->links() }}</div>
    @endif
</x-layouts.dashboard>
