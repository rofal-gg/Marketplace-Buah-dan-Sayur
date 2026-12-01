# SegarMart — Sistem Informasi Toko Buah & Sayur Segar

Aplikasi e-commerce berbasis **Laravel 13**, **Bootstrap 5**, dan template **Fruitables** (Kelompok 13).

## Fitur Utama

- **Guest:** beranda, katalog dengan pencarian & filter (kategori, organik, urutan), detail produk, registrasi, login.
- **Pelanggan:** keranjang, manajemen alamat (CRUD + alamat utama), checkout transaksional (pembayaran & jadwal pengiriman), riwayat/detail pesanan, pembatalan pesanan `menunggu`.
- **Admin:** dashboard, CRUD kategori & produk (upload foto, stok, status aktif/organik), daftar pesanan, update status pembayaran & pengiriman (stok dikembalikan saat batal).

## Arsitektur Database (7 tabel)

`pengguna`, `alamat`, `kategori`, `produk`, `keranjang_item`, `pesanan`, `pesanan_item`.
Skema SQL mentah tersedia di `database/schema.sql` (opsional — migrasi Laravel sudah mencakup semua tabel).

## Peta Folder & Arsitektur (MVC)

Aplikasi mengikuti pola MVC bawaan Laravel:

| Lapisan | Folder | Isi |
|---|---|---|
| **Model** | `app/Models/` | `Pengguna`, `Alamat`, `Kategori`, `Produk`, `KeranjangItem`, `Pesanan`, `PesananItem` — relasi Eloquent, scope, cast, dan helper seperti `formatStok()` atau `bisaDibatalkan()` |
| **View** | `resources/views/` | Seluruh file `.blade.php`, dibagi ke `layouts/`, `partials/`, `auth/`, `katalog/`, `pelanggan/`, `admin/`, `errors/` |
| **Controller** | `app/Http/Controllers/` | `AuthController`, `KatalogController`, `KeranjangController`, `CheckoutController`, `AlamatController`, `PesananController`, dan subfolder `Admin/` (`DashboardController`, `KategoriController`, `ProdukController`, `PesananController`) |

Folder pendukung di luar MVC:

| Folder / file | Fungsi |
|---|---|
| `routes/web.php` | Memetakan URL ke method controller beserta middleware |
| `app/Http/Middleware/EnsureUserHasRole.php` | Pembatasan akses per peran (alias `peran`) |
| `app/Services/OrderPricingService.php` | Data metode pembayaran, jenis pengiriman, jadwal antar, status, serta kalkulasi ongkir, subtotal, dan format rupiah |
| `app/Providers/AppServiceProvider.php` | Paginator Bootstrap 5, view composer jumlah keranjang, dan directive Blade `@rupiah` |
| `database/migrations/`, `database/seeders/` | Skema tabel dan data awal |
| `config/` | Konfigurasi aplikasi, database, sesi, cache, mail, filesystem |
| `tests/` | Unit, Feature, dan Integration test |
| `Dockerfile`, `docker-compose.yml`, `docker/entrypoint.sh` | Lingkungan runtime Docker |
| `public/template/` | Aset statis Bootstrap 5 + Fruitables (CSS, JS, gambar) |

## Alur Aplikasi

1. **Guest** melihat beranda dan katalog, mencari/filter produk, dan membuka detail produk.
2. **Registrasi / login** — admin diarahkan ke dashboard, pelanggan ke beranda.
3. **Pelanggan** menambah produk ke keranjang (stok divalidasi), mengelola alamat, lalu checkout.
4. **Checkout** menghitung subtotal + ongkir, membuat pesanan di dalam transaksi, memotong stok, dan mengosongkan keranjang.
5. **Pelanggan** melihat riwayat pesanan dan dapat membatalkan pesanan berstatus `menunggu` (stok dikembalikan).
6. **Admin** mengelola kategori/produk/stok, memantau dashboard, dan memperbarui status pembayaran/pengiriman — pembatalan oleh admin juga mengembalikan stok.

