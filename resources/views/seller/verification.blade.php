@php use App\Support\Label; @endphp
<x-layouts.dashboard title="Verifikasi penjual">
    <h1 class="title-1">Verifikasi penjual</h1>
    <p class="mt-3"><x-badge :map="Label::STORE_STATUS" :value="$store->verification_status" /></p>

    <div class="mt-8 grid items-start gap-8 xl:grid-cols-[minmax(0,1fr)_360px]">
        @if (in_array($store->verification_status, ['belum_mengajukan', 'ditolak']))
            <form method="post" action="{{ route('seller.verification.store') }}" class="panel grid gap-4" novalidate>
                @csrf
                <h2 class="title-3">{{ $store->verification_status === 'ditolak' ? 'Ajukan ulang dengan data baru' : 'Data verifikasi' }}</h2>
                <p class="text-sm text-graphite">Tanpa KTP. Admin mengirim kode 6 digit ke nomor WhatsApp Anda untuk memastikan nomor itu aktif dan milik Anda.</p>
                @if ($store->verification_status === 'ditolak' && $history->first())
                    <div class="notice n-bad"><div><strong>Alasan penolakan sebelumnya</strong>{{ $history->first()->rejection_reason }}</div></div>
                @endif
                <x-field name="owner_name" label="Nama pemilik toko" required><input id="owner_name" name="owner_name" class="input" value="{{ old('owner_name', auth()->user()->name) }}" autocomplete="name" required></x-field>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-field name="phone" label="Nomor WhatsApp aktif" help="Kode verifikasi dikirim ke nomor ini." required><input id="phone" name="phone" type="tel" inputmode="tel" class="input" value="{{ old('phone', $store->whatsapp) }}" autocomplete="tel" required aria-describedby="phone-help"></x-field>
                    <x-field name="address" label="Alamat toko" required><input id="address" name="address" class="input" value="{{ old('address', $store->address) }}" autocomplete="street-address" required></x-field>
                </div>
                <label class="choice @error('consent') !border-bad-fg @enderror"><input type="checkbox" name="consent" value="1" @checked(old('consent'))>
                    <span class="text-sm">Data ini benar dan nomor WhatsApp ini milik saya, sesuai <a class="link-quiet" href="{{ route('terms') }}#data" target="_blank" rel="noopener">ketentuan dan privasi</a>.</span></label>
                @error('consent')<p class="error-text">{{ $message }}</p>@enderror
                <button class="btn btn-primary justify-self-start" type="submit">Kirim pengajuan</button>
            </form>
        @elseif ($store->verification_status === 'menunggu' && $current)
            <div class="panel grid gap-4">
                @if ($current->phoneConfirmed())
                    <h2 class="title-3">Nomor terkonfirmasi</h2>
                    <p class="text-graphite">Nomor WhatsApp <span class="num">{{ $current->phone }}</span> sudah terkonfirmasi. Admin sedang memeriksa data toko Anda. Sambil menunggu, barang bisa disimpan sebagai draf.</p>
                @elseif (! $current->code_sent_at)
                    <h2 class="title-3">Menunggu kode verifikasi</h2>
                    <p class="text-graphite">Admin akan mengirim kode 6 digit ke WhatsApp <span class="num">{{ $current->phone }}</span>. Anda juga akan menerima notifikasi di sini begitu kode dikirim.</p>
                @else
                    <h2 class="title-3">Masukkan kode verifikasi</h2>
                    <p class="text-graphite">Kode dikirim ke WhatsApp <span class="num">{{ $current->phone }}</span> pada {{ $current->code_sent_at->translatedFormat('j M, H.i') }}.</p>
                    @if ($current->codeLocked())
                        <div class="notice n-bad"><div><strong>Kode salah 5 kali</strong>Admin perlu mengirim kode baru sebelum Anda bisa mencoba lagi.</div></div>
                    @else
                        <form method="post" action="{{ route('seller.verification.confirm') }}" class="grid gap-4 sm:grid-cols-[minmax(0,220px)_auto] sm:items-end" novalidate>
                            @csrf
                            <x-field name="code" label="Kode 6 digit" required><input id="code" name="code" class="input num tracking-[0.3em]" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" required></x-field>
                            <button class="btn btn-primary" type="submit">Konfirmasi nomor</button>
                        </form>
                    @endif
                @endif
                <a class="btn justify-self-start" href="{{ route('seller.products.create') }}">Siapkan draf barang</a>
            </div>
        @else
            <div class="panel"><h2 class="title-3">{{ $store->isVerified() ? 'Toko sudah terverifikasi' : 'Toko ditangguhkan' }}</h2>
                <p class="mt-2 text-graphite">{{ $store->isVerified() ? 'Cap "Penjual terverifikasi" tampil di halaman toko dan setiap barang Anda.' : 'Hubungi admin untuk penjelasan.' }}</p>
                @if ($store->isVerified())<div class="mt-4"><x-stamp>Penjual terverifikasi</x-stamp></div>@endif
            </div>
        @endif

        <section class="sheet" aria-label="Riwayat pengajuan">
            <div class="sheet-head"><h2>Riwayat pengajuan</h2><span class="sheet-no">{{ $history->count() }} kali</span></div>
            @if ($history->isEmpty())
                <p class="p-4 text-sm text-graphite">Belum pernah mengajukan.</p>
            @else
                <dl>
                    @foreach ($history as $h)
                        <div class="row"><dt class="num">{{ $h->created_at->translatedFormat('j M Y') }}</dt><dd>{{ ucfirst($h->status) }}@if ($h->rejection_reason)<span class="block font-normal text-graphite">{{ $h->rejection_reason }}</span>@endif</dd></div>
                    @endforeach
                </dl>
            @endif
        </section>
    </div>
</x-layouts.dashboard>
