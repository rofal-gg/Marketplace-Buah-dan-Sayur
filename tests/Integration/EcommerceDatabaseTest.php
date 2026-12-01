<?php

namespace Tests\Integration;

use App\Models\Alamat;
use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EcommerceDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_alur_lengkap_pelanggan_dan_admin(): void
    {
        $admin = Pengguna::create([
            'nama_lengkap' => 'Admin Toko',
            'email' => 'admin@example.com',
            'no_hp' => '08111',
            'kata_sandi_hash' => Hash::make('secret123'),
            'peran' => Pengguna::PERAN_ADMIN,
        ]);

        $pelanggan = Pengguna::create([
            'nama_lengkap' => 'Siti Pelanggan',
            'email' => 'siti@example.com',
            'no_hp' => '08222',
            'kata_sandi_hash' => Hash::make('secret123'),
            'peran' => Pengguna::PERAN_PELANGGAN,
        ]);

        $alamat = Alamat::create([
            'pengguna_id' => $pelanggan->id,
            'label' => 'Rumah',
            'nama_penerima' => 'Siti Pelanggan',
            'no_hp' => '08222',
            'alamat_lengkap' => 'Jl. Mawar No. 5',
            'kelurahan' => 'Telang',
            'kecamatan' => 'Kamal',
            'kota' => 'Bangkalan',
            'provinsi' => 'Jawa Timur',
            'kode_pos' => '69162',
            'alamat_utama' => true,
        ]);

        $kategori = Kategori::create(['nama' => 'Buah', 'slug' => 'buah']);
        $produk = Produk::create([
            'kategori_id' => $kategori->id,
            'nama' => 'Apel Fuji',
            'deskripsi' => 'Apel segar',
            'satuan' => 'kg',
            'harga' => 30000,
            'stok' => 10,
            'asal_daerah' => 'Malang',
            'organik' => true,
            'aktif' => true,
        ]);

        $this->actingAs($pelanggan)
            ->post('/keranjang', ['produk_id' => $produk->id, 'jumlah' => 2])
            ->assertRedirect();

        $this->actingAs($pelanggan)
            ->post('/checkout', [
                'alamat_id' => $alamat->id,
                'metode_pembayaran' => 'transfer_bank',
                'jenis_pengiriman' => 'kurir_toko',
                'jadwal_antar' => 'Pagi (07:00 - 09:00)',
            ])
            ->assertRedirect();

        $pesanan = Pesanan::firstOrFail();
        $this->assertSame(67000, $pesanan->total_bayar);
        $this->assertEquals(8.0, $produk->fresh()->stok);

        $this->actingAs($pelanggan)
            ->post("/pesanan/{$pesanan->id}/batal")
            ->assertRedirect();

        $this->assertSame('dibatalkan', $pesanan->fresh()->status);
        $this->assertEquals(10.0, $produk->fresh()->stok);
    }
}
