<?php

namespace App\Exceptions;

use Illuminate\Http\Response;
use RuntimeException;

/** Nilai terenkripsi tidak lolos pemeriksaan tag GCM. Pesannya hanya berisi tabel, kolom, dan id pemilik. */
class PersonalDataTampered extends RuntimeException
{
    public function __construct(public readonly string $context)
    {
        parent::__construct("Data pribadi gagal diverifikasi ({$context}).");
    }

    public function render(): Response
    {
        return response()->view('errors.data-pribadi', status: 500);
    }
}
