<x-layouts.dashboard title="Pengguna" area="admin">
    <h1 class="title-1">Pengguna</h1>
    <form method="get" class="mt-6 flex max-w-md gap-2" role="search" data-no-loading>
        <label for="cari-pengguna" class="sr-only">Cari nama atau email</label>
        <input id="cari-pengguna" name="q" value="{{ $q }}" class="input" placeholder="Cari nama atau email">
        <button class="btn" type="submit">Cari</button>
    </form>
    <div class="table-wrap mt-6">
        <table class="data">
            <thead><tr><th scope="col">Nama</th><th scope="col">Peran</th><th scope="col">Toko</th><th scope="col">Status</th><th scope="col"><span class="sr-only">Aksi</span></th></tr></thead>
            <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td><strong>{{ $u->name }}</strong><br><span class="text-xs text-graphite">{{ $u->email }} · daftar {{ $u->created_at->translatedFormat('j M Y') }}</span></td>
                        <td>{{ $u->roles->pluck('label')->join(', ') }}</td>
                        <td>{{ $u->store?->name ?? '-' }}</td>
                        <td><span class="badge {{ $u->status === 'aktif' ? 'b-ok' : 'b-bad' }}">{{ ucfirst($u->status) }}</span>@if ($u->suspended_reason)<span class="mt-1 block text-xs text-graphite">{{ $u->suspended_reason }}</span>@endif</td>
                        <td class="text-right">
                            @if ($u->hasRole('admin'))
                                <span class="text-xs text-graphite">Admin</span>
                            @elseif ($u->status === 'aktif')
                                <button class="btn btn-sm btn-danger" type="button" data-open-dialog="tangguh-{{ $u->id }}">Tangguhkan</button>
                                <dialog id="tangguh-{{ $u->id }}" class="modal text-left" aria-labelledby="tangguh-judul-{{ $u->id }}">
                                    <form method="post" action="{{ route('admin.users.suspend', $u) }}">@csrf
                                        <div class="dialog-body grid gap-4"><h2 id="tangguh-judul-{{ $u->id }}" class="title-3">Tangguhkan {{ $u->name }}?</h2><p class="text-sm text-graphite">Akun langsung keluar dari semua sesi. Kalau punya toko terverifikasi, tokonya ikut ditangguhkan dan listingnya hilang dari katalog.</p>
                                            <x-field name="reason" label="Alasan" for="alasan-{{ $u->id }}" required><input id="alasan-{{ $u->id }}" name="reason" class="input" required></x-field></div>
                                        <div class="dialog-actions"><button type="button" class="btn" data-close-dialog>Batal</button><button type="submit" class="btn btn-danger">Tangguhkan</button></div>
                                    </form>
                                </dialog>
                            @else
                                <form method="post" action="{{ route('admin.users.restore', $u) }}">@csrf<button class="btn btn-sm" type="submit">Pulihkan</button></form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-graphite">Tidak ada pengguna yang cocok dengan "{{ $q }}".</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-8">{{ $users->links() }}</div>
</x-layouts.dashboard>