## Diagram UML

### Aktor

| Aktor | Keterangan |
|---|---|
| **Guest** | Pengunjung belum login; menjelajahi katalog, melihat detail produk, registrasi, dan login. Bukan baris di tabel `pengguna` |
| **Pelanggan** | Sudah login dan **mewarisi seluruh use case Guest**, lalu mendapat fungsi belanja |
| **Admin** | Sudah login; mengelola toko dan memproses pesanan |

### Diagram Use Case

```mermaid
flowchart LR
    G((Guest))
    P((Pelanggan))
    A((Admin))

    subgraph Publik["Katalog dan Autentikasi"]
        UC1["Menjelajahi Katalog Produk"]
        UC2["Melihat Detail Produk"]
        UC3["Registrasi Akun"]
        UC4["Login"]
    end

    subgraph Belanja["Belanja dan Pesanan"]
        UC5["Mengelola Keranjang"]
        UC6["Melihat Riwayat dan Detail Pesanan"]
        UC7["Membatalkan Pesanan"]
        UC8["Mengelola Alamat Pengiriman"]
        UC9["Melakukan Checkout Pesanan"]
        UC10["Memilih Metode Pembayaran"]
        UC11["Memilih Jenis dan Jadwal Pengiriman"]
    end

    subgraph Toko["Manajemen Toko"]
        UC12["Mengelola Kategori dan Produk"]
        UC13["Mengelola Stok Produk"]
        UC14["Memperbarui Status Pembayaran"]
        UC15["Memperbarui Status Pesanan"]
        UC16["Melihat Daftar Pesanan Masuk dan Alamat Pelanggan"]
    end

    G --> UC1
    G --> UC2
    G --> UC3
    G --> UC4

    P -. mewarisi .-> G
    P --> UC5
    P --> UC6
    P --> UC7
    P --> UC8
    P --> UC9

    A --> UC12
    A --> UC13
    A --> UC14
    A --> UC15

    UC5 -. extend .-> UC2
    UC9 -. include .-> UC10
    UC9 -. include .-> UC11
    UC9 -. include .-> UC8
    UC15 -. include .-> UC16
```

`mewarisi` berarti Pelanggan otomatis memiliki use case Guest. `include` berarti use case itu wajib dijalankan, sedangkan `extend` menambah fungsi pada use case lain. Logout dan dashboard admin memang tersedia di aplikasi, tetapi tidak digambarkan sebagai use case terpisah di PPT.

### Kegunaan Setiap Use Case

| Aktor | Use case | Fungsi |
|---|---|---|
| Guest | Menjelajahi Katalog Produk | Mencari dan memfilter produk berdasarkan kategori, organik, dan urutan |
| Guest | Melihat Detail Produk | Menampilkan harga, satuan, asal daerah, organik, dan stok |
| Guest | Registrasi Akun | Membuat akun pelanggan baru lalu otomatis login |
| Guest | Login | Autentikasi; admin ke dashboard, pelanggan ke beranda |
| Pelanggan | Mengelola Keranjang | Menambah, mengubah jumlah, dan menghapus item dengan validasi stok |
| Pelanggan | Melihat Riwayat dan Detail Pesanan | Menampilkan pesanan milik sendiri beserta statusnya |
| Pelanggan | Membatalkan Pesanan | Membatalkan pesanan `menunggu` dan mengembalikan stok |
| Pelanggan | Mengelola Alamat Pengiriman | CRUD alamat dan menentukan alamat utama |
| Pelanggan | Melakukan Checkout Pesanan | Membuat pesanan, menyalin nama/harga produk, menghitung total, dan memotong stok |
| Pelanggan | Memilih Metode Pembayaran | COD, transfer bank, QRIS, atau dompet digital (include checkout) |
| Pelanggan | Memilih Jenis dan Jadwal Pengiriman | Kurir toko, ojek online, atau ambil di toko serta jadwal antar (include checkout) |
| Admin | Mengelola Kategori dan Produk | CRUD kategori/produk, upload foto, status aktif dan organik |
| Admin | Mengelola Stok Produk | Menambah atau mengurangi stok, boleh pecahan |
| Admin | Memperbarui Status Pembayaran | Mengubah status; jika lunas, status `menunggu` otomatis `dibayar` |
| Admin | Memperbarui Status Pesanan | Mengubah status sampai selesai atau dibatalkan; pembatalan mengembalikan stok |
| Admin | Melihat Daftar Pesanan Masuk dan Alamat Pelanggan | Memfilter dan memeriksa pesanan sebelum diproses (include update status) |

