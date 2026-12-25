@props(['title' => null, 'flush' => false])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' | ' : '' }}{{ config('app.name') }}</title>
    <meta name="description" content="Jual beli suku cadang motor dan mobil bekas dari penjual terverifikasi, lengkap dengan catatan kondisi setiap barang.">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh flex flex-col">
<a class="skip" href="#isi">Lewati ke isi</a>

<header class="site-header sticky top-0 z-30" x-data="{ open: false }" @keydown.escape="open = false">
    <div class="container-page flex min-h-[68px] items-center gap-4 lg:gap-6">
        <a href="{{ route('home') }}" class="brand shrink-0" aria-label="{{ config('app.name') }}, ke beranda">
            
            <span class="brand-name">{{ config('app.name') }}</span>
        </a>

        <nav id="nav-utama" aria-label="Navigasi utama"
             class="hidden lg:flex items-center gap-1"
             :class="open ? '!flex absolute inset-x-0 top-full flex-col !items-stretch border-b border-line bg-surface px-4 py-3 lg:static lg:flex-row lg:!items-center lg:border-0 lg:p-0' : ''">
            <a class="nav-link" href="{{ route('catalog') }}" @if (request()->routeIs('catalog', 'product.show')) aria-current="page" @endif>Katalog</a>
            @auth
                @if (auth()->user()->hasRole('penjual'))
                    <a class="nav-link" href="{{ route('seller.dashboard') }}" @if (request()->routeIs('seller.*')) aria-current="page" @endif>Toko saya</a>
                @else
                    <a class="nav-link" href="{{ route('seller.start') }}" @if (request()->routeIs('seller.start')) aria-current="page" @endif>Mulai berjualan</a>
                @endif
                @if (auth()->user()->hasRole('admin'))
                    <a class="nav-link" href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.*')) aria-current="page" @endif>Panel admin</a>
                @endif
            @else
                <a class="nav-link" href="{{ route('seller.start') }}" @if (request()->routeIs('seller.start')) aria-current="page" @endif>Mulai berjualan</a>
            @endauth
            <a class="nav-link" href="{{ route('home') }}#kenapa">Tentang {{ config('app.name') }}</a>
            <a class="nav-link" href="{{ route('faq') }}" @if (request()->routeIs('faq')) aria-current="page" @endif>Bantuan</a>
        </nav>

        <form action="{{ route('catalog') }}" method="get" role="search" class="ml-auto hidden md:block w-full max-w-md" data-no-loading>
            <label for="cari-header" class="sr-only">Cari suku cadang</label>
            <div class="relative">
                <x-icon name="search" size="18" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-graphite" />
                <input id="cari-header" name="q" value="{{ request('q') }}" class="input !min-h-[42px] !rounded-full !bg-paper !pl-10 !text-sm" placeholder="Cari suku cadang, contoh: kampas rem" autocomplete="off">
            </div>
        </form>

        <div class="ml-auto md:ml-0 flex items-center gap-1">
            @auth
                <a class="icon-btn" href="{{ route('notifications.index') }}" aria-label="Notifikasi, {{ $unreadCount }} belum dibaca" @if (request()->routeIs('notifications.*')) aria-current="page" @endif>
                    <x-icon name="bell" />
                    @if ($unreadCount > 0)<span class="count num" aria-hidden="true">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>@endif
                </a>
                <a class="icon-btn" href="{{ route('cart.index') }}" aria-label="Keranjang, {{ $cartCount }} barang">
                    <x-icon name="cart" />
                    @if ($cartCount > 0)<span class="count num" aria-hidden="true">{{ $cartCount }}</span>@endif
                </a>
                <details class="menu">
                    <summary class="icon-btn" aria-label="Menu akun {{ auth()->user()->name }}">
                        <span class="grid h-8 w-8 place-items-center rounded-full bg-ink text-[11px] font-bold text-white" aria-hidden="true">{{ auth()->user()->initials() }}</span>
                    </summary>
                    <div class="menu-pop">
                        <div class="px-3 pb-2 pt-1.5 text-sm"><strong class="block">{{ auth()->user()->name }}</strong><span class="text-graphite">{{ auth()->user()->email }}</span></div>
                        <hr class="rule !my-1">
                        <a href="{{ route('orders.index') }}">Pesanan saya</a>
                        <a href="{{ route('wishlist.index') }}">Wishlist</a>
                        <a href="{{ route('vehicles.index') }}">Kendaraan saya</a>
                        <a href="{{ route('account.profile') }}">Profil dan alamat</a>
                        @if (auth()->user()->hasRole('penjual'))<a href="{{ route('seller.dashboard') }}">Toko saya</a>@endif
                        @if (auth()->user()->hasRole('admin'))<a href="{{ route('admin.dashboard') }}">Panel admin</a>@endif
                        <hr class="rule !my-1">
                        <form method="post" action="{{ route('logout') }}" data-no-loading>@csrf<button type="submit">Keluar</button></form>
                    </div>
                </details>
            @else
                <a class="btn btn-ghost hidden sm:inline-flex" href="{{ route('login') }}">Masuk</a>
                <a class="btn btn-dark" href="{{ route('register') }}">Daftar</a>
            @endauth
            <button type="button" class="icon-btn lg:!hidden" @click="open = !open" :aria-expanded="open.toString()" aria-controls="nav-utama" aria-label="Buka menu navigasi">
                <x-icon name="menu" x-show="!open" /><x-icon name="close" x-show="open" x-cloak />
            </button>
        </div>
    </div>
    {{-- Kolom cari tetap ada di HP, seperti aplikasi belanja pada umumnya. --}}
    <form action="{{ route('catalog') }}" method="get" role="search" class="container-page pb-3 md:hidden" data-no-loading>
        <label for="cari-hp" class="sr-only">Cari suku cadang</label>
        <div class="relative">
            <x-icon name="search" size="18" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-graphite" />
            <input id="cari-hp" name="q" value="{{ request('q') }}" class="input !min-h-[42px] !rounded-full !bg-paper !pl-10 !text-sm" placeholder="Cari suku cadang" autocomplete="off">
        </div>
    </form>
