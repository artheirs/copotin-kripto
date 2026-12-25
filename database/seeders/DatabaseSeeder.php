<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Models\VehicleBrand;
use App\Models\VehicleModel;
use App\Models\VehicleType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Data master dan akun admin. Data contoh (toko, barang, pesanan) ada di DemoSeeder
 * dan hanya dijalankan di lingkungan lokal.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['pembeli', 'Pembeli'], ['penjual', 'Penjual'], ['admin', 'Admin']] as [$name, $label]) {
            Role::firstOrCreate(['name' => $name], ['label' => $label]);
        }

        foreach ([
            'cod_max_amount' => '1000000',
            'payment_expiry_minutes' => '60',
            'seller_confirm_hours' => '24',
            'auto_complete_days' => '7',
            'conformity_min_count' => '5',
        ] as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $motor = VehicleType::firstOrCreate(['name' => 'Motor']);
        $mobil = VehicleType::firstOrCreate(['name' => 'Mobil']);

        // Model dan masa produksi untuk data awal. Tahunnya perlu dicek ulang sebelum dipakai di data nyata.
        $models = [
            [$motor, 'Honda', [['Vario 125', 2012, null], ['Vario 150', 2015, 2022], ['Beat', 2008, null], ['Scoopy', 2010, null], ['Supra X 125', 2005, null], ['PCX 160', 2021, null], ['CB150R', 2012, null]]],
            [$motor, 'Yamaha', [['NMAX', 2015, null], ['Mio', 2003, null], ['Aerox 155', 2016, null], ['Jupiter Z', 2003, 2019], ['Vixion', 2007, 2017]]],
            [$motor, 'Suzuki', [['Satria F150', 2004, null], ['Smash', 2002, 2014]]],
            [$motor, 'Kawasaki', [['Ninja 250', 2008, null], ['KLX 150', 2009, null]]],
            [$mobil, 'Toyota', [['Avanza', 2003, null], ['Kijang Innova', 2004, null], ['Rush', 2006, null], ['Calya', 2016, null]]],
            [$mobil, 'Daihatsu', [['Xenia', 2004, null], ['Terios', 2006, null], ['Gran Max', 2007, null]]],
            [$mobil, 'Honda', [['Jazz', 2003, 2021], ['Brio', 2012, null]]],
            [$mobil, 'Suzuki', [['Ertiga', 2012, null], ['Carry', 1991, null]]],
            [$mobil, 'Mitsubishi', [['L300', 1981, null], ['Xpander', 2017, null]]],
        ];
        foreach ($models as [$type, $brandName, $list]) {
            $brand = VehicleBrand::firstOrCreate(['name' => $brandName]);
            foreach ($list as [$name, $start, $end]) {
                VehicleModel::firstOrCreate(
                    ['vehicle_brand_id' => $brand->id, 'vehicle_type_id' => $type->id, 'name' => $name],
                    ['year_start' => $start, 'year_end' => $end],
                );
            }
        }

        $categories = [
            'Kelistrikan dan lampu' => ['Lampu depan', 'Lampu belakang dan sein', 'Aki dan kelistrikan'],
            'Mesin' => ['Karburator dan injeksi', 'Komponen mesin', 'Filter'],
            'Rem' => ['Kampas rem', 'Cakram dan kaliper'],
            'Kaki-kaki dan suspensi' => ['Shock absorber', 'Velg'],
            'Body dan spion' => ['Spion', 'Bodi dan cover'],
            'Transmisi' => ['CVT dan kopling', 'Rantai dan gir'],
            'Knalpot' => ['Knalpot dan leher knalpot'],
            'Interior mobil' => ['Jok dan trim', 'Dashboard dan panel'],
        ];
        foreach ($categories as $parentName => $children) {
            $parent = Category::firstOrCreate(['slug' => Str::slug($parentName)], ['name' => $parentName]);
            foreach ($children as $child) {
                Category::firstOrCreate(['slug' => Str::slug($parentName.' '.$child)], ['name' => $child, 'parent_id' => $parent->id]);
            }
        }

        // Admin hanya dibuat lewat seeder. Kata sandi uji tercatat di README.md, ganti sebelum dipasang di server.
        $admin = User::firstOrCreate(
            ['email' => 'admin@contoh.test'],
            ['name' => 'Admin Pengujian', 'phone' => '080000000001', 'password' => config('app.seed_admin_password')],
        );
        $admin->assignRole('admin');
        $admin->assignRole('pembeli');

        if (app()->environment('local') || config('app.demo_data')) {
            $this->call(DemoSeeder::class);
        }
    }
}
