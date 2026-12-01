<?php

namespace Database\Seeders;

use App\Models\Alamat;
use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Pengguna::updateOrCreate(
            ['email' => 'admin@segarmart.test'],
            [
                'nama_lengkap' => 'Admin SegarMart',
                'no_hp' => '081234567890',
                'kata_sandi_hash' => Hash::make('password123'),
                'peran' => Pengguna::PERAN_ADMIN,
            ]
        );

        $pelanggan = Pengguna::updateOrCreate(
            ['email' => 'budi@segarmart.test'],
            [
                'nama_lengkap' => 'Budi Santoso',
                'no_hp' => '085611223344',
                'kata_sandi_hash' => Hash::make('password123'),
                'peran' => Pengguna::PERAN_PELANGGAN,
            ]
        );

        $alamatUtama = Alamat::firstOrCreate(
            ['pengguna_id' => $pelanggan->id, 'label' => 'Rumah'],
            [
                'nama_penerima' => 'Budi Santoso',
                'no_hp' => '085611223344',
                'alamat_lengkap' => 'Jl. Raya Telang Indah No. 18, Perumahan Telang Asri',
                'kelurahan' => 'Telang',
                'kecamatan' => 'Kamal',
                'kota' => 'Bangkalan',
                'provinsi' => 'Jawa Timur',
                'kode_pos' => '69162',
                'patokan' => 'Sebelah gerbang utama perumahan, pagar hijau',
                'alamat_utama' => true,
            ]
        );

        Alamat::firstOrCreate(
            ['pengguna_id' => $pelanggan->id, 'label' => 'Kantor'],
            [
                'nama_penerima' => 'Budi Santoso',
                'no_hp' => '085611223344',
                'alamat_lengkap' => 'Jl. Panglima Sudirman No. 45',
                'kelurahan' => 'Pejagan',
                'kecamatan' => 'Bangkalan',
                'kota' => 'Bangkalan',
                'provinsi' => 'Jawa Timur',
                'kode_pos' => '69112',
                'patokan' => 'Gedung lantai 2, titip ke resepsionis',
                'alamat_utama' => false,
            ]
        );

        $kategoriBuah = Kategori::updateOrCreate(['slug' => 'buah-segar'], ['nama' => 'Buah Segar']);
        $kategoriSayur = Kategori::updateOrCreate(['slug' => 'sayuran-hijau'], ['nama' => 'Sayuran Segar']);
        $kategoriUmbi = Kategori::updateOrCreate(['slug' => 'umbi-bumbu'], ['nama' => 'Umbi & Bumbu']);
        $kategoriOrganik = Kategori::updateOrCreate(['slug' => 'paket-organik'], ['nama' => 'Buah Berry & Pilihan']);

        $daftarProduk = [
            [
                'kategori_id' => $kategoriBuah->id,
                'nama' => 'Jeruk Medan Manis',
                'deskripsi' => 'Jeruk Medan segar petik langsung dari kebun dataran tinggi, rasa manis segar kaya vitamin C.',
                'satuan' => 'kg',
                'harga' => 28000,
                'stok' => 45.00,
                'asal_daerah' => 'Berastagi, Sumatera Utara',
                'organik' => true,
                'url_gambar' => 'template/img/fruite-item-1.jpg',
                'aktif' => true,
            ],
            [
                'kategori_id' => $kategoriOrganik->id,
                'nama' => 'Rasberi Merah Organik',
                'deskripsi' => 'Buah rasberi merah segar tanpa pestisida sintetis, cocok untuk smoothie, salad, dan dessert sehat.',
                'satuan' => 'pack',
                'harga' => 45000,
                'stok' => 18.00,
                'asal_daerah' => 'Lembang, Jawa Barat',
                'organik' => true,
                'url_gambar' => 'template/img/fruite-item-2.jpg',
                'aktif' => true,
            ],
            [
                'kategori_id' => $kategoriBuah->id,
                'nama' => 'Pisang Cavendish Premium',
                'deskripsi' => 'Pisang Cavendish matang pohon dengan tekstur lembut dan aroma harum alami.',
                'satuan' => 'ikat',
                'harga' => 24000,
                'stok' => 32.00,
                'asal_daerah' => 'Lampung Timur',
                'organik' => false,
                'url_gambar' => 'template/img/fruite-item-3.jpg',
                'aktif' => true,
            ],
            [
                'kategori_id' => $kategoriBuah->id,
                'nama' => 'Aprikot Segar Pilihan',
                'deskripsi' => 'Buah aprikot segar berdaging tebal, manis sedikit asam menyegarkan, kaya beta karoten.',
                'satuan' => 'pack',
                'harga' => 52000,
                'stok' => 15.00,
                'asal_daerah' => 'Batu, Jawa Timur',
                'organik' => true,
                'url_gambar' => 'template/img/fruite-item-4.jpg',
                'aktif' => true,
            ],
            [
                'kategori_id' => $kategoriBuah->id,
                'nama' => 'Anggur Hitam Tanpa Biji',
                'deskripsi' => 'Anggur hitam renyah tanpa biji dengan rasa manis alami, dicuci bersih dan dikemas higienis.',
                'satuan' => 'kg',
                'harga' => 65000,
                'stok' => 25.00,
                'asal_daerah' => 'Probolinggo, Jawa Timur',
                'organik' => false,
                'url_gambar' => 'template/img/fruite-item-5.jpg',
                'aktif' => true,
            ],
            [
                'kategori_id' => $kategoriBuah->id,
                'nama' => 'Apel Fuji Malang',
                'deskripsi' => 'Apel segar bertekstur renyah dan juicy langsung dari kebun apel dataran tinggi.',
                'satuan' => 'kg',
                'harga' => 36000,
                'stok' => 40.00,
                'asal_daerah' => 'Malang, Jawa Timur',
                'organik' => true,
                'url_gambar' => 'template/img/fruite-item-6.jpg',
                'aktif' => true,
            ],
            [
                'kategori_id' => $kategoriSayur->id,
                'nama' => 'Tomat Merah Tangkai',
                'deskripsi' => 'Tomat merah segar masih bertangkai, kaya likopen dan cocok untuk masakan harian maupun jus.',
                'satuan' => 'kg',
                'harga' => 18000,
                'stok' => 50.00,
                'asal_daerah' => 'Garut, Jawa Barat',
                'organik' => true,
                'url_gambar' => 'template/img/vegetable-item-1.jpg',
                'aktif' => true,
            ],
            [
                'kategori_id' => $kategoriSayur->id,
                'nama' => 'Brokoli Hijau Organik',
                'deskripsi' => 'Brokoli hijau padat bebas ulat, dipanen pagi hari untuk menjaga kesegaran dan nutrisi maksimal.',
                'satuan' => 'kg',
                'harga' => 32000,
                'stok' => 22.00,
                'asal_daerah' => 'Dieng, Jawa Tengah',
                'organik' => true,
                'url_gambar' => 'template/img/vegetable-item-2.jpg',
                'aktif' => true,
            ],
            [
                'kategori_id' => $kategoriSayur->id,
                'nama' => 'Paprika Merah Kuning',
                'deskripsi' => 'Paprika segar renyah berwarna cerah, cocok untuk tumisan sehat, salad, dan panggangan.',
                'satuan' => 'pack',
                'harga' => 29000,
                'stok' => 20.00,
                'asal_daerah' => 'Puncak, Bogor',
                'organik' => false,
                'url_gambar' => 'template/img/vegetable-item-4.jpg',
                'aktif' => true,
            ],
            [
                'kategori_id' => $kategoriUmbi->id,
                'nama' => 'Kentang Dieng Super',
                'deskripsi' => 'Kentang kuning Dieng berkualitas super dengan daging pulen, tidak berair saat digoreng atau direbus.',
                'satuan' => 'kg',
                'harga' => 21000,
                'stok' => 60.00,
                'asal_daerah' => 'Wonosobo, Jawa Tengah',
                'organik' => false,
                'url_gambar' => 'template/img/vegetable-item-5.jpg',
                'aktif' => true,
            ],
            [
                'kategori_id' => $kategoriSayur->id,
                'nama' => 'Daun Peterseli Segar',
                'deskripsi' => 'Daun peterseli aromatik segar dipanen hidroponik tanpa residu pestisida.',
                'satuan' => 'ikat',
                'harga' => 9500,
                'stok' => 35.00,
                'asal_daerah' => 'Cianjur, Jawa Barat',
                'organik' => true,
                'url_gambar' => 'template/img/vegetable-item-6.jpg',
                'aktif' => true,
            ],
            [
                'kategori_id' => $kategoriOrganik->id,
                'nama' => 'Stroberi Segar Ciwidey',
                'deskripsi' => 'Stroberi manis segar pilihan dari kebun Ciwidey, dipetik saat tingkat kematangan optimal.',
                'satuan' => 'pack',
                'harga' => 38000,
                'stok' => 14.00,
                'asal_daerah' => 'Ciwidey, Bandung',
                'organik' => true,
                'url_gambar' => 'template/img/featur-2.jpg',
                'aktif' => true,
            ],
        ];

        $produkTersimpan = [];
        foreach ($daftarProduk as $data) {
            $produkTersimpan[] = Produk::updateOrCreate(
                ['nama' => $data['nama']],
                $data
            );
        }

        if (! Pesanan::where('kode_pesanan', 'TBS-20261201-0001')->exists() && count($produkTersimpan) >= 2) {
            $p1 = $produkTersimpan[0];
            $p2 = $produkTersimpan[7];
            $subtotal = ($p1->harga * 2) + ($p2->harga * 1);
            $ongkir = 10000;

            $pesanan = Pesanan::create([
                'kode_pesanan' => 'TBS-20261201-0001',
                'pengguna_id' => $pelanggan->id,
                'alamat_id' => $alamatUtama->id,
                'status' => 'dikirim',
                'metode_pembayaran' => 'transfer_bank',
                'status_pembayaran' => 'lunas',
                'dibayar_pada' => now()->subHours(5),
                'jenis_pengiriman' => 'ojek_online',
                'jadwal_antar' => 'Siang (11:00 - 14:00)',
                'catatan_pengiriman' => 'Mohon pilih buah yang segar ya kak.',
                'subtotal' => $subtotal,
                'ongkos_kirim' => $ongkir,
                'total_bayar' => $subtotal + $ongkir,
            ]);

            PesananItem::create([
                'pesanan_id' => $pesanan->id,
                'produk_id' => $p1->id,
                'nama_produk' => $p1->nama,
                'satuan' => $p1->satuan,
                'harga_satuan' => $p1->harga,
                'jumlah' => 2,
                'total_harga' => $p1->harga * 2,
            ]);

            PesananItem::create([
                'pesanan_id' => $pesanan->id,
                'produk_id' => $p2->id,
                'nama_produk' => $p2->nama,
                'satuan' => $p2->satuan,
                'harga_satuan' => $p2->harga,
                'jumlah' => 1,
                'total_harga' => $p2->harga,
            ]);
        }
    }
}
