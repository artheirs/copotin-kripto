<?php

namespace App\Support;

/**
 * Teks tampilan untuk nilai enum di database.
 */
class Label
{
    public const CONDITION = [
        'bekas_sangat_baik' => 'Bekas sangat baik',
        'bekas_baik' => 'Bekas baik',
        'bekas_cukup' => 'Bekas cukup',
        'perlu_perbaikan' => 'Perlu perbaikan',
        'rekondisi' => 'Rekondisi',
    ];

    /** Jumlah ruas terisi pada meteran kondisi 5 ruas. */
    public const CONDITION_LEVEL = [
        'bekas_sangat_baik' => 5,
        'rekondisi' => 4,
        'bekas_baik' => 4,
        'bekas_cukup' => 3,
        'perlu_perbaikan' => 1,
    ];

    public const FUNCTIONAL = [
        'berfungsi_normal' => 'Berfungsi normal',
        'berfungsi_sebagian' => 'Berfungsi sebagian',
        'tidak_berfungsi' => 'Tidak berfungsi',
        'belum_diuji' => 'Belum diuji penjual',
    ];

    public const PRODUCT_STATUS = [
        'draf' => ['Draf', 'b-info'],
        'menunggu_moderasi' => ['Menunggu moderasi', 'b-wait'],
        'tayang' => ['Tayang', 'b-ok'],
        'ditolak' => ['Ditolak', 'b-bad'],
        'nonaktif' => ['Nonaktif', 'b-info'],
        'habis' => ['Habis', 'b-info'],
        'diturunkan' => ['Diturunkan admin', 'b-bad'],
    ];

    public const STORE_STATUS = [
        'belum_mengajukan' => ['Belum mengajukan verifikasi', 'b-info'],
        'menunggu' => ['Verifikasi sedang diperiksa', 'b-wait'],
        'disetujui' => ['Penjual terverifikasi', 'b-ok'],
        'ditolak' => ['Verifikasi ditolak', 'b-bad'],
        'ditangguhkan' => ['Toko ditangguhkan', 'b-bad'],
    ];

    public const ORDER_STATUS = [
        'menunggu_pembayaran' => ['Menunggu pembayaran', 'b-wait'],
        'menunggu_konfirmasi' => ['Menunggu konfirmasi penjual', 'b-wait'],
        'diproses' => ['Diproses penjual', 'b-info'],
        'dikirim' => ['Dikirim', 'b-info'],
        'diterima' => ['Diterima pembeli', 'b-ok'],
        'selesai' => ['Selesai', 'b-ok'],
        'bermasalah' => ['Dilaporkan tidak sesuai', 'b-bad'],
        'dibatalkan' => ['Dibatalkan', 'b-bad'],
    ];

    public const PAYMENT_STATUS = [
        'menunggu_pembayaran' => ['Belum dibayar', 'b-wait'],
        'lunas' => ['Lunas', 'b-ok'],
        'kedaluwarsa' => ['Kedaluwarsa', 'b-bad'],
        'gagal' => ['Gagal', 'b-bad'],
        'dikembalikan' => ['Dana dikembalikan ke pembeli', 'b-info'],
        'cod_menunggu' => ['COD, bayar saat barang tiba', 'b-wait'],
        'cod_diterima' => ['COD, uang diterima penjual', 'b-ok'],
        'cod_gagal' => ['COD gagal', 'b-bad'],
    ];

    public const ANGLE = [
        'depan' => 'Tampak depan',
        'belakang_samping' => 'Tampak belakang atau samping',
        'detail' => 'Close-up nomor part atau cacat',
        'lainnya' => 'Foto tambahan',
    ];

    public const REJECT_REASON = [
        'foto_tidak_asli' => 'Foto tidak asli atau buram',
        'deskripsi_tidak_cocok' => 'Deskripsi tidak cocok dengan foto',
        'data_kendaraan_salah' => 'Data kendaraan tidak masuk akal',
        'barang_terlarang' => 'Barang terlarang',
        'lainnya' => 'Alasan lain (lihat catatan)',
    ];

    public static function rupiah(int|float|null $value): string
    {
        return 'Rp'.number_format((int) $value, 0, ',', '.');
    }

    public static function text(array $map, ?string $key): string
    {
        $value = $map[$key] ?? $key;

        return is_array($value) ? $value[0] : (string) $value;
    }

    public static function tone(array $map, ?string $key): string
    {
        $value = $map[$key] ?? null;

        return is_array($value) ? $value[1] : 'b-info';
    }
}