### Diagram Database (ER)

```mermaid
erDiagram
    PENGGUNA ||--o{ ALAMAT : "memiliki"
    PENGGUNA ||--o{ KERANJANG_ITEM : "memiliki"
    PENGGUNA ||--o{ PESANAN : "membuat"
    ALAMAT ||--o{ PESANAN : "dipakai sebagai tujuan"
    KATEGORI ||--o{ PRODUK : "mengelompokkan"
    PRODUK ||--o{ KERANJANG_ITEM : "dimasukkan ke keranjang"
    PRODUK ||--o{ PESANAN_ITEM : "dipesan sebagai"
    PESANAN ||--|{ PESANAN_ITEM : "berisi"

    PENGGUNA {
        bigint id PK
        string nama_lengkap
        string email UK
        string no_hp
        string kata_sandi_hash
        string peran
        timestamp dibuat_pada
    }
    ALAMAT {
        bigint id PK
        bigint pengguna_id FK
        string label
        string nama_penerima
        string no_hp
        text alamat_lengkap
        string kelurahan
        string kecamatan
        string kota
        string provinsi
        string kode_pos
        text patokan
        boolean alamat_utama
    }
    KATEGORI {
        bigint id PK
        string nama
        string slug UK
    }
    PRODUK {
        bigint id PK
        bigint kategori_id FK
        string nama
        text deskripsi
        string satuan
        integer harga
        decimal stok
        string asal_daerah
        boolean organik
        text url_gambar
        boolean aktif
    }
    KERANJANG_ITEM {
        bigint id PK
        bigint pengguna_id FK
        bigint produk_id FK
        decimal jumlah
    }
    PESANAN {
        bigint id PK
        string kode_pesanan UK
        bigint pengguna_id FK
        bigint alamat_id FK
        string status
        string metode_pembayaran
        string status_pembayaran
        timestamp dibayar_pada
        string jenis_pengiriman
        string jadwal_antar
        text catatan_pengiriman
        integer subtotal
        integer ongkos_kirim
        integer total_bayar
        timestamp dibuat_pada
    }
    PESANAN_ITEM {
        bigint id PK
        bigint pesanan_id FK
        bigint produk_id FK
        string nama_produk
        string satuan
        integer harga_satuan
        decimal jumlah
        integer total_harga
    }
```

Keterangan relasi: `||--o{` berarti satu baris induk memiliki nol atau banyak baris anak; `||--|{` berarti satu pesanan minimal memiliki satu item. Constraint hapus: `alamat`, `keranjang_item`, dan `pesanan_item` mengikuti induknya (`cascadeOnDelete`), sedangkan `produk`, `kategori`, dan `alamat` yang dipakai pesanan dibatasi penghapusannya (`restrictOnDelete`).

## Database & Relasi

Tujuh tabel dari migrasi `database/migrations/2026_01_01_000001` sampai `000007`:

