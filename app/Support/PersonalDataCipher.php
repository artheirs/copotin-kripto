<?php

namespace App\Support;

use App\Exceptions\PersonalDataTampered;
use RuntimeException;

/**
 * AES-256-GCM untuk data pribadi (NIST SP 800-38D).
 *
 * Format simpan: "v1:" + base64(nonce 12 byte || ciphertext || tag 16 byte).
 * AAD berbentuk "tabel|kolom|id pemilik", sehingga nilai yang disalin ke baris milik
 * orang lain gagal diverifikasi walaupun kuncinya sama.
 * Kunci DATA_ENCRYPTION_KEY dibaca dari .env dan terpisah dari APP_KEY.
 */
class PersonalDataCipher
{
    public const PREFIX = 'v1:';

    private const CIPHER = 'aes-256-gcm';

    private const NONCE_LENGTH = 12;

    private const TAG_LENGTH = 16;

    public function __construct(private readonly string $key)
    {
        if (strlen($key) !== 32) {
            throw new RuntimeException('DATA_ENCRYPTION_KEY harus 32 byte. Buat dengan: php artisan data:kunci');
        }
    }

    public static function fromConfig(): self
    {
        $encoded = (string) config('app.data_encryption_key');
        $key = str_starts_with($encoded, 'base64:') ? base64_decode(substr($encoded, 7), true) : false;

        return new self($key ?: '');
    }

    public function encrypt(string $plain, string $aad): string
    {
        // Nonce baru setiap kali enkripsi. Nonce yang terulang pada kunci yang sama merusak GCM.
        $nonce = random_bytes(self::NONCE_LENGTH);
        $ciphertext = openssl_encrypt($plain, self::CIPHER, $this->key, OPENSSL_RAW_DATA, $nonce, $tag, $aad, self::TAG_LENGTH);

        if ($ciphertext === false) {
            throw new RuntimeException('Enkripsi gagal.');
        }

        return self::PREFIX.base64_encode($nonce.$ciphertext.$tag);
    }

    /** Gagal (tanpa mengembalikan data apa pun) kalau format, tag, AAD, atau kunci tidak cocok. */
    public function decrypt(string $stored, string $aad): string
    {
        $raw = str_starts_with($stored, self::PREFIX) ? base64_decode(substr($stored, strlen(self::PREFIX)), true) : false;

        if ($raw === false || strlen($raw) < self::NONCE_LENGTH + self::TAG_LENGTH) {
            throw new PersonalDataTampered($aad);
        }

        $plain = openssl_decrypt(
            substr($raw, self::NONCE_LENGTH, -self::TAG_LENGTH),
            self::CIPHER,
            $this->key,
            OPENSSL_RAW_DATA,
            substr($raw, 0, self::NONCE_LENGTH),
            substr($raw, -self::TAG_LENGTH),
            $aad,
        );

        if ($plain === false) {
            throw new PersonalDataTampered($aad);
        }

        return $plain;
    }
}
