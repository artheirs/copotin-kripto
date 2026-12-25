<x-layouts.dashboard :title="'Verifikasi '.$v->store->name" area="admin">
    <nav class="crumbs" aria-label="Jejak"><a href="{{ route('admin.verifications.index') }}">Verifikasi penjual</a> / {{ $v->store->name }}</nav>
    <h1 class="title-1 mt-4">{{ $v->store->name }}</h1>

    <div class="mt-8 grid items-start gap-8 xl:grid-cols-[minmax(0,1fr)_380px]">
        <section class="sheet" aria-label="Data pengajuan">
            <div class="sheet-head"><h2>Data pengajuan</h2><span class="sheet-no">#VR-{{ str_pad($v->id, 4, '0', STR_PAD_LEFT) }}</span></div>
            <dl>
                <div class="row"><dt>Nama pemilik</dt><dd>{{ $v->owner_name }}</dd></div>
                <div class="row"><dt>Nama akun</dt><dd>{{ $v->store->user->name }} <span class="font-normal text-graphite">({{ $v->store->user->email }})</span></dd></div>
                <div class="row"><dt>Nomor WhatsApp</dt><dd class="num">{{ $v->phone }} <span class="font-normal text-graphite">· akun: {{ $v->store->user->phone }}</span></dd></div>
                <div class="row"><dt>Status nomor</dt><dd>
                    @if ($v->phoneConfirmed())<span class="badge b-ok">Terkonfirmasi {{ $v->phone_confirmed_at->translatedFormat('j M, H.i') }}</span>
                    @elseif ($v->code_sent_at)<span class="badge {{ $v->codeLocked() ? 'b-bad' : 'b-wait' }}">{{ $v->codeLocked() ? 'Kode salah 5 kali' : 'Kode dikirim '.$v->code_sent_at->translatedFormat('j M, H.i') }}</span>
                    @else<span class="badge b-info">Kode belum dikirim</span>@endif
                </dd></div>
                <div class="row"><dt>Alamat toko</dt><dd>{{ $v->address }}, {{ $v->store->city }}</dd></div>
                <div class="row"><dt>Diajukan</dt><dd class="num">{{ $v->created_at->translatedFormat('j M Y, H.i') }}</dd></div>
            </dl>
            @if ($v->status !== 'menunggu')
                <div class="sheet-foot"><span>{{ ucfirst($v->status) }} oleh {{ $v->reviewer?->name }}, {{ $v->reviewed_at?->translatedFormat('j M Y') }}</span>@if ($v->rejection_reason)<span>{{ $v->rejection_reason }}</span>@endif</div>
            @endif
        </section>

        @if ($v->status === 'menunggu')
            <div class="panel grid gap-4">
                <h2 class="title-3">Keputusan</h2>
                <ul class="grid gap-1 text-sm text-graphite">
                    <li>Nomor WhatsApp terkonfirmasi lewat kode.</li>
                    <li>Nama pemilik wajar dan cocok dengan nama akun atau profil WhatsApp.</li>
                    <li>Alamat toko lengkap dan masuk akal untuk kota yang dipilih.</li>
                </ul>
                @unless ($v->phoneConfirmed())
                    <form method="post" action="{{ route('admin.verifications.send-code', $v) }}" target="_blank" data-no-loading>@csrf
                        <button class="btn btn-dark btn-block" type="submit">{{ $v->code_sent_at ? 'Kirim ulang kode lewat WhatsApp' : 'Kirim kode lewat WhatsApp' }}</button>
                    </form>
                    <p class="text-xs text-graphite">WhatsApp terbuka di tab baru dengan pesan berisi kode. Kode lama otomatis tidak berlaku. Muat ulang halaman ini untuk melihat status terbaru.</p>
                @endunless
                @error('approve')<p class="error-text">{{ $message }}</p>@enderror
                <form method="post" action="{{ route('admin.verifications.approve', $v) }}">@csrf<button class="btn btn-primary btn-block" type="submit" @disabled(! $v->phoneConfirmed())>Setujui penjual</button></form>
                <button class="btn btn-danger btn-block" type="button" data-open-dialog="dialog-tolak">Tolak dengan alasan</button>
                <dialog id="dialog-tolak" class="modal" aria-labelledby="judul-tolak">
                    <form method="post" action="{{ route('admin.verifications.reject', $v) }}">
                        @csrf
                        <div class="dialog-body grid gap-4"><h2 id="judul-tolak" class="title-3">Tolak pengajuan {{ $v->store->name }}?</h2>
                            <x-field name="reason" label="Alasan untuk penjual" for="alasan" required><input id="alasan" name="reason" class="input" required placeholder="contoh: alamat toko kurang lengkap, mohon tulis nama jalan"></x-field></div>
                        <div class="dialog-actions"><button type="button" class="btn" data-close-dialog>Batal</button><button type="submit" class="btn btn-danger">Tolak</button></div>
                    </form>
                </dialog>
            </div>
        @endif
    </div>
</x-layouts.dashboard>
