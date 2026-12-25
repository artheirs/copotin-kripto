<x-layouts.app title="Ketentuan dan privasi">
<div class="container-page pt-8 pb-16">
    <nav class="crumbs" aria-label="Jejak"><a href="{{ route('home') }}">Beranda</a> / Ketentuan dan privasi</nav>
    <h1 class="title-1 mt-4">Ketentuan dan privasi</h1>
    <p class="lede mt-4 max-w-2xl">Aturan main {{ config('app.name') }} untuk pembeli dan penjual, dan data apa saja yang kami simpan.</p>

    <div class="mt-12 grid max-w-3xl gap-12 leading-7">
        <section aria-labelledby="t-peran">
            <h2 id="t-peran" class="title-3">Yang dilakukan {{ config('app.name') }}</h2>
            <p class="mt-3">{{ config('app.name') }} mempertemukan penjual dan pembeli suku cadang motor dan mobil bekas. Admin memeriksa nomor WhatsApp dan data toko penjual, serta isi setiap listing (foto, lembar kondisi, data kendaraan) sebelum barang tayang. Admin tidak memeriksa barang fisiknya. Barang dikirim langsung oleh penjual, jadi baca lembar kondisi dan tanyakan yang belum jelas sebelum membeli.</p>
        </section>

        <section aria-labelledby="t-penjual">
            <h2 id="t-penjual" class="title-3">Kewajiban penjual</h2>
            <ul class="mt-3 list-disc pl-5">
                <li>Mengisi lembar kondisi apa adanya, termasuk cacat sekecil apa pun, dan memotret barang yang benar-benar dijual.</li>
                <li>Mengonfirmasi pesanan dalam batas waktu. Pesanan yang lewat batas dibatalkan otomatis.</li>
                <li>Mengembalikan uang pembeli kalau admin menerima laporan barang tidak sesuai deskripsi.</li>
            </ul>
            <p class="mt-3">Admin bisa menurunkan listing yang tidak sesuai aturan dan menangguhkan toko yang berulang kali dilaporkan.</p>
        </section>

        <section aria-labelledby="t-pembeli">
            <h2 id="t-pembeli" class="title-3">Pembayaran dan laporan</h2>
            <p class="mt-3">Pembayaran dilakukan dengan COD: uang tunai dibayar ke kurir saat barang tiba, dengan batas nilai per toko. Setelah barang diterima, pembeli punya 48 jam untuk menjawab apakah barang sesuai deskripsi. Kalau tidak sesuai, pembeli mengirim laporan beserta foto, lalu admin memutuskan. Pengiriman balik barang dan pengembalian uang diatur langsung antara pembeli dan penjual.</p>
        </section>

        <section id="data" aria-labelledby="t-data">
            <h2 id="t-data" class="title-3">Data yang kami simpan</h2>
            <ul class="mt-3 list-disc pl-5">
                <li>Akun: nama, email, nomor HP, dan kata sandi yang disimpan dalam bentuk hash.</li>
                <li>Alamat pengiriman yang Anda simpan atau isi saat checkout.</li>
                <li>Penjual: nama pemilik, nomor WhatsApp, dan alamat toko. Kami tidak meminta KTP. Kode verifikasi disimpan terenkripsi dan dihapus setelah nomor terkonfirmasi.</li>
            </ul>
            <p class="mt-3">Penjual melihat nama penerima, nomor HP, dan alamat pada pesanan yang masuk ke tokonya, karena data itu dibutuhkan untuk mengirim barang. Nomor WhatsApp toko tampil di halaman toko supaya pembeli bisa bertanya. Data tidak kami jual atau berikan ke pihak lain.</p>
            <p class="mt-3">Untuk mengubah atau menghapus data akun, @if (config('app.contact_email'))kirim email ke <a class="link-quiet" href="mailto:{{ config('app.contact_email') }}">{{ config('app.contact_email') }}</a>.@else hubungi admin {{ config('app.name') }}.@endif Nama, nomor HP, dan alamat juga bisa diubah sendiri di halaman profil.</p>
        </section>
    </div>
</div>
</x-layouts.app>
