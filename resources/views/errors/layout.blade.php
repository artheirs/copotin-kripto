<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ config('app.name') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css'])
</head>
<body>
<header class="site-header"><div class="container-page flex min-h-[68px] items-center"><a href="{{ url('/') }}" class="brand"><span class="brand-name">{{ config('app.name') }}</span></a></div></header>
<main id="isi" class="container-page py-20">
    <p class="num text-sm font-bold text-graphite">Galat @yield('code')</p>
    <h1 class="display mt-3 max-w-[16ch]">@yield('title')</h1>
    <p class="lede mt-5">@yield('message')</p>
    <div class="mt-8 flex flex-wrap gap-2">
        <a class="btn btn-primary" href="{{ url('/') }}">Ke beranda</a>
        <a class="btn" href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/barang') }}">Kembali ke halaman sebelumnya</a>
    </div>
</main>
</body>
</html>
