<x-layouts.dashboard title="Log aktivitas admin" area="admin">
    <h1 class="title-1">Log aktivitas admin</h1>
    <p class="mt-2 text-graphite">Setiap keputusan admin dan setiap pengiriman kode verifikasi tercatat di sini.</p>
    @if ($logs->isEmpty())
        <div class="panel mt-8 max-w-xl"><p class="title-3">Belum ada catatan.</p></div>
    @else
        <div class="table-wrap mt-8">
            <table class="data">
                <thead><tr><th scope="col">Waktu</th><th scope="col">Admin</th><th scope="col">Tindakan</th><th scope="col">Objek</th><th scope="col">Perubahan</th><th scope="col">IP</th></tr></thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td class="num whitespace-nowrap">{{ $log->created_at->translatedFormat('j M Y, H.i.s') }}</td>
                            <td>{{ $log->admin->name }}</td>
                            <td>{{ str_replace('_', ' ', $log->action) }}</td>
                            <td class="num">{{ $log->subject_type }} #{{ $log->subject_id }}</td>
                            <td class="text-xs">@if ($log->new_values)@foreach ($log->new_values as $k => $val){{ $k }}: {{ is_array($val) ? json_encode($val) : $val }}@if (! $loop->last), @endif @endforeach @else - @endif</td>
                            <td class="num text-xs text-graphite">{{ $log->ip_address }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-8">{{ $logs->links() }}</div>
    @endif
</x-layouts.dashboard>
