<?php

namespace Tests\Unit;

use App\Exceptions\PersonalDataTampered;
use App\Support\Mask;
use App\Support\PersonalDataCipher;
use PHPUnit\Framework\TestCase;

class PersonalDataCipherTest extends TestCase
{
    private const AAD = 'addresses|street|7';

    private PersonalDataCipher $cipher;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cipher = new PersonalDataCipher(random_bytes(32));
    }

    public function test_enkripsi_lalu_dekripsi_mengembalikan_teks_asli(): void
    {
        $stored = $this->cipher->encrypt('Jl. Uji Coba No. 1', self::AAD);

        $this->assertStringStartsWith('v1:', $stored);
        $this->assertStringNotContainsString('Uji Coba', $stored);
        $this->assertSame('Jl. Uji Coba No. 1', $this->cipher->decrypt($stored, self::AAD));
    }

    public function test_teks_yang_sama_menghasilkan_nilai_berbeda(): void
    {
        $this->assertNotSame($this->cipher->encrypt('080000000101', self::AAD), $this->cipher->encrypt('080000000101', self::AAD));
    }

    public function test_ubah_satu_bit_ditolak(): void
    {
        $raw = base64_decode(substr($this->cipher->encrypt('080000000101', self::AAD), 3));
        $raw[12] = $raw[12] ^ "\x01";

        $this->expectException(PersonalDataTampered::class);
        $this->cipher->decrypt('v1:'.base64_encode($raw), self::AAD);
    }

    public function test_aad_pemilik_lain_ditolak(): void
    {
        $stored = $this->cipher->encrypt('080000000101', self::AAD);

        $this->expectException(PersonalDataTampered::class);
        $this->cipher->decrypt($stored, 'addresses|street|8');
    }

    public function test_kunci_lain_ditolak(): void
    {
        $stored = $this->cipher->encrypt('080000000101', self::AAD);

        $this->expectException(PersonalDataTampered::class);
        (new PersonalDataCipher(random_bytes(32)))->decrypt($stored, self::AAD);
    }

    public function test_nomor_di_notifikasi_disamarkan(): void
    {
        $this->assertSame('0800******04', Mask::phone('080000000204'));
    }
}
