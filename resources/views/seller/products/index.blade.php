@php use App\Support\Label; @endphp
<x-layouts.dashboard title="Barang saya">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <h1 class="title-1">Barang saya</h1>
        <a class="btn btn-primary" href="{{ route('seller.products.create') }}">Tambah barang</a>
    </div>

    <nav class="mt-6 flex flex-wrap gap-2" aria-label="Saring status">
        <a class="btn btn-sm" href="{{ route('seller.products.index') }}" @if (! $status) aria-current="page" @endif>Semua <span class="num">({{ $counts->sum() }})</span></a>
        @foreach (Label::PRODUCT_STATUS as $key => [$label])
            @if ($counts[$key] ?? 0)
                <a class="btn btn-sm" href="{{ route('seller.products.index', ['status' => $key]) }}" @if ($status === $key) aria-current="page" @endif>{{ $label }} <span class="num">({{ $counts[$key] }})</span></a>
            @endif
        @endforeach
    </nav>

    @if ($products->isEmpty())
        <div class="panel mt-8 max-w-xl">
            <p class="title-3">{{ $status ? 'Tidak ada barang dengan status ini.' : 'Belum ada barang.' }}</p>
            <p class="mt-2 text-graphite">Tambah barang dengan lembar kondisi dan tiga foto. {{ $store->isVerified() ? 'Setelah diajukan, admin memeriksanya sebelum tayang.' : 'Sebelum verifikasi disetujui, barang disimpan sebagai draf.' }}</p>
        </div>
    @else
        <div class="table-wrap mt-6">
            <table class="data">
                <thead><tr><th scope="col">Barang</th><th scope="col">Status</th><th scope="col" class="amt">Harga</th><th scope="col" class="amt">Stok</th><th scope="col"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($products as $p)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <x-photo :image="$p->coverImage" alt="" class="w-16 shrink-0 rounded-[4px] border border-line" />
                                    <div class="min-w-0">
                                        <p class="font-semibold">{{ $p->name }}</p>
                                        <p class="num text-xs text-graphite">#{{ $p->listingNumber() }} · diubah {{ $p->updated_at->translatedFormat('j M') }}</p>
                                        @if ($p->status === 'ditolak' && $p->latestModeration)
                                            <p class="mt-1 text-xs font-semibold text-bad-fg">{{ Label::REJECT_REASON[$p->latestModeration->reason_code] ?? '' }}@if ($p->latestModeration->note): {{ $p->latestModeration->note }}@endif</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td><x-badge :map="Label::PRODUCT_STATUS" :value="$p->status" /></td>
                            <td class="amt">{{ Label::rupiah($p->price) }}</td>
                            <td class="amt">{{ $p->stock }}</td>
                            <td>
                                <div class="flex flex-wrap justify-end gap-2">
                                    @if (in_array($p->status, ['draf', 'ditolak']) && $store->isVerified())
                                        <form method="post" action="{{ route('seller.products.submit', $p->id) }}">@csrf<button class="btn btn-sm btn-dark" type="submit">Ajukan</button></form>
                                    @endif
                                    @if ($p->status === 'tayang')
                                        <a class="btn btn-sm" href="{{ route('product.show', $p) }}">Lihat</a>
                                        <form method="post" action="{{ route('seller.products.deactivate', $p->id) }}">@csrf<button class="btn btn-sm" type="submit">Tarik</button></form>
                                    @elseif ($p->status === 'nonaktif')
                                        <form method="post" action="{{ route('seller.products.activate', $p->id) }}">@csrf<button class="btn btn-sm" type="submit">Tayangkan lagi</button></form>
                                    @endif
                                    @if ($p->isEditableBySeller())<a class="btn btn-sm" href="{{ route('seller.products.edit', $p->id) }}">Ubah</a>@endif
                                    @if (in_array($p->status, ['draf', 'ditolak', 'nonaktif']))
                                        <button class="btn btn-sm btn-ghost" type="button" data-open-dialog="hapus-{{ $p->id }}">Hapus</button>
                                        <dialog id="hapus-{{ $p->id }}" class="modal" aria-labelledby="hapus-judul-{{ $p->id }}">
                                            <div class="dialog-body"><h2 id="hapus-judul-{{ $p->id }}" class="title-3">Hapus "{{ $p->name }}"?</h2><p class="mt-2 text-sm text-graphite">Listing hilang dari daftar Anda. Riwayat pesanan yang pernah memakai barang ini tetap tersimpan.</p></div>
                                            <form method="post" action="{{ route('seller.products.destroy', $p->id) }}" class="dialog-actions">@csrf @method('delete')<button type="button" class="btn" data-close-dialog>Batal</button><button type="submit" class="btn btn-danger">Ya, hapus</button></form>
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
