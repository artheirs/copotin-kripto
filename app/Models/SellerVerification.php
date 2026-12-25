<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedPersonalData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pengajuan verifikasi penjual. Bukti yang dipakai: nomor WhatsApp yang dikonfirmasi dengan kode 6 digit
 * (dikirim admin lewat WhatsApp), ditambah nama pemilik dan alamat toko yang diperiksa admin.
 */
class SellerVerification extends Model
{
    use HasEncryptedPersonalData;

    public function encryptedColumns(): array
    {
        return ['owner_name', 'phone', 'address'];
    }

    public function ownerColumn(): string
    {
        return 'store_id';
    }

    /** Batas salah memasukkan kode sebelum admin harus mengirim kode baru. */
    public const MAX_ATTEMPTS = 5;

    protected $fillable = [
        'owner_name', 'phone', 'address', 'status', 'rejection_reason', 'reviewed_by', 'reviewed_at',
        'verification_code', 'code_sent_at', 'code_attempts', 'phone_confirmed_at',
    ];

    protected $hidden = ['verification_code'];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'code_sent_at' => 'datetime',
        'phone_confirmed_at' => 'datetime',
        'verification_code' => 'encrypted',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function phoneConfirmed(): bool
    {
        return $this->phone_confirmed_at !== null;
    }

    public function codeLocked(): bool
    {
        return $this->code_attempts >= self::MAX_ATTEMPTS;
    }

    /** Membuat kode baru dan mencatat waktu kirim. Kode lama otomatis tidak berlaku. */
    public function issueCode(): string
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->update(['verification_code' => $code, 'code_sent_at' => now(), 'code_attempts' => 0]);

        return $code;
    }

    /** Tautan wa.me ke nomor penjual (08xx diubah ke 628xx). */
    public function whatsappLink(string $message): string
    {
        $number = preg_replace('/\D/', '', $this->phone);
        if (str_starts_with($number, '0')) {
            $number = '62'.substr($number, 1);
        }

        return 'https://wa.me/'.$number.'?text='.rawurlencode($message);
    }
}
