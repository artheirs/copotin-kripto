<?php

namespace App\Console\Commands;

use App\Models\Address;
use App\Models\Checkout;
use App\Models\SellerVerification;
use App\Models\Store;
use App\Models\User;
use App\Support\PersonalDataCipher;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class EnkripsiDataLama extends Command
{
    protected $signature = 'data:enkripsi';

    protected $description = 'Mengenkripsi data pribadi lama yang masih berupa teks asli (aman dijalankan berulang)';

    public function handle(): int
    {
        $cipher = PersonalDataCipher::fromConfig();

        foreach ([User::class, Address::class, Store::class, SellerVerification::class, Checkout::class] as $class) {
            $model = new $class;
            $table = $model->getTable();
            $count = 0;

            DB::transaction(function () use ($cipher, $model, $table, &$count) {
                DB::table($table)->orderBy('id')->lazyById()->each(function (object $row) use ($cipher, $model, $table, &$count) {
                    $changes = [];
                    foreach ($model->encryptedColumns() as $column) {
                        $value = $row->{$column};
                        if ($value === null || str_starts_with($value, PersonalDataCipher::PREFIX)) {
                            continue;
                        }
                        $changes[$column] = $cipher->encrypt($value, $table.'|'.$column.'|'.$row->{$model->ownerColumn()});
                    }

                    if ($changes !== []) {
                        DB::table($table)->where('id', $row->id)->update($changes);
                        $count += count($changes);
                    }
                });
            });

            $this->line(sprintf('%-22s %d nilai dienkripsi', $table, $count));
        }

        return self::SUCCESS;
    }
}
