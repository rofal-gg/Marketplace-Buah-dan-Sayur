<?php

namespace Tests\Unit;

use App\Models\Alamat;
use App\Models\Pengguna;
use App\Models\Pesanan;
use App\Models\Produk;
use Tests\TestCase;

class ModelBehaviorTest extends TestCase
{
    public function test_peran_pengguna_dan_password_accessor(): void
    {
        $admin = new Pengguna([
            'nama_lengkap' => 'Admin',
            'email' => 'admin@test.local',
            'kata_sandi_hash' => 'hashed-secret',
            'peran' => Pengguna::PERAN_ADMIN,
        ]);

        $pelanggan = new Pengguna([
            'nama_lengkap' => 'Pelanggan',
            'email' => 'pelanggan@test.local',
            'kata_sandi_hash' => 'hashed-secret-2',
            'peran' => Pengguna::PERAN_PELANGGAN,
        ]);

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isPelanggan());
        $this->assertTrue($pelanggan->isPelanggan());
        $this->assertFalse($pelanggan->isAdmin());
        $this->assertSame('hashed-secret', $admin->getAuthPassword());
        $this->assertNull($admin->getRememberTokenName());
    }

    public function test_pesanan_hanya_bisa_dibatalkan_saat_menunggu(): void
    {
        $this->assertTrue((new Pesanan(['status' => 'menunggu']))->bisaDibatalkan());
        $this->assertFalse((new Pesanan(['status' => 'dibayar']))->bisaDibatalkan());
        $this->assertFalse((new Pesanan(['status' => 'dikemas']))->bisaDibatalkan());
        $this->assertFalse((new Pesanan(['status' => 'dikirim']))->bisaDibatalkan());
        $this->assertFalse((new Pesanan(['status' => 'selesai']))->bisaDibatalkan());
        $this->assertFalse((new Pesanan(['status' => 'dibatalkan']))->bisaDibatalkan());
    }

    public function test_produk_format_stok_dan_gambar_url(): void
    {
        $produkBulat = new Produk(['stok' => 10.0, 'url_gambar' => 'template/img/fruite-item-1.jpg']);
        $produkDesimal = new Produk(['stok' => 12.5, 'url_gambar' => 'produk/foto.jpg']);

        $this->assertSame('10', $produkBulat->formatStok());
        $this->assertSame('12,5', $produkDesimal->formatStok());
        $this->assertStringContainsString('/template/img/fruite-item-1.jpg', $produkBulat->gambar_url);
        $this->assertStringContainsString('/storage/produk/foto.jpg', $produkDesimal->gambar_url);
    }

    public function test_alamat_ringkasan_lengkap(): void
    {
        $alamat = new Alamat([
            'alamat_lengkap' => 'Jl. Raya Telang No. 1',
            'kelurahan' => 'Telang',
            'kecamatan' => 'Kamal',
            'kota' => 'Bangkalan',
            'provinsi' => 'Jawa Timur',
            'kode_pos' => '69162',
        ]);

        $this->assertSame(
            'Jl. Raya Telang No. 1, Kel. Telang, Kec. Kamal, Bangkalan, Jawa Timur 69162',
            $alamat->ringkasanAlamat()
        );
    }
}
