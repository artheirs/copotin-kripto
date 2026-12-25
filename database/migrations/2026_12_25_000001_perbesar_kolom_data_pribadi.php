<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Ciphertext lebih panjang daripada teks asli (nomor HP 12 karakter menjadi 59),
 * jadi kolom data pribadi diubah ke TEXT. checkouts.shipping_address sudah TEXT.
 * Sesudah migrasi ini jalankan: php artisan data:enkripsi
 */
return new class extends Migration
{
    private const COLUMNS = [
        'users' => ['phone' => 20],
        'addresses' => ['recipient_name' => 100, 'phone' => 20, 'street' => 255, 'district' => 100, 'postal_code' => 5],
        'stores' => ['address' => 255, 'whatsapp' => 20],
        'seller_verifications' => ['owner_name' => 100, 'phone' => 20, 'address' => 255],
        'checkouts' => ['recipient_name' => 100, 'recipient_phone' => 20],
    ];

    public function up(): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            Schema::table($table, function (Blueprint $blueprint) use ($columns) {
                foreach (array_keys($columns) as $column) {
                    $blueprint->text($column)->change();
                }
            });
        }
    }

    /** Hanya bisa dibatalkan selama data belum terenkripsi (ciphertext tidak muat di kolom lama). */
    public function down(): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            Schema::table($table, function (Blueprint $blueprint) use ($columns) {
                foreach ($columns as $column => $length) {
                    $blueprint->string($column, $length)->change();
                }
            });
        }
    }
};
