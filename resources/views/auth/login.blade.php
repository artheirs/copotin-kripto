<x-layouts.app title="Masuk">
<div class="container-page grid gap-12 pt-12 md:pt-20 lg:grid-cols-[minmax(0,1fr)_440px] lg:items-start">
    <div>
        <h1 class="display max-w-[12ch]">Selamat datang kembali.</h1>
        <p class="lede mt-6">Satu akun untuk berbelanja sekaligus membuka toko. Fitur penjual aktif setelah Anda membuat profil toko.</p>
    </div>
    <div class="panel !p-7 md:!p-8">
        <h2 class="title-2">Masuk</h2>
        <form method="post" action="{{ route('login') }}" class="mt-6 grid gap-4" novalidate>
            @csrf
            <x-flash />
            <x-field name="email" label="Email" required>
                <input id="email" name="email" type="email" class="input" value="{{ old('email') }}" autocomplete="email" required autofocus
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            </x-field>
            <x-field name="password" label="Kata sandi" required>
                <input id="password" name="password" type="password" class="input" autocomplete="current-password" required>
            </x-field>
            <label class="flex items-center gap-3 text-sm"><input type="checkbox" name="remember" value="1" class="h-5 w-5 accent-ink"> Ingat saya di perangkat ini</label>
            <button class="btn btn-primary btn-lg btn-block mt-2" type="submit" data-loading="Memeriksa...">Masuk</button>
        </form>
        <p class="mt-6 border-t border-line pt-5 text-sm text-graphite">Belum punya akun? <a class="link-quiet text-ink" href="{{ route('register') }}">Daftar sebagai pembeli</a></p>
    </div>
</div>
</x-layouts.app>
