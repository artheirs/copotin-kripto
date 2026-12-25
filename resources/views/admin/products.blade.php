@php use App\Support\Label; @endphp
<x-layouts.dashboard title="Semua listing" area="admin">
    <h1 class="title-1">Semua listing</h1>
    <p class="mt-2 max-w-2xl text-graphite">Listing yang melanggar bisa diturunkan. Setelah diturunkan, penjual tidak bisa menayangkannya lagi.</p>

    <form method="get" class="mt-6 flex flex-wrap items-end gap-2" role="search" data-no-loading>
        <div class="field min-w-[220px] flex-1"><label class="field-label" for="cari-barang">Cari nama barang atau toko</label><input id="cari-barang" name="q" value="{{ $q }}" class="input"></div>
        <div class="field"><label class="field-label" for="saring-status">Status</label>
            <select id="saring-status" name="status" class="select"><option value="">Semua status</option>@foreach (Label::PRODUCT_STATUS as $k => [$l])<option value="{{ $k }}" @selected($status === $k)>{{ $l }}</option>@endforeach</select></div>
        <button class="btn" type="submit">Terapkan</button>
    </form>

    @if ($products->isEmpty())
        <div class="panel mt-8 max-w-xl"><p class="title-3">Tidak ada listing yang cocok.</p></div>
    @else
        <div class="table-wrap mt-6">
            <table class="data">
                <thead><tr><th scope="col">Listing</th><th scope="col">Toko</th><th scope="col">Status</th><th scope="col" class="amt">Harga</th><th scope="col"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($products as $p)
                        <tr>
                            <td><div class="flex items-center gap-3"><x-photo :image="$p->coverImage" alt="" class="w-16 shrink-0 rounded-[4px] border border-line" />
                                <div><p class="font-semibold">{{ $p->name }}</p><p class="num text-xs text-graphite">#{{ $p->listingNumber() }} · {{ $p->category->name }}</p></div></div></td>
                            <td>{{ $p->store->name }}</td>
                            <td><x-badge :map="Label::PRODUCT_STATUS" :value="$p->status" /></td>
                            <td class="amt">{{ Label::rupiah($p->price) }}</td>
                            <td class="text-right">
                                <div class="flex flex-wrap justify-end gap-2">
                                    @if ($p->status === 'menunggu_moderasi')<a class="btn btn-sm" href="{{ route('admin.moderation.show', $p->id) }}">Moderasi</a>@endif
                                    @if ($p->status === 'tayang')<a class="btn btn-sm" href="{{ route('product.show', $p) }}">Lihat</a>@endif
                                    @if (in_array($p->status, ['tayang', 'nonaktif', 'habis', 'menunggu_moderasi']))
                                        <button class="btn btn-sm btn-danger" type="button" data-open-dialog="turun-{{ $p->id }}">Turunkan</button>
                                        <dialog id="turun-{{ $p->id }}" class="modal text-left" aria-labelledby="turun-judul-{{ $p->id }}">
                                            <form method="post" action="{{ route('admin.products.takedown', $p->id) }}">@csrf
                                                <div class="dialog-body grid gap-4"><h2 id="turun-judul-{{ $p->id }}" class="title-3">Turunkan "{{ $p->name }}"?</h2>
                                                    <p class="text-sm text-graphite">Listing hilang dari katalog dan penjual mendapat notifikasi beserta alasannya.</p>
                                                    <x-field name="reason" label="Alasan pelanggaran" for="alasan-turun-{{ $p->id }}" required><input id="alasan-turun-{{ $p->id }}" name="reason" class="input" required></x-field></div>
                                                <div class="dialog-actions"><button type="button" class="btn" data-close-dialog>Batal</button><button type="submit" class="btn btn-danger">Turunkan</button></div>
                                            </form>
                                        </dialog>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    @endif
</x-layouts.dashboard>
