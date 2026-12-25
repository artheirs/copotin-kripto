@php
    use App\Models\Setting;
    use App\Support\Label;
    $confirmHours = Setting::int('seller_confirm_hours', 24);
    $completeDays = Setting::int('auto_complete_days', 7);
    $codMax = Setting::int('cod_max_amount', 1000000);
    $groups = [
        'Membeli' => [
            ['Bagaimana cara mencari part yang cocok dengan kendaraan saya?',
             'Pilih jenis, merek, model, dan tahun kendaraan pada kolom pencarian di beranda atau di panel filter katalog. Agar lebih praktis, simpan kendaraan Anda di menu Kendaraan saya. Setelah itu, halaman barang akan menunjukkan apakah part tersebut tercatat cocok dengan kendaraan Anda.'],
            ['Bagaimana cara membeli barang?',
             'Masuk ke akun Anda, buka halaman barang, lalu pilih Masukkan ke keranjang. Di halaman keranjang, pilih Checkout, isi atau pilih alamat pengiriman, lalu buat pesanan. Barang dari beberapa toko akan dibuat sebagai pesanan terpisah untuk setiap toko.'],
            ['Apa arti tingkat kondisi pada setiap barang?',
             'Setiap barang memiliki salah satu dari lima tingkat kondisi: bekas sangat baik, bekas baik, bekas cukup, perlu perbaikan, atau rekondisi. Di halaman barang, Anda juga dapat membaca catatan cacat, kelengkapan, status fungsi, dan melihat foto dari beberapa sisi sebelum membeli.'],
            ['Bisakah saya bertanya kepada penjual sebelum membeli?',
             'Bisa. Gunakan tombol Tanya penjual lewat WhatsApp di halaman barang atau halaman toko. Pesan akan langsung menyertakan nama barang yang Anda tanyakan.'],
            ['Apakah pesanan bisa dibatalkan?',
             'Pesanan dapat dibatalkan selama penjual belum mengonfirmasinya. Buka Pesanan saya, pilih pesanan tersebut, lalu tekan Batalkan pesanan dan tuliskan alasannya. Setelah penjual memproses pesanan, pembatalan perlu dibicarakan langsung dengan penjual.'],
        ],
        'Pembayaran dan pengiriman' => [
            ['Metode pembayaran apa yang tersedia?',
             'Pembayaran dilakukan dengan COD (bayar di tempat): Anda membayar tunai kepada kurir saat barang tiba. COD berlaku untuk pesanan dengan nilai sampai '.Label::rupiah($codMax).' dan hanya di toko yang mengaktifkan COD. Keterangan COD tampil di halaman setiap barang.'],
            ['Berapa ongkos kirimnya?',
             'Setiap toko menetapkan ongkos kirim tetap per pesanan. Besarnya tampil di halaman barang dan di halaman checkout sebelum Anda membuat pesanan.'],
            ['Berapa lama penjual memproses pesanan?',
             'Penjual memiliki waktu '.$confirmHours.' jam untuk mengonfirmasi pesanan. Jika tidak dikonfirmasi dalam waktu tersebut, pesanan dibatalkan secara otomatis dan stok barang dikembalikan. Setelah barang dikirim, nama kurir dan nomor resi tampil di halaman pesanan.'],
        ],
        'Setelah barang diterima' => [
            ['Apa yang perlu saya lakukan setelah barang sampai?',
             'Tandai pesanan sebagai diterima, lalu bandingkan barang dengan catatan kondisinya. Anda memiliki waktu 48 jam setelah menandai barang diterima untuk menyatakan apakah barang sesuai dengan deskripsi. Jika pesanan tidak ditandai diterima, pesanan selesai secara otomatis '.$completeDays.' hari setelah dikirim.'],
            ['Bagaimana jika barang tidak sesuai deskripsi?',
             'Pilih Tidak sesuai pada halaman pesanan, jelaskan perbedaannya, dan lampirkan foto. Admin akan meninjau laporan Anda. Jika laporan diterima, penjual wajib mengembalikan uang Anda setelah barang dikirim balik; pengirimannya diatur langsung bersama penjual melalui WhatsApp toko.'],
            ['Bisakah saya memberi ulasan untuk toko?',
             'Bisa. Setelah pesanan selesai, Anda dapat memberi nilai dan ulasan. Ulasan beserta persentase barang yang sesuai deskripsi tampil di halaman toko, sehingga membantu pembeli lain menilai penjual.'],
        ],
        'Berjualan' => [
            ['Bagaimana cara mulai berjualan?',
             'Masuk ke akun Anda, lalu buka menu Mulai berjualan dan isi profil toko: nama toko, kota, alamat, dan nomor WhatsApp. Membuka toko tidak dipungut biaya.'],
            ['Apakah verifikasi penjual memerlukan KTP?',
             'Tidak. Verifikasi dilakukan melalui nomor WhatsApp. Anda mengisi nama pemilik, nomor WhatsApp, dan alamat toko, lalu admin mengirim kode 6 digit ke WhatsApp Anda. Setelah kode dimasukkan dan data toko diperiksa, toko Anda dinyatakan terverifikasi.'],
            ['Apa saja yang perlu disiapkan untuk memasang barang?',
             'Siapkan foto barang dari beberapa sisi, tingkat kondisi, catatan cacat bila ada, kelengkapan, status fungsi, harga, stok, dan daftar kendaraan yang cocok beserta tahunnya. Barang tampil di katalog setelah selesai diperiksa admin.'],
        ],
    ];
@endphp
<x-layouts.app title="Bantuan dan FAQ">
<div class="container-page pt-8">
    <nav class="crumbs" aria-label="Jejak"><a href="{{ route('home') }}">Beranda</a> / Bantuan</nav>
    <div class="mt-4 grid items-start gap-10 lg:grid-cols-[minmax(0,1fr)_300px] lg:gap-14">
        <div>
            <h1 class="title-1">Bantuan dan pertanyaan umum</h1>
            <p class="lede mt-3">Jawaban atas pertanyaan yang paling sering diajukan seputar belanja dan berjualan di {{ config('app.name') }}.</p>

            @foreach ($groups as $group => $items)
                <section class="mt-10" aria-labelledby="faq-{{ $loop->index }}">
                    <h2 id="faq-{{ $loop->index }}" class="title-3 mb-3">{{ $group }}</h2>
                    <div class="faq">
                        @foreach ($items as [$q, $a])
                            <details>
                                <summary>{{ $q }}</summary>
                                <p class="answer">{{ $a }}</p>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>

        <aside class="panel lg:sticky lg:top-24 lg:mt-24" aria-label="Butuh bantuan lain">
            <h2 class="title-3">Belum menemukan jawaban?</h2>
            <p class="mt-2 text-sm text-graphite">Untuk pertanyaan tentang barang tertentu, hubungi penjualnya langsung melalui tombol WhatsApp di halaman barang. Aturan lengkap tersedia di halaman ketentuan.</p>
            <div class="mt-5 grid gap-2">
                <a class="btn" href="{{ route('catalog') }}">Lihat katalog</a>
                <a class="btn btn-ghost" href="{{ route('terms') }}">Ketentuan dan privasi</a>
            </div>
        </aside>
    </div>
</div>
</x-layouts.app>