| Tabel | Isi | Relasi |
|---|---|---|
| `pengguna` | Akun admin/pelanggan, hash kata sandi, peran | `hasMany`: alamat, keranjang_item, pesanan |
| `alamat` | Alamat pengiriman dan penanda alamat utama | `belongsTo` pengguna; `hasMany` pesanan |
| `kategori` | Kategori produk dengan slug unik | `hasMany` produk |
| `produk` | Nama, harga, stok, satuan, asal daerah, organik, aktif, gambar | `belongsTo` kategori; `hasMany` keranjang_item & pesanan_item |
| `keranjang_item` | Isi keranjang per pengguna | `belongsTo` pengguna & produk |
| `pesanan` | Kode pesanan, status, pembayaran, pengiriman, subtotal, ongkir, total | `belongsTo` pengguna & alamat; `hasMany` pesanan_item |
| `pesanan_item` | Snapshot produk saat checkout (nama, harga, jumlah, total) | `belongsTo` pesanan & produk |

`database/seeders/DatabaseSeeder.php` mengisi 2 akun, 2 alamat, 4 kategori, 12 produk, dan 1 pesanan contoh. Seeder aman diulang memakai `updateOrCreate`/`firstOrCreate`, sehingga entrypoint Docker dapat menjalankannya setiap kali container start.

## Daftar Rute

Middleware: `guest` untuk login/register, `auth` untuk logout, `auth` + `peran:Pelanggan` untuk grup pelanggan, dan `auth` + `peran:Admin` untuk grup `/admin`.

| Method | URI | Nama | Controller@method |
|---|---|---|---|
| GET | `/` | `beranda` | `KatalogController@beranda` |
| GET | `/katalog` | `katalog.index` | `KatalogController@index` |
| GET | `/produk/{produk}` | `katalog.detail` | `KatalogController@show` |
| GET | `/kontak` | `kontak` | `KatalogController@kontak` |
| GET, POST | `/login` | `login` | `AuthController@showLoginForm`, `@login` |
| GET, POST | `/register` | `register` | `AuthController@showRegisterForm`, `@register` |
| POST | `/logout` | `logout` | `AuthController@logout` |
| GET | `/keranjang` | `keranjang.index` | `KeranjangController@index` |
| POST | `/keranjang` | `keranjang.store` | `KeranjangController@store` |
| PATCH | `/keranjang/{keranjangItem}` | `keranjang.update` | `KeranjangController@update` |
| DELETE | `/keranjang/{keranjangItem}` | `keranjang.destroy` | `KeranjangController@destroy` |
| GET | `/alamat` | `alamat.index` | `AlamatController@index` |
| GET | `/alamat/tambah` | `alamat.create` | `AlamatController@create` |
| POST | `/alamat` | `alamat.store` | `AlamatController@store` |
| GET | `/alamat/{alamat}/edit` | `alamat.edit` | `AlamatController@edit` |
| PUT | `/alamat/{alamat}` | `alamat.update` | `AlamatController@update` |
| DELETE | `/alamat/{alamat}` | `alamat.destroy` | `AlamatController@destroy` |
| PATCH | `/alamat/{alamat}/utama` | `alamat.utama` | `AlamatController@setUtama` |
| GET, POST | `/checkout` | `checkout.index`, `checkout.store` | `CheckoutController@index`, `@store` |
| GET | `/pesanan` | `pesanan.index` | `PesananController@index` |
| GET | `/pesanan/{pesanan}` | `pesanan.show` | `PesananController@show` |
| POST | `/pesanan/{pesanan}/batal` | `pesanan.batal` | `PesananController@batal` |
| GET | `/admin` | `admin.dashboard` | `Admin\DashboardController@index` |
| GET, POST | `/admin/kategori`, `/admin/kategori/create` | `admin.kategori.*` | `Admin\KategoriController` (resource, tanpa `show`) |
| GET, PUT, DELETE | `/admin/kategori/{kategori}`, `/edit` | `admin.kategori.*` | `Admin\KategoriController@edit`, `@update`, `@destroy` |
| GET, POST | `/admin/produk`, `/admin/produk/create` | `admin.produk.*` | `Admin\ProdukController` (resource, tanpa `show`) |
| GET, PUT, DELETE | `/admin/produk/{produk}`, `/edit` | `admin.produk.*` | `Admin\ProdukController@edit`, `@update`, `@destroy` |
| PATCH | `/admin/produk/{produk}/stok` | `admin.produk.stok` | `Admin\ProdukController@updateStok` |
| GET | `/admin/pesanan` | `admin.pesanan.index` | `Admin\PesananController@index` |
| GET | `/admin/pesanan/{pesanan}` | `admin.pesanan.show` | `Admin\PesananController@show` |
| PATCH | `/admin/pesanan/{pesanan}/pembayaran` | `admin.pesanan.pembayaran` | `Admin\PesananController@updatePembayaran` |
| PATCH | `/admin/pesanan/{pesanan}/status` | `admin.pesanan.status` | `Admin\PesananController@updateStatus` |

