<x-layouts.app title="Daftar">
<div class="container-page grid gap-12 pt-12 md:pt-20 lg:grid-cols-[minmax(0,1fr)_480px] lg:items-start">
    <div>
        <h1 class="display max-w-[13ch]">Buat akun baru.</h1>
        <p class="lede mt-6">Simpan kendaraan Anda dan temukan part yang cocok lebih cepat. Ingin berjualan? Buka toko dari menu "Mulai berjualan" setelah akun dibuat.</p>
    </div>
    <div class="panel !p-7 md:!p-8">
        <h2 class="title-2">Daftar</h2>
        <form method="post" action="{{ route('register') }}" class="mt-6 grid gap-4" novalidate>
            @csrf
            <x-flash />
            <x-field name="name" label="Nama lengkap" required>
                <input id="name" name="name" class="input" value="{{ old('name') }}" autocomplete="name" required>
            </x-field>
            <x-field name="email" label="Email" required>
                <input id="email" name="email" type="email" class="input" value="{{ old('email') }}" autocomplete="email" required>
            </x-field>
            <x-field name="phone" label="Nomor HP" help="Dipakai penjual untuk menghubungi soal pengiriman." required>
                <input id="phone" name="phone" type="tel" inputmode="tel" class="input" value="{{ old('phone') }}" autocomplete="tel" placeholder="08xxxxxxxxxx" required aria-describedby="phone-help">
            </x-field>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-field name="password" label="Kata sandi" help="Minimal 8 karakter." required>
                    <input id="password" name="password" type="password" class="input" autocomplete="new-password" required aria-describedby="password-help">
                </x-field>
                <x-field name="password_confirmation" label="Ulangi kata sandi" required>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="input" autocomplete="new-password" required>
                </x-field>
            </div>
            <button class="btn btn-primary btn-lg btn-block mt-2" type="submit" data-loading="Membuat akun...">Buat akun</button>
        </form>
        <p class="mt-6 border-t border-line pt-5 text-sm text-graphite">Sudah punya akun? <a class="link-quiet text-ink" href="{{ route('login') }}">Masuk</a></p>
    </div>
</div>
</x-layouts.app>
