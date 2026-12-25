@php use App\Support\Label; @endphp
<x-layouts.dashboard title="Laporan tidak sesuai" area="admin">
    <h1 class="title-1">Laporan tidak sesuai</h1>
    <p class="mt-2 max-w-2xl text-graphite">Pembeli menjawab "tidak sesuai deskripsi". Kalau laporan diterima, pesanan dicatat dana dikembalikan dan tidak dihitung sebagai omzet toko. Uang dan barangnya dikembalikan langsung antara pembeli dan penjual.</p>
    <nav class="mt-6 flex flex-wrap gap-2" aria-label="Saring status">
        @foreach (['terbuka' => 'Terbuka', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak', 'semua' => 'Semua'] as $key => $label)
            <a class="btn btn-sm" href="{{ route('admin.complaints.index', ['status' => $key]) }}" @if ($status === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    @if ($complaints->isEmpty())
        <div class="panel mt-8 max-w-xl"><p class="title-3">Tidak ada laporan {{ $status === 'semua' ? '' : $status }}.</p></div>
    @else
        <div class="mt-8 grid gap-6">
            @foreach ($complaints as $c)
                @php $order = $c->conformity->order; @endphp
                <article class="sheet">
                    <div class="sheet-head"><h2>Pesanan <span class="num">{{ $order->code }}</span> · {{ $order->store->name }}</h2><span class="sheet-no">dibuka {{ $c->created_at->translatedFormat('j M Y, H.i') }}</span></div>
                    <dl>
                        <div class="row"><dt>Barang</dt><dd>{{ $order->items->pluck('product_name')->join(', ') }} · {{ Label::rupiah($order->total) }}</dd></div>
                        <div class="row"><dt>Pembeli</dt><dd>{{ $order->checkout->buyer->name }}</dd></div>
                        <div class="row"><dt>Alasan pembeli</dt><dd>{{ $c->conformity->reason }}</dd></div>
                        @if ($c->conformity->photos->isNotEmpty())
                            <div class="row"><dt>Foto bukti</dt><dd class="flex flex-wrap gap-2">@foreach ($c->conformity->photos as $ph)<a href="{{ $ph->url() }}" target="_blank" rel="noopener"><img src="{{ $ph->url() }}" alt="Foto bukti pembeli" width="96" height="72" class="h-[72px] w-24 rounded-[4px] border border-line object-cover" loading="lazy"></a>@endforeach</dd></div>
                        @endif
                        @if ($c->status !== 'terbuka')<div class="row"><dt>Keputusan</dt><dd>{{ ucfirst($c->status) }}: {{ $c->decision_note }}</dd></div>@endif
                    </dl>
                    @if ($c->status === 'terbuka')
                        <form method="post" action="{{ route('admin.complaints.decide', $c) }}" class="grid gap-3 border-t border-ink p-4" novalidate>
                            @csrf
                            <fieldset class="grid gap-2 sm:grid-cols-2"><legend class="field-label mb-1">Keputusan</legend>
                                <label class="choice"><input type="radio" name="decision" value="diterima" required> <span><strong class="block">Terima laporan</strong><span class="text-sm text-graphite">Status bayar jadi "dikembalikan".</span></span></label>
                                <label class="choice"><input type="radio" name="decision" value="ditolak"> <span><strong class="block">Tolak laporan</strong><span class="text-sm text-graphite">Pesanan selesai seperti biasa.</span></span></label>
                            </fieldset>
                            <label class="field-label" for="catatan-{{ $c->id }}">Catatan keputusan</label>
                            <input id="catatan-{{ $c->id }}" name="decision_note" class="input" required placeholder="dasar keputusan, dibaca pembeli dan penjual">
                            <button class="btn btn-dark justify-self-start" type="submit">Simpan keputusan</button>
                        </form>
                    @endif
                </article>
            @endforeach
        </div>
        <div class="mt-8">{{ $complaints->links() }}</div>
    @endif
</x-layouts.dashboard>