## Detail Controller & CRUD

| Controller | Method utama | Keterangan |
|---|---|---|
| `AuthController` | `showLoginForm`, `login`, `showRegisterForm`, `register`, `logout` | Login/registrasi/logout, validasi di private method `validateLogin`/`validateRegister` |
| `KatalogController` | `beranda`, `index`, `show`, `kontak` | Daftar produk, pencarian, filter kategori/organik, urutan, detail produk |
| `KeranjangController` | `index`, `store`, `update`, `destroy` | CRUD keranjang + validasi stok |
| `AlamatController` | `index`, `create`, `store`, `edit`, `update`, `destroy`, `setUtama` | CRUD alamat + pengaturan alamat utama |
| `CheckoutController` | `index`, `store` | Membuat pesanan; `store()` dibantu `validateCheckout`, `ambilKeranjangTerkunci`, `ambilProdukTerkunci`, `siapkanSnapshot`, `simpanItemPesanan`, `generateKodePesanan` |
| `PesananController` | `index`, `show`, `batal` | Riwayat, detail, dan pembatalan pesanan dengan pengembalian stok |
| `Admin\DashboardController` | `index` | Ringkasan produk, kategori, pelanggan, pendapatan, pesanan baru, stok menipis |
| `Admin\KategoriController` | `index`, `create`, `store`, `edit`, `update`, `destroy` | CRUD kategori dengan slug otomatis |
| `Admin\ProdukController` | `index`, `create`, `store`, `edit`, `update`, `updateStok`, `destroy` | CRUD produk, upload foto, quick update stok |
| `Admin\PesananController` | `index`, `show`, `updatePembayaran`, `updateStatus` | Monitoring dan perubahan status pesanan |

## Model & Service

| Model | Helper / method penting |
|---|---|
| `Pengguna` | `isAdmin()`, `isPelanggan()`, `getAuthPassword()`, relasi alamat/keranjang/pesanan |
| `Produk` | scope `aktif()`, `gambar_url` (accessor), `formatStok()`, relasi kategori/keranjang/pesanan_item |
| `KeranjangItem` | `subtotal()` memakai `OrderPricingService::hitungItemSubtotal()` |
| `Pesanan` | `bisaDibatalkan()`, relasi pengguna/alamat/items |
| `Alamat` | `ringkasanAlamat()`, relasi pengguna/pesanan |
| `Kategori`, `PesananItem` | Relasi Eloquent dan cast tipe data |

`App\Services\OrderPricingService` berisi konstanta `GRATIS_ONGKIR_MIN_SUBTOTAL = 150000` dan method statis: `metodePembayaran()`, `jenisPengiriman()`, `jadwalAntar()`, `statusPesanan()`, `statusPembayaran()`, `hitungOngkosKirim()`, `hitungItemSubtotal()`, dan `rupiah()`. Ongkir kurir toko gratis jika subtotal minimal Rp 150.000; `ambil_di_toko` selalu Rp 0.

## Daftar View / Blade

