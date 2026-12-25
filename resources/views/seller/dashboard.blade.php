@php use App\Support\Label; @endphp
<x-layouts.dashboard title="Ringkasan toko">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="title-1">{{ $store->name }}</h1>
            <p class="mt-2"><x-badge :map="Label::STORE_STATUS" :value="$store->verification_status" /></p>
        </div>
        @if ($store->isVerified())<a class="btn btn-primary" href="{{ route('seller.products.create') }}">Tambah barang</a>@endif
    </div>

    @if (! $store->isVerified())
        <div class="notice {{ $store->verification_status === 'ditolak' ? 'n-bad' : 'n-wait' }} mt-6"><div>
            @switch($store->verification_status)
                @case('belum_mengajukan')<strong>Ajukan verifikasi penjual dulu.</strong>Sebelum disetujui admin, barang hanya bisa disimpan sebagai draf. <a class="font-semibold underline" href="{{ route('seller.verification') }}">Ajukan sekarang</a>@break
                @case('menunggu')<strong>Verifikasi sedang diperiksa admin.</strong>Sambil menunggu, Anda dapat menyiapkan barang sebagai draf.@break
                @case('ditolak')<strong>Verifikasi ditolak.</strong>{{ $store->latestVerification?->rejection_reason }} <a class="font-semibold underline" href="{{ route('seller.verification') }}">Ajukan ulang</a>@break
                @default<strong>Toko ditangguhkan admin.</strong>Semua listing tidak tampil di katalog.
            @endswitch
        </div></div>
    @endif

    <div class="kpis mt-8">
        <a class="kpi focus" href="{{ route('seller.orders.index', ['status' => 'menunggu_konfirmasi']) }}"><div class="k-val">{{ $toConfirm->count() }}</div><div class="k-lbl">perlu dikonfirmasi</div></a>
        <a class="kpi" href="{{ route('seller.orders.index', ['status' => 'diproses']) }}"><div class="k-val">{{ $toShip }}</div><div class="k-lbl">perlu dikirim</div></a>
        <a class="kpi" href="{{ route('seller.products.index', ['status' => 'tayang']) }}"><div class="k-val">{{ $productCounts['tayang'] ?? 0 }}</div><div class="k-lbl">barang tayang</div></a>
        <a class="kpi" href="{{ route('seller.products.index', ['status' => 'menunggu_moderasi']) }}"><div class="k-val">{{ $productCounts['menunggu_moderasi'] ?? 0 }}</div><div class="k-lbl">menunggu moderasi</div></a>
    </div>

    <div class="mt-10 grid items-start gap-8 xl:grid-cols-[minmax(0,1fr)_360px]">
        <section aria-labelledby="perlu-konfirmasi">
            <div class="section-head"><h2 id="perlu-konfirmasi" class="title-3">Perlu dikonfirmasi</h2><a class="link-quiet" href="{{ route('seller.orders.index') }}">Semua pesanan</a></div>
            @if ($toConfirm->isEmpty())
                <p class="text-graphite">Tidak ada pesanan yang menunggu. Pesanan baru muncul di sini dengan sisa waktu konfirmasinya.</p>
            @else
                <div class="table-wrap">
                    <table class="data">
                        <thead><tr><th scope="col">Pesanan</th><th scope="col">Barang</th><th scope="col">Sisa waktu</th><th scope="col" class="amt">Total</th><th scope="col"><span class="sr-only">Aksi</span></th></tr></thead>
                        <tbody>
                            @foreach ($toConfirm as $o)
                                <tr>
                                    <td class="num font-semibold">{{ $o->code }}</td>
                                    <td>{{ $o->items->pluck('product_name')->join(', ') }}</td>
                                    <td>@php $left = now()->diffInMinutes($o->confirm_deadline_at, false); @endphp
                                        <span @class(['badge', 'b-bad' => $left < 180, 'b-wait' => $left >= 180])>{{ $left > 0 ? intdiv($left, 60).' jam '.($left % 60).' mnt' : 'lewat batas' }}</span></td>
                                    <td class="amt">{{ Label::rupiah($o->total) }}</td>
                                    <td><a class="btn btn-sm btn-dark" href="{{ route('seller.orders.show', $o) }}">Proses</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if ($rejected->isNotEmpty())
                <div class="section-head mt-10"><h2 class="title-3">Listing ditolak admin</h2></div>
                <ul class="grid gap-3">
                    @foreach ($rejected as $p)
                        <li class="panel flex flex-wrap items-center justify-between gap-3 !p-4">
                            <div><p class="font-semibold">{{ $p->name }}</p><p class="text-sm text-bad-fg">{{ Label::REJECT_REASON[$p->latestModeration?->reason_code] ?? '' }}@if ($p->latestModeration?->note): {{ $p->latestModeration->note }}@endif</p></div>
                            <a class="btn btn-sm" href="{{ route('seller.products.edit', $p->id) }}">Perbaiki</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="sheet" aria-label="Catatan toko">
            <div class="sheet-head"><h2>Yang dilihat pembeli</h2><span class="sheet-no">dari data pesanan</span></div>
            <div class="p-4">@include('partials.store-scores')</div>
            <div class="sheet-foot"><span>COD {{ $store->cod_enabled ? 'aktif' : 'mati' }} · ongkir {{ Label::rupiah($store->shipping_fee) }}</span><a class="font-semibold text-ink" href="{{ route('seller.store.edit') }}">Ubah</a></div>
        </section>
    </div>
</x-layouts.dashboard>
