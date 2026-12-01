<?php

namespace Tests\Feature;

use App\Models\Alamat;
use App\Models\Kategori;
use App\Models\KeranjangItem;
use App\Models\Pengguna;
use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use App\Services\OrderPricingService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class BladeRenderingTest extends TestCase
{
    public function test_seluruh_view_pelanggan_dan_admin_dapat_dirender_tanpa_error(): void
    {
        View::share('errors', new ViewErrorBag());
        $pelanggan = new Pengguna([
            'nama_lengkap' => 'Budi Santoso',
            'email' => 'budi@segarmart.test',
            'no_hp' => '085611223344',
            'peran' => Pengguna::PERAN_PELANGGAN,
        ]);
        $pelanggan->id = 2;

        $kategori = new Kategori(['nama' => 'Buah Segar', 'slug' => 'buah-segar']);
        $kategori->id = 1;
        $kategori->produk_count = 1;

        $produk = new Produk([
            'kategori_id' => 1,
            'nama' => 'Jeruk Medan',
            'deskripsi' => 'Jeruk segar dari Berastagi.',
            'satuan' => 'kg',
            'harga' => 28000,
            'stok' => 15,
            'asal_daerah' => 'Berastagi',
            'organik' => true,
            'url_gambar' => 'template/img/fruite-item-1.jpg',
            'aktif' => true,
        ]);
        $produk->id = 1;
        $produk->setRelation('kategori', $kategori);

        $alamat = new Alamat([
            'pengguna_id' => 2,
            'label' => 'Rumah',
            'nama_penerima' => 'Budi Santoso',
            'no_hp' => '085611223344',
            'alamat_lengkap' => 'Jl. Telang No. 1',
            'kelurahan' => 'Telang',
            'kecamatan' => 'Kamal',
            'kota' => 'Bangkalan',
            'provinsi' => 'Jawa Timur',
            'kode_pos' => '69162',
            'alamat_utama' => true,
        ]);
        $alamat->id = 1;

        $keranjangItem = new KeranjangItem([
            'pengguna_id' => 2,
            'produk_id' => 1,
            'jumlah' => 2,
        ]);
        $keranjangItem->id = 1;
        $keranjangItem->setRelation('produk', $produk);

        $pesananItem = new PesananItem([
            'pesanan_id' => 1,
            'produk_id' => 1,
            'nama_produk' => 'Jeruk Medan',
            'satuan' => 'kg',
            'harga_satuan' => 28000,
            'jumlah' => 2,
            'total_harga' => 56000,
        ]);
        $pesananItem->id = 1;

        $pesanan = new Pesanan([
            'kode_pesanan' => 'TBS-20261201-0001',
            'pengguna_id' => 2,
            'alamat_id' => 1,
            'status' => 'menunggu',
            'metode_pembayaran' => 'transfer_bank',
            'status_pembayaran' => 'belum_dibayar',
            'jenis_pengiriman' => 'kurir_toko',
            'jadwal_antar' => 'Pagi (07:00 - 09:00)',
            'subtotal' => 56000,
            'ongkos_kirim' => 7000,
            'total_bayar' => 63000,
        ]);
        $pesanan->id = 1;
        $pesanan->dibuat_pada = now();
        $pesanan->items_count = 1;
        $pesanan->setRelation('pengguna', $pelanggan);
        $pesanan->setRelation('alamat', $alamat);
        $pesanan->setRelation('items', new Collection([$pesananItem]));

        $daftarKategori = new Collection([$kategori]);
        $produkPaginator = new LengthAwarePaginator([$produk], 1, 9, 1);
        $pesananPaginator = new LengthAwarePaginator([$pesanan], 1, 10, 1);
        $kategoriPaginator = new LengthAwarePaginator([$kategori], 1, 12, 1);

        $ongkirPerJenis = [];
        $ongkirLabelPerJenis = [];
        foreach (OrderPricingService::jenisPengiriman() as $kode => $opsi) {
            $ongkir = OrderPricingService::hitungOngkosKirim($kode, 56000);
            $ongkirPerJenis[$kode] = $ongkir;
            $ongkirLabelPerJenis[$kode] = $ongkir === 0
                ? 'Gratis'
                : OrderPricingService::rupiah($ongkir);
        }

        $infoStatus = OrderPricingService::statusPesanan()[$pesanan->status];
        $infoBayar = OrderPricingService::statusPembayaran()[$pesanan->status_pembayaran];
        $infoMetode = OrderPricingService::metodePembayaran()[$pesanan->metode_pembayaran];
        $infoKirim = OrderPricingService::jenisPengiriman()[$pesanan->jenis_pengiriman];
        $ongkirLabel = $pesanan->ongkos_kirim === 0
            ? 'Gratis'
            : OrderPricingService::rupiah($pesanan->ongkos_kirim);

        $this->actingAs($pelanggan);

        $this->assertStringContainsString('Jeruk Medan', view('beranda', [
            'daftarKategori' => $daftarKategori,
            'produkUtama' => new Collection([$produk]),
            'produkOrganik' => new Collection([$produk]),
            'produkTerlaris' => new Collection([$produk]),
        ])->render());

        $this->assertStringContainsString('Katalog Produk Segar', view('katalog.index', [
            'daftarKategori' => $daftarKategori,
            'daftarProduk' => $produkPaginator,
            'kataKunci' => '',
            'slugKategoriAktif' => null,
            'hanyaOrganik' => false,
            'urutAktif' => 'terbaru',
        ])->render());

        $this->assertStringContainsString('Jeruk Medan', view('katalog.detail', [
            'produk' => $produk,
            'daftarKategori' => $daftarKategori,
            'produkTerkait' => new Collection([$produk]),
        ])->render());

        $this->assertStringContainsString('Keranjang Belanja', view('pelanggan.keranjang.index', [
            'items' => new Collection([$keranjangItem]),
            'subtotal' => 56000,
            'gratisOngkirMinimum' => OrderPricingService::GRATIS_ONGKIR_MIN_SUBTOTAL,
        ])->render());

        $this->assertStringContainsString('Ringkasan Pesanan', view('pelanggan.checkout.index', [
            'items' => new Collection([$keranjangItem]),
            'subtotal' => 56000,
            'daftarAlamat' => new Collection([$alamat]),
            'ongkirPerJenis' => $ongkirPerJenis,
            'ongkirLabelPerJenis' => $ongkirLabelPerJenis,
            'metodePembayaran' => OrderPricingService::metodePembayaran(),
            'jenisPengiriman' => OrderPricingService::jenisPengiriman(),
            'jadwalAntar' => OrderPricingService::jadwalAntar(),
        ])->render());

        $this->assertStringContainsString('TBS-20261201-0001', view('pelanggan.pesanan.index', [
            'daftarPesanan' => $pesananPaginator,
            'statusPesananMap' => OrderPricingService::statusPesanan(),
            'statusBayarMap' => OrderPricingService::statusPembayaran(),
        ])->render());

        $this->assertStringContainsString('Batalkan Pesanan', view('pelanggan.pesanan.show', [
            'pesanan' => $pesanan,
            'infoStatus' => $infoStatus,
            'infoBayar' => $infoBayar,
            'infoMetode' => $infoMetode,
            'infoKirim' => $infoKirim,
            'ongkirLabel' => $ongkirLabel,
        ])->render());

        $this->assertStringContainsString('Budi Santoso', view('pelanggan.alamat.index', [
            'daftarAlamat' => new Collection([$alamat]),
        ])->render());

        $admin = new Pengguna([
            'nama_lengkap' => 'Admin SegarMart',
            'email' => 'admin@segarmart.test',
            'peran' => Pengguna::PERAN_ADMIN,
        ]);
        $admin->id = 1;
        $this->actingAs($admin);

        $this->assertStringContainsString('Dashboard Toko', view('admin.dashboard', [
            'totalProdukAktif' => 1,
            'totalKategori' => 1,
            'totalPelanggan' => 1,
            'pesananMenunggu' => 1,
            'totalPendapatan' => 56000,
            'pesananTerbaru' => new Collection([$pesanan]),
            'produkStokMenipis' => new Collection([$produk]),
            'statusPesananMap' => OrderPricingService::statusPesanan(),
            'statusBayarMap' => OrderPricingService::statusPembayaran(),
        ])->render());

        $this->assertStringContainsString('Manajemen Kategori', view('admin.kategori.index', [
            'daftarKategori' => $kategoriPaginator,
        ])->render());

        $this->assertStringContainsString('Manajemen Produk', view('admin.produk.index', [
            'daftarProduk' => $produkPaginator,
            'daftarKategori' => $daftarKategori,
        ])->render());

        $this->assertStringContainsString('TBS-20261201-0001', view('admin.pesanan.index', [
            'daftarPesanan' => $pesananPaginator,
            'daftarStatusPesanan' => OrderPricingService::statusPesanan(),
            'daftarStatusPembayaran' => OrderPricingService::statusPembayaran(),
        ])->render());

        $this->assertStringContainsString('Perbarui Status Pembayaran', view('admin.pesanan.show', [
            'pesanan' => $pesanan,
            'infoStatus' => $infoStatus,
            'infoBayar' => $infoBayar,
            'daftarStatusPesanan' => OrderPricingService::statusPesanan(),
            'daftarStatusPembayaran' => OrderPricingService::statusPembayaran(),
            'metodeMap' => OrderPricingService::metodePembayaran(),
            'kirimMap' => OrderPricingService::jenisPengiriman(),
        ])->render());

        $this->assertStringContainsString('Simpan Produk', view('admin.produk.form', [
            'produk' => $produk,
            'daftarKategori' => $daftarKategori,
            'modeEdit' => true,
        ])->render());

        $this->assertStringContainsString('Simpan', view('admin.kategori.form', [
            'kategori' => $kategori,
            'modeEdit' => true,
        ])->render());

        $this->assertStringContainsString('Simpan Alamat', view('pelanggan.alamat.form', [
            'alamat' => $alamat,
            'modeEdit' => true,
        ])->render());

        $this->assertStringContainsString('Halaman Tidak Ditemukan', view('errors.404')->render());
    }
}
