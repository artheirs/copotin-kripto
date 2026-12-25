<x-layouts.dashboard title="Panel admin" area="admin">
    <h1 class="title-1">Yang perlu diurus</h1>

    {{-- Fokus layar: tiga antrean. Moderasi diberi latar gelap karena paling sering dan punya target 1x24 jam. --}}
    <div class="kpis mt-8 !grid-cols-1 sm:!grid-cols-3">
        <a class="kpi focus" href="{{ route('admin.moderation.index') }}">
            <div class="k-val">{{ $queue['moderation'] }}</div><div class="k-lbl">listing menunggu moderasi</div>
            @if ($oldestListing)<div class="mt-2 text-xs text-[#D6D3CC]">terlama sejak {{ $oldestListing->submitted_at?->diffForHumans() }}</div>@endif
        </a>
        <a class="kpi" href="{{ route('admin.verifications.index') }}"><div class="k-val">{{ $queue['verifications'] }}</div><div class="k-lbl">pengajuan verifikasi penjual</div></a>
        <a class="kpi" href="{{ route('admin.complaints.index') }}"><div class="k-val">{{ $queue['complaints'] }}</div><div class="k-lbl">laporan tidak sesuai terbuka</div></a>
    </div>

    <div class="mt-12 grid items-start gap-10 xl:grid-cols-[minmax(0,1fr)_340px]">
        <section aria-labelledby="log-terbaru">
            <div class="section-head"><h2 id="log-terbaru" class="title-3">Tindakan admin terakhir</h2><a class="link-quiet" href="{{ route('admin.logs.index') }}">Log lengkap</a></div>
            @if ($logs->isEmpty())
                <p class="text-graphite">Belum ada tindakan admin yang tercatat.</p>
            @else
                <ul class="divide-y divide-line border-y border-line">
                    @foreach ($logs as $log)
                        <li class="flex flex-wrap items-baseline justify-between gap-2 py-3 text-sm">
                            <span><strong>{{ $log->admin->name }}</strong> {{ str_replace('_', ' ', $log->action) }} <span class="text-graphite">{{ $log->subject_type }} #{{ $log->subject_id }}</span></span>
                            <span class="num text-xs text-graphite">{{ $log->created_at->translatedFormat('j M, H.i') }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
        <section class="sheet" aria-label="Isi platform">
            <div class="sheet-head"><h2>Isi platform</h2><span class="sheet-no">saat ini</span></div>
            <dl>
                <div class="row"><dt>Pengguna</dt><dd class="num">{{ $totals['users'] }}</dd></div>
                <div class="row"><dt>Penjual terverifikasi</dt><dd class="num">{{ $totals['stores'] }}</dd></div>
                <div class="row"><dt>Listing tayang</dt><dd class="num">{{ $totals['live'] }}</dd></div>
                <div class="row"><dt>Pesanan</dt><dd class="num">{{ $totals['orders'] }} <span class="font-normal text-graphite">({{ $totals['done'] }} selesai)</span></dd></div>
            </dl>
        </section>
    </div>
</x-layouts.dashboard>
