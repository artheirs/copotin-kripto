<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Verifikasi penjual: nomor WhatsApp penjual dikonfirmasi dengan kode 6 digit yang dikirim admin lewat WhatsApp.
 * Kode disimpan terenkripsi (cast "encrypted" di model) karena admin perlu menyisipkannya ke pesan WhatsApp.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seller_verifications', function (Blueprint $table) {
            $table->renameColumn('ktp_name', 'owner_name');
            $table->dropColumn('ktp_photo_path');
        });
        Schema::table('seller_verifications', function (Blueprint $table) {
            $table->text('verification_code')->nullable()->after('address');
            $table->timestamp('code_sent_at')->nullable()->after('verification_code');
            $table->unsignedTinyInteger('code_attempts')->default(0)->after('code_sent_at');
            $table->timestamp('phone_confirmed_at')->nullable()->after('code_attempts');
        });
    }

    public function down(): void
    {
        Schema::table('seller_verifications', function (Blueprint $table) {
            $table->dropColumn(['verification_code', 'code_sent_at', 'code_attempts', 'phone_confirmed_at']);
        });
        Schema::table('seller_verifications', function (Blueprint $table) {
            $table->renameColumn('owner_name', 'ktp_name');
            $table->string('ktp_photo_path')->default('')->after('owner_name');
        });
    }
};
