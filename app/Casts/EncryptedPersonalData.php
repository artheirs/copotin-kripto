<?php

namespace App\Casts;

use App\Support\PersonalDataCipher;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

/**
 * Sisi baca dari enkripsi data pribadi. Enkripsinya sendiri dilakukan di event "saving"
 * (lihat HasEncryptedPersonalData), karena saat set() dipanggil id pemilik belum tentu ada.
 *
 * @implements CastsAttributes<string, string>
 */
class EncryptedPersonalData implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        // Nilai yang baru diisi dan belum disimpan masih berupa teks asli.
        if ($model->isDirty($key)) {
            return $value;
        }

        // Nilai dari basis data wajib lolos verifikasi. Teks polos yang disisipkan juga ditolak.
        return PersonalDataCipher::fromConfig()->decrypt($value, $model->personalDataAad($key));
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): array
    {
        return [$key => $value === null ? null : (string) $value];
    }
}