</header>

<main id="isi" class="flex-1" tabindex="-1">
    {{ $slot }}
</main>

<footer @class(["border-t border-line bg-surface", "mt-24" => ! $flush])>
    <div class="container-page grid gap-10 py-12 text-sm md:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)_minmax(0,1fr)]">
        <div class="max-w-sm">
            <a href="{{ route('home') }}" class="brand"><span class="brand-name">{{ config('app.name') }}</span></a>
            <p class="mt-3 text-graphite">Tempat jual beli suku cadang motor dan mobil bekas dari penjual terverifikasi.</p>
        </div>
        <nav aria-label="Belanja">
            <p class="font-bold">Belanja</p>
            <ul class="mt-3 grid gap-2 text-graphite">
                <li><a class="hover:text-ink" href="{{ route('catalog') }}">Katalog</a></li>
                <li><a class="hover:text-ink" href="{{ route('home') }}#kategori">Kategori</a></li>
                <li><a class="hover:text-ink" href="{{ route('home') }}#kenapa">Tentang {{ config('app.name') }}</a></li>
            </ul>
        </nav>
        <nav aria-label="Berjualan dan bantuan">
            <p class="font-bold">Berjualan dan bantuan</p>
            <ul class="mt-3 grid gap-2 text-graphite">
                <li><a class="hover:text-ink" href="{{ route('seller.start') }}">Mulai berjualan</a></li>
                <li><a class="hover:text-ink" href="{{ route('faq') }}">Bantuan dan FAQ</a></li>
                <li><a class="hover:text-ink" href="{{ route('terms') }}">Ketentuan dan privasi</a></li>
            </ul>
        </nav>
    </div>
    <div class="border-t border-line">
        <div class="container-page py-5 text-xs text-graphite">&copy; {{ now()->year }} {{ config('app.name') }}</div>
    </div>
</footer>
</body>
</html>
