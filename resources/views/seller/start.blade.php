<x-layouts.app title="Buka toko">
<div class="container-page grid gap-12 pt-12 md:pt-20 lg:grid-cols-[minmax(0,1fr)_520px] lg:items-start">
    <div>
        <h1 class="display max-w-[14ch]">Jual suku cadang bekas Anda.</h1>
        <p class="lede mt-6">Buka toko tanpa biaya dan jangkau pembeli yang mencari part untuk kendaraannya. Tiga langkah berikut menyiapkan toko Anda.</p>
        <ol class="mt-8 grid gap-0 border-t border-ink">
            @foreach ([
                ['Buat profil toko', 'Nama toko, kota, alamat, dan nomor WhatsApp untuk pembeli bertanya.'],
                ['Verifikasi nomor WhatsApp', 'Tanpa KTP. Admin mengirim kode 6 digit ke WhatsApp Anda, lalu memeriksa nama pemilik dan alamat toko.'],
                ['Pasang listing', 'Isi lembar kondisi dan unggah foto tiga sisi. Admin memeriksa sebelum listing tayang.'],
            ] as $i => [$h, $b])
                <li class="grid grid-cols-[48px_minmax(0,1fr)] gap-4 border-b border-line py-5">
                    <span class="num text-2xl font-extrabold text-graphite">{{ $i + 1 }}</span>
                    <div><p class="font-bold">{{ $h }}</p><p class="mt-1 text-sm text-graphite">{{ $b }}</p></div>
                </li>
            @endforeach
        </ol>
    </div>

    @auth
        <form method="post" action="{{ route('seller.start.store') }}" class="panel grid gap-4 !p-7" novalidate>
            @csrf
            <h2 class="title-2">Profil toko</h2>
            <x-flash />
            <x-field name="name" label="Nama toko" required>
                <input id="name" name="name" class="input" value="{{ old('name') }}" required placeholder="contoh: Garasi Pak Darto">
            </x-field>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-field name="city" label="Kota" required><input id="city" name="city" class="input" value="{{ old('city') }}" autocomplete="address-level2" required></x-field>
                <x-field name="whatsapp" label="Nomor WhatsApp" required><input id="whatsapp" name="whatsapp" type="tel" class="input" value="{{ old('whatsapp', auth()->user()->phone) }}" required></x-field>
            </div>
            <x-field name="address" label="Alamat toko atau tempat ambil barang" required>
                <input id="address" name="address" class="input" value="{{ old('address') }}" autocomplete="street-address" required>
            </x-field>
            <x-field name="description" label="Tentang toko (opsional)">
                <textarea id="description" name="description" class="textarea" placeholder="Barang dari mana, spesialis motor atau mobil, jam balas chat">{{ old('description') }}</textarea>
            </x-field>
            <button class="btn btn-primary btn-lg btn-block" type="submit">Buat toko</button>
        </form>
    @else
        <div class="panel !p-7">
            <h2 class="title-2">Masuk dulu</h2>
            <p class="mt-2 text-graphite">Toko dibuat dari akun pembeli. Masuk atau daftar, lalu kembali ke halaman ini.</p>
            <div class="mt-6 flex flex-wrap gap-2"><a class="btn btn-primary" href="{{ route('login') }}">Masuk</a><a class="btn" href="{{ route('register') }}">Daftar</a></div>
        </div>
    @endauth
</div>
</x-layouts.app>
