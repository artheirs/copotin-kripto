@php use App\Support\Label; @endphp
<x-layouts.dashboard title="Moderasi listing" area="admin">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><h1 class="title-1">Moderasi listing</h1><p class="mt-2 text-graphite">Diurutkan dari yang paling lama menunggu. Target pemeriksaan 1x24 jam.</p></div>
        @if ($products->isNotEmpty())<a class="btn btn-primary" href="{{ route('admin.moderation.show', $products->first()->id) }}">Periksa dari yang terlama</a>@endif
    </div>
    @if ($products->isEmpty())
        <div class="panel mt-8 max-w-xl"><p class="title-3">Antrean kosong.</p><p class="mt-2 text-graphite">Listing yang diajukan penjual terverifikasi muncul di sini.</p></div>
    @else
        <div class="table-wrap mt-8">
            <table class="data">
                <thead><tr><th scope="col">Listing</th><th scope="col">Toko</th><th scope="col">Kondisi</th><th scope="col">Menunggu</th><th scope="col"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($products as $p)
                        @php $hours = $p->submitted_at ? (int) $p->submitted_at->diffInHours(now()) : 0; @endphp
                        <tr>
                            <td><div class="flex items-center gap-3"><x-photo :image="$p->coverImage" alt="" class="w-16 shrink-0 rounded-[4px] border border-line" />
                                <div><p class="font-semibold">{{ $p->name }}</p><p class="num text-xs text-graphite">#{{ $p->listingNumber() }} · {{ $p->category->name }}</p></div></div></td>
                            <td>{{ $p->store->name }}</td>
                            <td><x-meter :product="$p" /></td>
                            <td><span @class(['badge', 'b-bad' => $hours >= 24, 'b-wait' => $hours < 24])>{{ $p->submitted_at?->diffForHumans(null, true) }}{{ $hours >= 24 ? ', lewat target' : '' }}</span></td>
                            <td><a class="btn btn-sm btn-dark" href="{{ route('admin.moderation.show', $p->id) }}">Periksa</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    @endif
</x-layouts.dashboard>
