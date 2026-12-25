<?php

namespace App\Support;

/** Penyamaran untuk teks yang disimpan di luar kolom terenkripsi, misalnya isi notifikasi. */
class Mask
{
    /** 081234567890 menjadi 0812******90. */
    public static function phone(string $number): string
    {
        $length = strlen($number);

        return $length <= 6 ? str_repeat('*', $length) : substr($number, 0, 4).str_repeat('*', $length - 6).substr($number, -2);
    }
}
