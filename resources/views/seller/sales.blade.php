@php use App\Support\Label; $max = max(1, $series->max('omzet')); @endphp
<x-layouts.dashboard title="Riwayat penjualan">
    <h1 class="title-1">Riwayat penjualan</h1>
    <p class="mt-2 text-graphite">Omzet dihitung dari pesanan selesai. Pesanan yang laporannya diterima admin (dana dikembalikan) tidak ikut dihitung.</p>

    <div class="kpis mt-8">
        <div class="kpi focus"><div class="k-val">{{ Label::rupiah($summary['omzet']) }}</div><div class="k-lbl">omzet pesanan selesai</div></div>
        <div class="kpi"><div class="k-val">{{ $summary['selesai'] }}</div><div class="k-lbl">pesanan selesai</div></div>
        <div class="kpi"><div class="k-val">{{ $summary['batal'] }}</div><div class="k-lbl">pesanan dibatalkan</div></div>
        <div class="kpi"><div class="k-val">{{ $summary['dikembalikan'] }}</div><div class="k-lbl">dana dikembalikan</div></div>
    </div>

    {{-- Pertanyaan yang dijawab grafik: berapa omzet tiap bulan dalam 6 bulan terakhir? Angkanya ditulis langsung di batang. --}}
    <section class="mt-10" aria-labelledby="judul-grafik">
        <div class="section-head"><h2 id="judul-grafik" class="title-3">Omzet per bulan, 6 bulan terakhir</h2></div>
        <ol class="grid gap-3">
            @foreach ($series as $row)
                <li class="grid grid-cols-[80px_minmax(0,1fr)] items-center gap-4 text-sm sm:grid-cols-[96px_minmax(0,1fr)_210px]">
                    <span class="font-semibold">{{ $row['label'] }}</span>
                    <span class="h-6 overflow-hidden rounded-[3px] bg-paper-2" aria-hidden="true">
                        <span class="block h-full bg-ink" style="width: {{ $row['omzet'] > 0 ? max(2, round($row['omzet'] / $max * 100)) : 0 }}%"></span>
                    </span>
                    <span class="num col-span-2 text-right sm:col-span-1">{{ Label::rupiah($row['omzet']) }} <span class="text-graphite">· {{ $row['jumlah'] }} pesanan</span></span>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="mt-10" aria-labelledby="judul-riwayat">
        <div class="section-head"><h2 id="judul-riwayat" class="title-3">Pesanan selesai dan dibatalkan</h2></div>
        @if ($orders->isEmpty())
            <p class="text-graphite">Belum ada pesanan yang selesai atau dibatalkan.</p>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th scope="col">Pesanan</th><th scope="col">Barang</th><th scope="col">Status</th><th scope="col">Kesesuaian</th><th scope="col">Ulasan</th><th scope="col" class="amt">Total</th></tr></thead>
                    <tbody>
                        @foreach ($orders as $o)
                            <tr>
                                <td><a class="num font-semibold" href="{{ route('seller.orders.show', $o) }}">{{ $o->code }}</a><br><span class="text-xs text-graphite">{{ ($o->completed_at ?? $o->cancelled_at ?? $o->created_at)->translatedFormat('j M Y') }}</span></td>
                                <td>{{ $o->items->pluck('product_name')->join(', ') }}</td>
                                <td><span class="badge {{ $o->statusTone() }}">{{ $o->statusLabel() }}</span></td>
                                <td>{{ $o->conformity ? ($o->conformity->is_conform ? 'Sesuai' : 'Tidak sesuai') : '-' }}</td>
                                <td class="num">{{ $o->review ? $o->review->rating.'/5' : '-' }}</td>
                                <td class="amt">{{ Label::rupiah($o->total) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-8">{{ $orders->links() }}</div>
        @endif
    </section>
</x-layouts.dashboard>
