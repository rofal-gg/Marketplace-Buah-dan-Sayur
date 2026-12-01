# SegarMart — Sistem Informasi Toko Buah & Sayur Segar

Aplikasi e-commerce berbasis **Laravel 13**, **Bootstrap 5**, dan template **Fruitables** (Kelompok 13).

## Fitur Utama

- **Guest:** beranda, katalog dengan pencarian & filter (kategori, organik, urutan), detail produk, registrasi, login.
- **Pelanggan:** keranjang, manajemen alamat (CRUD + alamat utama), checkout transaksional (pembayaran & jadwal pengiriman), riwayat/detail pesanan, pembatalan pesanan `menunggu`.
- **Admin:** dashboard, CRUD kategori & produk (upload foto, stok, status aktif/organik), daftar pesanan, update status pembayaran & pengiriman (stok dikembalikan saat batal).

## Arsitektur Database (7 tabel)

`pengguna`, `alamat`, `kategori`, `produk`, `keranjang_item`, `pesanan`, `pesanan_item`.
Skema SQL mentah tersedia di `database/schema.sql` (opsional — migrasi Laravel sudah mencakup semua tabel).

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

## Catatan untuk anggota tim

- Jangan commit `.env`, `vendor/`, `node_modules/`, atau `public/build/` (sudah ada di `.gitignore`).
- Setelah `git pull`, cukup jalankan ulang `docker compose up -d --build`; entrypoint akan menyesuaikan dependency & migrasi otomatis.
- Jika ingin mengubah jumlah data contoh, edit `database/seeders/DatabaseSeeder.php`, lalu `docker compose down -v && docker compose up -d --build`.