| Folder | File |
|---|---|
| `resources/views/` | `beranda.blade.php`, `katalog/index.blade.php`, `katalog/detail.blade.php`, `kontak.blade.php`, `welcome.blade.php` |
| `resources/views/auth/` | `login.blade.php`, `register.blade.php` |
| `resources/views/pelanggan/` | `keranjang/index.blade.php`, `checkout/index.blade.php`, `alamat/index.blade.php`, `alamat/form.blade.php`, `pesanan/index.blade.php`, `pesanan/show.blade.php` |
| `resources/views/admin/` | `dashboard.blade.php`, `kategori/index.blade.php`, `kategori/form.blade.php`, `produk/index.blade.php`, `produk/form.blade.php`, `pesanan/index.blade.php`, `pesanan/show.blade.php` |
| `resources/views/layouts/` | `app.blade.php` (pelanggan), `admin.blade.php` (admin) |
| `resources/views/partials/` | `alerts.blade.php`, `produk-card.blade.php` |
| `resources/views/errors/` | `404.blade.php` |

Blade memakai directive bawaan (`@extends`, `@section`, `@foreach`, `@if`, `@include`) dan satu directive buatan `@rupiah($nominal)` yang didaftarkan di `app/Providers/AppServiceProvider.php`.

## Aturan Bisnis Penting

- Stok divalidasi sebelum ditambah ke keranjang dan sebelum checkout; jumlah maksimal 999 dengan langkah 0,5.
- Checkout dan pembatalan berjalan di dalam `DB::transaction()` dengan `lockForUpdate()` agar stok tidak race condition.
- Metode pembayaran: COD (`cod`), transfer bank (`transfer_bank`), QRIS (`qris`), dan dompet digital (`ewallet`).
- Jenis pengiriman: kurir toko (`kurir_toko`), ojek online (`ojek_online`), dan ambil di toko (`ambil_di_toko`).
- Jadwal antar: Pagi 07.00-09.00, Siang 11.00-14.00, dan Sore 15.00-18.00.
- Satuan produk: kg, ons, ikat, pack, dan buah; stok boleh pecahan, misalnya 0,5 kg.
- `pesanan_item` menyimpan snapshot nama, satuan, dan harga agar riwayat tidak berubah saat produk diedit.
- Status pesanan: `menunggu` → `dibayar` → `dikemas` → `dikirim` → `selesai`, atau `dibatalkan`.
- Status pembayaran: `belum_dibayar`, `lunas`, `gagal`.
- Pembatalan hanya untuk status `menunggu` dan mengembalikan stok; pesanan `dibatalkan` tidak bisa diaktifkan lagi.
- Produk yang pernah dipesan tidak boleh dihapus, cukup dinonaktifkan; alamat yang dipakai pesanan juga tidak boleh dihapus.
- Foto produk di-upload ke `storage/app/public/produk`; symlink `public/storage` dibuat otomatis oleh entrypoint.

---

## Menjalankan dengan Docker (cara resmi untuk semua anggota)

### Prasyarat

- **Docker Desktop** + **WSL2** di Windows (sudah terverifikasi aktif), atau Docker + Compose plugin di Linux/macOS.
- **Tidak perlu** install PHP, Composer, MySQL, Node, atau npm di laptop. Semua ada di dalam container.
- Pastikan Docker Desktop sudah berjalan (ikon tray berwarna hijau).

### Quickstart — cukup satu perintah

Dari folder project:

```bash
docker compose up -d --build
```

Atau di Windows, jalankan wrapper:

```powershell
.\jalankan-docker.ps1
```

Tunggu sampai container `segarmart_app` berstatus **healthy** (biasanya 1–3 menit saat pertama kali, karena harus mengunduh image dan `composer install`). Cek dengan:

```bash
docker compose ps
```

Buka di browser:

| Layanan | URL | Keterangan |
|---|---|---|
| Aplikasi | http://127.0.0.1:8000 | Beranda SegarMart |
| phpMyAdmin | http://127.0.0.1:8081 | Server `mysql`, user `root`, password **(kosong)** |
| MySQL | `127.0.0.1:3307` | Bisa dari MySQL Workbench / CLI |

