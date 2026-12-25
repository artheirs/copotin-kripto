<x-layouts.dashboard title="Verifikasi penjual" area="admin">
    <h1 class="title-1">Verifikasi penjual</h1>
    <nav class="mt-6 flex flex-wrap gap-2" aria-label="Saring status">
        @foreach (['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'semua' => 'Semua'] as $key => $label)
            <a class="btn btn-sm" href="{{ route('admin.verifications.index', ['status' => $key]) }}" @if ($status === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    @if ($items->isEmpty())
        <div class="panel mt-8 max-w-xl"><p class="title-3">Tidak ada pengajuan {{ $status === 'semua' ? '' : $status }}.</p><p class="mt-2 text-graphite">Pengajuan baru muncul di sini, diurutkan dari yang paling lama menunggu.</p></div>
    @else
        <div class="table-wrap mt-6">
            <table class="data">
                <thead><tr><th scope="col">Toko</th><th scope="col">Pemilik</th><th scope="col">Nomor</th><th scope="col">Diajukan</th><th scope="col">Status</th><th scope="col"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($items as $v)
                        <tr>
                            <td><strong>{{ $v->store->name }}</strong><br><span class="text-xs text-graphite">{{ $v->store->city }} · akun {{ $v->store->user->email }}</span></td>
                            <td>{{ $v->owner_name }}</td>
                            <td class="num">{{ $v->phone }}<br><span class="text-xs text-graphite">{{ $v->phoneConfirmed() ? 'terkonfirmasi' : ($v->code_sent_at ? 'kode dikirim' : 'kode belum dikirim') }}</span></td>
                            <td class="num">{{ $v->created_at->translatedFormat('j M Y, H.i') }}</td>
                            <td><span class="badge {{ ['menunggu' => 'b-wait', 'disetujui' => 'b-ok', 'ditolak' => 'b-bad'][$v->status] }}">{{ ucfirst($v->status) }}</span></td>
                            <td><a class="btn btn-sm {{ $v->status === 'menunggu' ? 'btn-dark' : '' }}" href="{{ route('admin.verifications.show', $v) }}">{{ $v->status === 'menunggu' ? 'Periksa' : 'Lihat' }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-8">{{ $items->links() }}</div>
    @endif
</x-layouts.dashboard>
