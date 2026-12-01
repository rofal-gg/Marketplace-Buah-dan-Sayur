<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Tests\TestCase;

class PublicAndAccessControlTest extends TestCase
{
    public function test_halaman_publik_non_db_dapat_diakses(): void
    {
        $this->get('/login')->assertStatus(200)->assertSee('SegarMart');
        $this->get('/register')->assertStatus(200)->assertSee('Buat Akun Baru');
        $this->get('/kontak')->assertStatus(200)->assertSee('Hubungi SegarMart');
        $this->get('/up')->assertStatus(200);
    }

    public function test_guest_diarahkan_ke_login_pada_rute_terproteksi(): void
    {
        $this->get('/keranjang')->assertRedirect('/login');
        $this->get('/alamat')->assertRedirect('/login');
        $this->get('/checkout')->assertRedirect('/login');
        $this->get('/pesanan')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_pembatasan_hak_akses_berdasarkan_peran(): void
    {
        $pelanggan = new Pengguna([
            'nama_lengkap' => 'Budi Santoso',
            'email' => 'budi@segarmart.test',
            'no_hp' => '08123',
            'peran' => Pengguna::PERAN_PELANGGAN,
        ]);
        $pelanggan->id = 2;

        $admin = new Pengguna([
            'nama_lengkap' => 'Admin SegarMart',
            'email' => 'admin@segarmart.test',
            'no_hp' => '08123',
            'peran' => Pengguna::PERAN_ADMIN,
        ]);
        $admin->id = 1;

        $this->actingAs($pelanggan)
            ->get('/admin')
            ->assertStatus(403);

        $this->actingAs($pelanggan)
            ->get('/alamat/tambah')
            ->assertStatus(200)
            ->assertSee('Tambah Alamat Pengiriman');

        $this->actingAs($admin)
            ->get('/checkout')
            ->assertStatus(403);

        $this->actingAs($admin)
            ->get('/admin/kategori/create')
            ->assertStatus(200)
            ->assertSee('Tambah Kategori Baru');
    }
}