### Yang dilakukan otomatis oleh container

File `docker/entrypoint.sh` berjalan setiap kali container `app` start, sehingga **clone baru langsung jalan**:

1. Membuat `.env` dari `.env.example` jika belum ada (`.env` sengaja tidak di-commit).
2. Membuat `APP_KEY` jika masih kosong.
3. Menjalankan `composer install` jika folder `vendor/` belum ada (vendor juga tidak di-commit).
4. Menjalankan `migrate --force` dan `db:seed --force` (seeder aman diulang memakai `updateOrCreate`/`firstOrCreate`).
5. Membuat symlink `public/storage` untuk foto produk yang di-upload.
6. Membersihkan cache konfigurasi & view, lalu menyalakan PHP built-in server (4 worker) memakai router bawaan Laravel.

Jadi anggota **tidak perlu** menjalankan `composer install`, `key:generate`, `migrate`, atau `seed` secara manual.

### Akun demo (dari seeder)

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@segarmart.test` | `password123` |
| Pelanggan | `budi@segarmart.test` | `password123` |

---

## Perintah sehari-hari

| Kebutuhan | Perintah |
|---|---|
| Start project | `docker compose up -d` |
| Rebuild setelah ubah `Dockerfile` | `docker compose up -d --build` |
| Lihat status | `docker compose ps` |
| Lihat log aplikasi | `docker compose logs -f app` |
| Stop (data DB tetap tersimpan) | `docker compose down` |
| **Reset total** (hapus volume DB + seed ulang) | `docker compose down -v` lalu `docker compose up -d --build` |
| Jalankan test | `docker compose exec app php artisan test` |
| Masuk shell container | `docker compose exec app sh` |
| Artisan lain | `docker compose exec app php artisan <perintah>` |

Data MySQL disimpan di named volume `segarmart_mysql_data`, sehingga tetap ada walaupun container dihapus (`down` biasa). Gunakan `-v` hanya jika ingin mengembalikan data ke kondisi awal seeder.

### Wrapper Windows (`jalankan-docker.ps1`)

```powershell
.\jalankan-docker.ps1          # start + rebuild, lalu tampilkan URL
.\jalankan-docker.ps1 -Reset   # hapus volume DB, lalu start dari awal
.\jalankan-docker.ps1 -Test    # start, lalu jalankan test suite
.\jalankan-docker.ps1 -Logs    # ikuti log aplikasi
```

---

## Troubleshooting

**Port 8000 / 8081 / 3307 sudah dipakai program lain.**
Ubah angka sebelum titik di `docker-compose.yml`, misalnya `"8001:8000"`, lalu akses `http://127.0.0.1:8001`. Port di dalam container (setelah titik) jangan diubah.

**`app` tidak pernah healthy / log `SQLSTATE[HY000]`.**
MySQL belum siap. Tunggu beberapa detik, lalu cek `docker compose logs mysql`. Komposisi sudah memakai `depends_on: condition: service_healthy`.

**Foto produk yang di-upload tidak tampil.**
`storage:link` bisa gagal pada bind mount Windows tertentu. Cek log untuk peringatan `[entrypoint] PERINGATAN: storage:link gagal`. Solusinya, aktifkan *Developer Mode* Windows lalu buat symlink dari PowerShell sebagai administrator:

```powershell
New-Item -ItemType SymbolicLink -Path "public\storage" -Target "$PWD\storage\app\public"
```

Produk bawaan seeder memakai gambar dari `public/template`, jadi tampilan tetap normal tanpa symlink ini.

**`composer install` gagal / lambat.**
Perlu koneksi internet saat pertama kali. Jika gagal, hapus folder `vendor` (atau biarkan kosong) lalu ulangi `docker compose up -d --build`.

**Perubahan kode tidak muncul.**
Bind mount `.:/var/www` sudah aktif — cukup refresh browser. Jika ada perubahan `config/`, `.env`, atau composer, jalankan `docker compose restart app`.

