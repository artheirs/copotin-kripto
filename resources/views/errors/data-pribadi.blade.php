<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data tidak dapat ditampilkan</title>
    @vite(['resources/css/app.css'])
</head>
<body>
    <main style="max-width: 34rem; margin: 6rem auto; padding: 0 1rem">
        <section class="sheet" style="padding: 1.5rem">
            <h1 class="text-xl font-bold">Data tidak dapat ditampilkan</h1>
            <p class="mt-3">Data pribadi pada halaman ini tidak lolos pemeriksaan keutuhan, sehingga tidak ditampilkan. Silakan hubungi admin.</p>
            <p class="mt-4"><a class="btn" href="{{ url('/') }}">Kembali ke beranda</a></p>
        </section>
    </main>
</body>
</html>
