<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class BuatKunciData extends Command
{
    protected $signature = 'data:kunci';

    protected $description = 'Membuat DATA_ENCRYPTION_KEY (256 bit) di berkas .env tanpa menampilkannya';

    public function handle(): int
    {
        $path = $this->laravel->environmentFilePath();
        $env = file_get_contents($path);

        if (preg_match('/^DATA_ENCRYPTION_KEY=\S+/m', $env)) {
            $this->error('DATA_ENCRYPTION_KEY sudah terisi. Mengganti kunci membuat data lama tidak bisa dibuka.');

            return self::FAILURE;
        }

        $line = 'DATA_ENCRYPTION_KEY=base64:'.base64_encode(random_bytes(32));
        $env = preg_match('/^DATA_ENCRYPTION_KEY=.*$/m', $env)
            ? preg_replace('/^DATA_ENCRYPTION_KEY=.*$/m', $line, $env)
            : rtrim($env).PHP_EOL.PHP_EOL.$line.PHP_EOL;

        file_put_contents($path, $env);
        $this->info('Kunci 256 bit disimpan di .env. Cadangkan terpisah dari cadangan basis data.');

        return self::SUCCESS;
    }
}
