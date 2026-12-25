<?php

namespace App\Models\Concerns;

use App\Casts\EncryptedPersonalData;
use App\Support\PersonalDataCipher;
use LogicException;

/**
 * Model yang memakai trait ini mengisi:
 *   - encryptedColumns(): kolom yang dienkripsi
 *   - ownerColumn(): kolom id pemilik yang ikut menjadi AAD
 */
trait HasEncryptedPersonalData
{
    /** @var array<string, string> Teks asli yang menunggu id baris (hanya saat akun baru dibuat). */
    private array $waitingForId = [];

    /** @return list<string> */
    abstract public function encryptedColumns(): array;

    abstract public function ownerColumn(): string;

    protected static function bootHasEncryptedPersonalData(): void
    {
        static::saving(fn (self $model) => $model->encryptChangedColumns());
        static::created(fn (self $model) => $model->encryptWaitingColumns());
    }

    public function initializeHasEncryptedPersonalData(): void
    {
        $this->mergeCasts(array_fill_keys($this->encryptedColumns(), EncryptedPersonalData::class));
    }

    public function personalDataAad(string $column): string
    {
        $owner = $this->getAttributes()[$this->ownerColumn()] ?? null;

        if ($owner === null) {
            throw new LogicException("Kolom {$this->ownerColumn()} harus ikut diambil untuk membaca {$column}.");
        }

        return $this->getTable().'|'.$column.'|'.$owner;
    }

    public function encryptChangedColumns(): void
    {
        $attributes = $this->getAttributes();
        $cipher = PersonalDataCipher::fromConfig();

        foreach ($this->encryptedColumns() as $column) {
            if (! $this->isDirty($column) || ($attributes[$column] ?? null) === null) {
                continue;
            }

            // Tabel users: id pemilik adalah id barisnya sendiri, baru ada sesudah INSERT.
            // Kolomnya diisi kosong dulu supaya teks asli tidak pernah ditulis ke basis data.
            if (($attributes[$this->ownerColumn()] ?? null) === null) {
                $this->waitingForId[$column] = $attributes[$column];
                $attributes[$column] = '';

                continue;
            }

            $attributes[$column] = $cipher->encrypt($attributes[$column], $this->personalDataAad($column));
        }

        $this->setRawAttributes($attributes);
    }

    public function encryptWaitingColumns(): void
    {
        if ($this->waitingForId === []) {
            return;
        }

        $cipher = PersonalDataCipher::fromConfig();
        $encrypted = [];

        foreach ($this->waitingForId as $column => $plain) {
            $encrypted[$column] = $cipher->encrypt($plain, $this->personalDataAad($column));
        }

        $this->waitingForId = [];
        $this->setRawAttributes(array_merge($this->getAttributes(), $encrypted));
        $this->newModelQuery()->whereKey($this->getKey())->toBase()->update($encrypted);
    }

    /** INSERT dan pengisian ciphertext sesudahnya dijalankan dalam satu transaksi. */
    public function save(array $options = [])
    {
        if ($this->exists) {
            return parent::save($options);
        }

        return $this->getConnection()->transaction(fn () => parent::save($options));
    }
}
