<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Menambah CHECK constraint.
 * Schema Builder Laravel belum punya method untuk CHECK, jadi ditulis sebagai SQL.
 * Hanya dijalankan di MySQL/MariaDB (database yang dipakai aplikasi).
 */
class Check
{
    public static function add(string $table, string $name, string $expression): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        DB::statement("ALTER TABLE `{$table}` ADD CONSTRAINT `{$name}` CHECK ({$expression})");
    }
}
