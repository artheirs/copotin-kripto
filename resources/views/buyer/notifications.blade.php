<x-layouts.app title="Notifikasi">
<div class="container-page pt-10">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <h1 class="title-1">Notifikasi</h1>
        @if (auth()->user()->unreadNotifications()->exists())
            <form method="post" action="{{ route('notifications.read-all') }}">@csrf<button class="btn btn-sm" type="submit">Tandai semua sudah dibaca</button></form>
        @endif
    </div>
    <div class="mt-6"><x-flash /></div>

    @if ($notifications->isEmpty())
        <div class="panel mt-8 max-w-xl">
            <p class="title-3">Belum ada notifikasi.</p>
            <p class="mt-2 text-graphite">Notifikasi muncul saat pesanan berubah status, listing selesai dimoderasi, atau verifikasi toko diputuskan.</p>
        </div>
    @else
        <ul class="mt-8 max-w-3xl divide-y divide-line overflow-hidden rounded-[8px] border border-line bg-surface">
            @foreach ($notifications as $n)
                @php $tone = ['ok' => 'b-ok', 'bad' => 'b-bad', 'wait' => 'b-wait'][$n->data['jenis'] ?? 'info'] ?? 'b-info'; @endphp
                <li>
                    <a href="{{ route('notifications.open', $n->id) }}" @class(['notif', 'is-unread' => ! $n->read_at])>
                        <span @class(['notif-dot', $tone]) aria-hidden="true"></span>
                        <span class="min-w-0 flex-1">
                            <span class="block font-semibold">{{ $n->data['judul'] ?? '' }}@if (! $n->read_at)<span class="sr-only"> (belum dibaca)</span>@endif</span>
                            <span class="mt-0.5 block text-sm text-graphite">{{ $n->data['isi'] ?? '' }}</span>
                        </span>
                        <time class="num shrink-0 text-xs text-graphite" datetime="{{ $n->created_at->toIso8601String() }}">{{ $n->created_at->diffForHumans() }}</time>
                    </a>
                </li>
            @endforeach
        </ul>
        <div class="mt-8 max-w-3xl">{{ $notifications->links() }}</div>
    @endif
</div>
</x-layouts.app>
