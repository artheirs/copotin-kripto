<?php

namespace Tests\Feature;

use App\Exceptions\PersonalDataTampered;
use App\Models\Address;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EnkripsiDataPribadiTest extends TestCase
{
    use RefreshDatabase;

    private const ALAMAT = [
        'label' => 'Rumah', 'recipient_name' => 'Penerima Uji', 'phone' => '080000000999',
        'street' => 'Jl. Uji Coba No. 7', 'district' => 'Kecamatan Uji', 'city' => 'Semarang',
        'province' => 'Jawa Tengah', 'postal_code' => '50131',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.data_encryption_key' => 'base64:'.base64_encode(random_bytes(32)), 'app.demo_data' => true]);
        Storage::fake('public');
        $this->seed();
    }

    private function pembeli(): User
    {
        return User::where('email', 'pembeli@contoh.test')->firstOrFail();
    }

    private function raw(string $table, int $id): object
    {
        return DB::table($table)->where('id', $id)->first();
    }

    public function test_daftar_akun_menyimpan_nomor_hp_terenkripsi(): void
    {
        $this->post('/daftar', [
            'name' => 'Akun Uji', 'email' => 'baru@contoh.test', 'phone' => '080000000555',
            'password' => 'sandi-uji-123', 'password_confirmation' => 'sandi-uji-123',
        ])->assertRedirect();

        $user = User::where('email', 'baru@contoh.test')->firstOrFail();
        $this->assertStringStartsWith('v1:', $this->raw('users', $user->id)->phone);
        $this->assertSame('080000000555', $user->phone);
    }

    public function test_alur_alamat_checkout_sampai_dibaca_penjual(): void
    {
        $pembeli = $this->pembeli();
        $this->actingAs($pembeli)->post('/akun/alamat', self::ALAMAT)->assertSessionHasNoErrors();

        $alamat = Address::where('user_id', $pembeli->id)->latest('id')->firstOrFail();
        foreach (['recipient_name', 'phone', 'street', 'district', 'postal_code'] as $kolom) {
            $this->assertStringStartsWith('v1:', $this->raw('addresses', $alamat->id)->{$kolom}, $kolom);
            $this->assertSame(self::ALAMAT[$kolom], $alamat->{$kolom}, $kolom);
        }

        $pembeli->cartItems()->delete();
        $produk = Product::published()->whereHas('store', fn ($q) => $q->where('name', 'Garasi Pak Darto'))->firstOrFail();
        $this->post('/keranjang', ['product_id' => $produk->id])->assertSessionHasNoErrors();
        $this->post('/checkout', ['address_id' => $alamat->id, 'payment_method' => 'cod'])->assertSessionHasNoErrors();

        $order = Order::latest('id')->firstOrFail();
        $mentah = $this->raw('checkouts', $order->checkout_id);
        $this->assertStringStartsWith('v1:', $mentah->recipient_name);
        $this->assertStringStartsWith('v1:', $mentah->recipient_phone);
        $this->assertStringStartsWith('v1:', $mentah->shipping_address);

        $this->actingAs(User::where('email', 'penjual@contoh.test')->firstOrFail())
            ->get('/penjual/pesanan/'.$order->code)
            ->assertOk()
            ->assertSee('Penerima Uji')
            ->assertSee('080000000999')
            ->assertSee('Jl. Uji Coba No. 7');
    }

    public function test_nilai_yang_dipindah_ke_akun_lain_ditolak(): void
    {
        $asal = $this->pembeli();
        $lain = User::where('email', 'bayu@contoh.test')->firstOrFail();
        DB::table('users')->where('id', $lain->id)->update(['phone' => $this->raw('users', $asal->id)->phone]);

        $this->expectException(PersonalDataTampered::class);
        $lain->refresh()->phone;
    }

    public function test_teks_polos_yang_disisipkan_ditolak(): void
    {
        $pembeli = $this->pembeli();
        DB::table('users')->where('id', $pembeli->id)->update(['phone' => '089999999999']);

        $this->expectException(PersonalDataTampered::class);
        $pembeli->refresh()->phone;
    }

    public function test_halaman_menolak_menampilkan_data_yang_diubah(): void
    {
        $pembeli = $this->pembeli();
        $this->actingAs($pembeli)->post('/akun/alamat', self::ALAMAT);
        $alamat = Address::where('user_id', $pembeli->id)->latest('id')->firstOrFail();

        $nilai = $this->raw('addresses', $alamat->id)->street;
        $i = 10;
        $nilai[$i] = $nilai[$i] === 'A' ? 'B' : 'A';
        DB::table('addresses')->where('id', $alamat->id)->update(['street' => $nilai]);

        $this->get('/akun/profil')
            ->assertStatus(500)
            ->assertSee('Data tidak dapat ditampilkan')
            ->assertDontSee('Jl. Uji Coba');
    }

    public function test_perintah_enkripsi_data_lama_aman_diulang(): void
    {
        $pembeli = $this->pembeli();
        DB::table('users')->where('id', $pembeli->id)->update(['phone' => '080000000101']);

        Artisan::call('data:enkripsi');
        $this->assertStringContainsString('users                  1 nilai', Artisan::output());
        $this->assertSame('080000000101', $pembeli->refresh()->phone);

        Artisan::call('data:enkripsi');
        $this->assertStringContainsString('users                  0 nilai', Artisan::output());
    }
}