**Kenapa server memakai `php -S`, bukan `php artisan serve`?**
Laravel 13 hanya meneruskan sebagian env var ke proses server anak saat `artisan serve` (lihat `ServeCommand::$passthroughVariables`), sehingga `DB_HOST=mysql` dari Compose tidak sampai dan aplikasi mencoba koneksi ke `127.0.0.1`. Compose menjalankan `php -S` langsung dengan router bawaan Laravel agar semua env var terwarisi. `PHP_CLI_SERVER_WORKERS=4` mencegah healthcheck mengantri di server single-threaded.

**Error execution policy saat menjalankan `.ps1`.**
Jalankan dengan:

```powershell
powershell -ExecutionPolicy Bypass -File .\jalankan-docker.ps1
```

---

## Menjalankan tanpa Docker (XAMPP — opsional)

1. Pastikan MySQL/MariaDB berjalan, database `toko_buah_sayur` sudah dibuat (bisa impor `database/schema.sql`).
2. Sesuaikan `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD` di `.env`.
3. Pastikan PHP ≥ 8.4.1 dengan ekstensi `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `intl`, `bcmath` aktif.
4. Jalankan `composer install`, `php artisan key:generate`, `php artisan migrate --seed --force`, `php artisan storage:link`, lalu `php artisan serve`.

Catatan: build Vite/npm **tidak diperlukan** — seluruh view memakai aset statis di `public/template`. `@vite` hanya ada di `welcome.blade.php` yang tidak terhubung ke route mana pun.

---

## Testing

| File | Yang diuji |
|---|---|
| `tests/Unit/OrderPricingServiceTest.php` | Ongkir berbagai jenis, subtotal item, format rupiah |
| `tests/Unit/ModelBehaviorTest.php` | Peran pengguna, accessor password, `bisaDibatalkan()`, `formatStok()`, `gambar_url`, `ringkasanAlamat()` |
| `tests/Feature/PublicAndAccessControlTest.php` | Halaman publik, redirect guest, pembatasan peran (403) |
| `tests/Feature/BladeRenderingTest.php` | Seluruh view pelanggan dan admin dapat dirender tanpa error |
| `tests/Integration/EcommerceDatabaseTest.php` | Alur lengkap: keranjang → checkout → stok berkurang → batal → stok kembali |

Konfigurasi test ada di `phpunit.xml` dan memakai SQLite in-memory, sehingga tidak mengganggu database Docker. Jalankan di dalam container:

```bash
docker compose exec app php artisan test
```

Atau lewat wrapper Windows: `.\jalankan-docker.ps1 -Test`.

## Git Lokal & Berbagi ke Teman

- Repository sudah diinisialisasi secara lokal dengan commit awal `68982fe`.
- **Belum ada remote dan tidak ada push.** Bagikan folder proyek langsung, atau tambahkan remote sendiri jika ingin kolaborasi lewat Git.
- `.env`, `vendor/`, `node_modules/`, dan `public/build/` sengaja tidak di-commit (lihat `.gitignore`). `.env.example` tetap di-commit sebagai contoh.
- Setelah menerima folder, jalankan `docker compose up -d --build`. Entrypoint akan membuat `.env`, generate `APP_KEY`, menjalankan `composer install`, migrasi, dan seeder otomatis.
- Cek status dengan `docker compose ps`, lalu buka http://127.0.0.1:8000.

---

## Catatan untuk anggota tim

- Jangan commit `.env`, `vendor/`, `node_modules/`, atau `public/build/` (sudah ada di `.gitignore`).
- Setelah `git pull`, cukup jalankan ulang `docker compose up -d --build`; entrypoint akan menyesuaikan dependency & migrasi otomatis.
- Jika ingin mengubah jumlah data contoh, edit `database/seeders/DatabaseSeeder.php`, lalu `docker compose down -v && docker compose up -d --build`.
