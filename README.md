# Copotin: enkripsi data pribadi dengan AES-256-GCM

Implementasi awal capstone Kriptografi (tim Copotin, Ar Ridho Fadillah, A11.2020.12772, Universitas Dian Nuswantoro).
Copotin adalah website jual beli suku cadang kendaraan bekas berbasis Laravel. Repositori ini memuat website tersebut
dengan enkripsi pada data pribadi: nomor HP, nama penerima, dan alamat.

Semua akun, toko, dan pesanan di sini adalah data uji fiktif.

## Kebutuhan perangkat

| Perangkat | Versi yang diuji |
|---|---|
| PHP (ekstensi openssl, pdo_mysql, pdo_sqlite, mbstring, gd, fileinfo) | 8.4.28 |
| Composer | 2 |
| MariaDB | 10.4 |
| Node.js dan npm | 24 (Vite 8 butuh minimal 20.19) |

## Menjalankan

1. Buat basis data kosong: `CREATE DATABASE copotin_kripto CHARACTER SET utf8mb4;`
2. Pasang dependensi dan siapkan `.env`:
   ```
   composer install
   npm install
   npm run build
   cp .env.example .env
   php artisan key:generate
   php artisan data:kunci
   ```
   Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env` bila perlu.
3. Isi basis data dan jalankan:
   ```
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
4. Buka http://127.0.0.1:8000

Data contoh hanya diisi kalau `APP_ENV=local`. Akun uji buatan seeder (hanya untuk komputer sendiri):
`pembeli@contoh.test` dan `penjual@contoh.test` dengan kata sandi `uji12345`, `admin@contoh.test` dengan `admin12345`.

## Basis data yang sudah berisi data

Cadangkan dulu, lalu:

```
php artisan migrate
php artisan data:enkripsi
```

`data:enkripsi` mengenkripsi nilai yang masih berupa teks asli dan aman dijalankan berulang.

## Pengujian

```
php vendor/bin/phpunit --testdox
```

12 tes, memakai SQLite di memori sehingga tidak menyentuh basis data MariaDB.

## Cara kerja enkripsi

- Algoritma AES-256-GCM dari ekstensi OpenSSL PHP. Nonce 12 byte acak untuk setiap enkripsi, tag 16 byte.
- Format simpan `v1:` + base64(nonce, ciphertext, tag).
- AAD berbentuk `tabel|kolom|id pemilik`.

| Tabel | Kolom terenkripsi | Id pemilik |
|---|---|---|
| users | phone | id |
| addresses | recipient_name, phone, street, district, postal_code | user_id |
| stores | address, whatsapp | user_id |
| seller_verifications | owner_name, phone, address | store_id |
| checkouts | recipient_name, recipient_phone, shipping_address | buyer_id |

Berkas utama:

- `app/Support/PersonalDataCipher.php`: enkripsi dan dekripsi
- `app/Casts/EncryptedPersonalData.php`: dekripsi saat atribut dibaca
- `app/Models/Concerns/HasEncryptedPersonalData.php`: enkripsi saat model disimpan
- `app/Console/Commands/`: `data:kunci` dan `data:enkripsi`
- `database/migrations/2026_12_25_000001_perbesar_kolom_data_pribadi.php`

## Pengelolaan kunci

`DATA_ENCRYPTION_KEY` dibuat oleh `php artisan data:kunci` (32 byte dari `random_bytes`) dan hanya disimpan di `.env`,
yang tidak ikut ke repositori. Kunci ini terpisah dari `APP_KEY`. Cadangkan terpisah dari cadangan basis data.
Kalau kunci hilang, data tidak bisa dibuka lagi. Jangan menaruh kunci asli di repositori atau laporan.

Biarkan `SESSION_ENCRYPT=true` (sudah ada di `.env.example`). Tanpa itu, isian formulir yang gagal validasi
tersimpan sementara di tabel `sessions` sebagai teks asli.

## Batasan saat ini

- AAD mengikat nilai ke pemilik, bukan ke baris. Pertukaran nilai antara dua baris milik akun yang sama tidak terdeteksi.
- Notifikasi yang dibuat sebelum perubahan ini masih memuat nomor lengkap.
- Kata sandi masih di-hash dengan bcrypt (Argon2id menyusul). Rotasi kunci belum dibuat.

## Pustaka pihak ketiga

Laravel 13 (MIT), PHPUnit, Tailwind CSS 4, Alpine.js, dan Vite. Daftar lengkap ada di `composer.json` dan `package.json`.
Fungsi kriptografi memakai OpenSSL bawaan PHP, tanpa pustaka tambahan.
