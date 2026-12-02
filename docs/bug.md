# Laporan Bug — SegarMart

Tanggal analisis: 2 Desember 2026
Lingkungan: Laravel (PHP 8.4) + MySQL, aplikasi berjalan melalui Docker di `http://localhost:8000`
Akun uji: `admin@segarmart.test` / `password123` (Admin), `budi@segarmart.test` / `password123` (Pelanggan)
Metode: pembacaan kode, inspeksi skema/migrasi, dan pengujian visual langsung dengan Playwright MCP (desktop 1280×632 dan mobile 390px).

> **Catatan penting:** dokumen ini **hanya mencatat temuan dan rekomendasi**. Belum ada kode aplikasi yang diubah. PHP/Composer tidak terpasang di host; perintah Artisan dijalankan melalui `docker exec segarmart_app ...`.

## Ringkasan

| ID | Area | Gejala singkat | Tingkat | Status |
|----|------|----------------|---------|--------|
| BUG-01 | Katalog / Riwayat Pesanan | Pagination bertumpuk vertikal, label mentah `pagination.previous`, teks "Showing ... results" | Sedang | Belum diperbaiki |
| BUG-02 | Pembayaran | Status hanya divalidasi admin; tidak ada form bayar pelanggan dan tidak ada kode unik | Tinggi | Belum diperbaiki |
| BUG-03 | Admin Produk | Kolom Aksi terlalu sempit; tombol edit & hapus bertumpuk | Sedang | Belum diperbaiki |
| BUG-04 | Admin Produk | Stok hanya tersimpan lewat tombol simpan; tombol tersebut seharusnya tidak ada | Sedang | Belum diperbaiki |
| BUG-05 | Keranjang | Jumlah barang baru tersimpan setelah klik `Update`; tidak auto-update | Sedang | Belum diperbaiki |
| BUG-06 | Quantity (detail & keranjang) | Stepper `+`/`-` mengabaikan `step`, `min`, `max` stok | Sedang | Belum diperbaiki (baru) |
| BUG-07 | Admin Pesanan | Status `dibayar` bisa diset admin tanpa pembayaran | Tinggi | Belum diperbaiki (baru) |
| BUG-08 | Pembayaran | Teks metode bayar masih menyebut konfirmasi admin | Rendah | Belum diperbaiki (baru) |
| BUG-09 | Admin Pesanan | Dropdown status butuh tombol "Simpan" (padahal cukup pilih) | Sedang | Belum diperbaiki (audit) |
| BUG-10 | Alamat | "Alamat utama" punya dua kontrol, keduanya butuh klik simpan | Sedang | Belum diperbaiki (audit) |
| BUG-11 | Admin Produk | Toggle organik/aktif baru tersimpan setelah "Simpan Produk" | Rendah | Belum diperbaiki (audit) |
| BUG-12 | Filter admin | Filter produk/pesanan butuh tombol, tidak seperti filter katalog | Rendah | Belum diperbaiki (audit) |
| BUG-13 | Alamat | Checkbox "utama" tidak bisa dimatikan saat edit | Tinggi | Belum diperbaiki (audit) |
| BUG-14 | Pesanan | Status vs pembayaran tidak konsisten; transisi status bebas | Tinggi | Belum diperbaiki (audit) |
| BUG-15 | Stok | Stok dipotong saat checkout tanpa TTL; edit+batal bisa double-count | Tinggi | Belum diperbaiki (audit) |
| BUG-16 | Checkout | Harga bisa berubah antara halaman tampil dan submit | Sedang | Belum diperbaiki (audit) |
| BUG-17 | Keranjang | Pecahan di luar `step=0.5` diterima (mis. `0,7`) | Rendah | Belum diperbaiki (audit) |
| BUG-18 | Pesanan | Flash "berhasil" walau aksi dibatalkan transaksinya | Rendah | Belum diperbaiki (audit) |
| BUG-19 | Keranjang | Tambah item bersamaan bisa 500 (read-then-write) | Rendah | Belum diperbaiki (audit) |
| BUG-20 | Beranda (carousel) | Tombol panah `→ ←` berhadapan; seharusnya `← →` | Sedang | Belum diperbaiki (audit) |
| BUG-21 | Layout aplikasi | Tombol icon-only tanpa `aria-label` (navbar & pencarian) | Rendah | Belum diperbaiki (audit) |
| BUG-22 | Layout aplikasi | 6 link placeholder `href="#"` di footer/dropdown | Rendah | Belum diperbaiki (audit) |
| BUG-23 | Beranda (carousel) | Dot indikator carousel tak terlihat (span 0×0, tanpa warna) | Sedang | Belum diperbaiki (audit) |
| BUG-24 | Kartu produk | Label kategori putih di atas oranye (kontras ±1,8:1), tidak konsisten | Sedang | Belum diperbaiki (audit) |
| BUG-25 | Pencarian | Tombol "Cari" menimpa teks yang diketik pada input | Sedang | Belum diperbaiki (audit) |
| BUG-26 | Admin dashboard | Utility `fw-semibold` & `bg-opacity-10` tidak ada di Bootstrap bundle | Rendah | Belum diperbaiki (audit) |
| BUG-27 | Kartu produk / checkout | Tombol disabled tetap hijau terang (`text-primary !important`) | Rendah | Belum diperbaiki (audit) |

---

## BUG-01 — Tampilan pagination katalog rusak

**Halaman/route:** `GET /katalog` (juga `GET /pesanan` yang memakai layout yang sama)

**Gejala (terverifikasi langsung):**
- Desktop 1280px: `<ul class="pagination">` memiliki `display: inline-block`, menghasilkan blok **45×165px** — tombol `‹ 1 2 ›` tersusun vertikal, bukan horizontal.
- Mobile 390px: tombol tampil sebagai teks mentah **`pagination.previous`** dan **`pagination.next`**.
- Teks bawaan Laravel tetap Inggris: **"Showing 1 to 9 of 12 results"**, sehingga berdampingan dengan teks lokal "Menampilkan 12 produk aktif".
- Atribut `aria-label` juga berisi kode mentah: `aria-label="pagination.previous"` / `pagination.next`.

**Bukti pengukuran (Playwright, 2 Des 2026):**
- `getComputedStyle(document.querySelector('.pagination')).display === 'inline-block'`.
- Dua elemen `.pagination` dirender (versi mobile `d-sm-none` dan versi desktop); keduanya tersusun vertikal.
- `nav.d-flex` bersisa lebar 225px dan rata kanan di dalam container 831px.

**Penyebab:**
1. `public/template/css/style.css:455-457` mendefinisikan `.pagination { display: inline-block; }` dan menimpa `.pagination { display: flex; }` dari Bootstrap.
2. `style.css:459-474` memakai selector `.pagination a` (bukan `.page-link`), sehingga border/padding bertabrakan dengan gaya Bootstrap Five.
3. `.env:7-8` memakai `APP_LOCALE=id` dan `APP_FALLBACK_LOCALE=id`, tetapi direktori `lang/` **tidak ada**, sehingga `@lang` jatuh ke key mentah.
4. `app/Providers/AppServiceProvider.php:23` memakai `Paginator::useBootstrapFive()`, jadi view bergantung pada flex Bootstrap yang ditimpa poin 1.

**File terkait:**
- `public/template/css/style.css:455-474`
- `public/template/css/custom.css` (dimuat setelah `style.css` — `resources/views/layouts/app.blade.php:28-29`)
- `resources/views/katalog/index.blade.php:128-134`
- `resources/views/pelanggan/pesanan/index.blade.php:70`
- `app/Providers/AppServiceProvider.php:23`
- `lang/` (belum ada)
- Catatan: `resources/views/layouts/admin.blade.php:15-16` **tidak** memuat `style.css`, jadi pagination admin tidak terdampak.

**Rekomendasi (belum dilakukan):**
- Hapus override `.pagination` dan aturan `.pagination a*` dari `style.css`, atau tambahkan di `custom.css`: `.pagination { display: flex; flex-wrap: wrap; gap: .35rem; }`.
- Tambah `lang/id/pagination.php` (`previous` → "Sebelumnya", `next` → "Berikutnya") dan `lang/id.json` untuk "Showing", "to", "of", "results" — atau sederhanakan dengan menyembunyikan teks "Showing ..." dan memakai teks lokal yang sudah ada.
- Uji ulang desktop dan mobile 390px pada `/katalog` dan `/pesanan`.

---

## BUG-02 — Validasi pembayaran masih dilakukan admin; form bayar pelanggan tidak ada

**Halaman/route:** `GET /admin/pesanan/{pesanan}` dan `GET /pesanan/{pesanan}`

**Gejala (terverifikasi langsung):**
- Halaman admin masih menampilkan kartu **"Perbarui Status Pembayaran"** dengan `<select>` dan tombol "Simpan Status Pembayaran" (`admin/pesanan/show.blade.php:98-127`).
- Halaman detail pesanan pelanggan hanya menampilkan ringkasan + tombol batal; **tidak ada form pembayaran** (`pelanggan/pesanan/show.blade.php:91-135`).
- Tidak ada `kode_unik` / token pembayaran di tabel `pesanan`.
- Dua pesanan uji di database sudah berstatus `Lunas` karena diubah admin — bukan karena pelanggan membayar.

**Keputusan perilaku (sesuai klarifikasi):**
- **Kode unik dibuat sekali saat checkout dan tetap** selama pesanan tersebut; membuka/mem-request halaman pembayaran berulang kali **tidak boleh** menghasilkan kode baru.
- Skenario "user request 5 kali dengan kode unik berbeda, lalu membayar dengan kode request ke-5" adalah **bug yang dicegah**, bukan perilaku yang diinginkan — kode lama/berbeda harus ditolak.
- Pelanggan melakukan validasi sendiri lewat form pembayaran; **admin tidak lagi menjadi pihak yang memvalidasi**.
- Spam/double-submit tombol konfirmasi hanya boleh memproses **satu** request (dedupe).

**Kondisi saat ini:**
- Checkout selalu membuat pesanan dengan `status_pembayaran = 'belum_dibayar'` (`app/Http/Controllers/CheckoutController.php:88-102`, baris 94) dan `status = 'menunggu'`.
- `Pesanan::create()` belum menyimpan kode unik (`app/Models/Pesanan.php:16-30`).
- Tabel `pesanan` belum punya kolom kode unik/token (`database/migrations/2026_01_01_000006_create_pesanan_table.php:11-27`, `database/schema.sql` bagian `CREATE TABLE pesanan`).
- Status tersedia: `belum_dibayar`, `lunas`, `gagal` (`app/Services/OrderPricingService.php:77-84`).
- Route admin `PATCH /admin/pesanan/{pesanan}/pembayaran` → `Admin\PesananController::updatePembayaran` (`routes/web.php:69`, `app/Http/Controllers/Admin/PesananController.php:72-102`).
- `PesananController` pelanggan hanya punya `index`, `show`, `batal` (`routes/web.php:51-53`).

**Rekomendasi (belum dilakukan):**
- Migrasi baru: tambah `kode_unik` (string, unique/terindeks) pada tabel `pesanan`; sinkronkan `database/schema.sql` dan `$fillable` model `Pesanan`.
- Generate `kode_unik` **di `CheckoutController::store`** di dalam transaksi yang sama dengan pembuatan pesanan; **jangan** mengubah `total_bayar` (kolom `INT`, lihat catatan di bawah). Tampilkan kode tersebut di halaman detail/pembayaran pelanggan.
- Route pelanggan baru: `GET /pesanan/{pesanan}/pembayaran` (tampilkan form + kode unik) dan `POST /pesanan/{pesanan}/pembayaran` (konfirmasi).
- Validasi server saat konfirmasi: kepemilikan (`pengguna_id === Auth::id()`), status masih `belum_dibayar`, kode unik yang dikirim **sama persis** dengan yang tersimpan, status pesanan bukan `dibatalkan`; gunakan `DB::transaction` + `lockForUpdate`.
- Dedupe: setelah sukses set `status_pembayaran = 'lunas'`, `status = 'dibayar'` (bila masih `menunggu`), `dibayar_pada = now()`; submit berikutnya yang melihat status `lunas` diabaikan (bukan error membingungkan). Nonaktifkan tombol setelah submit di sisi klien.
- Hapus form pembayaran admin (route `admin.pesanan.pembayaran`, method `updatePembayaran`, kartu di view); admin hanya menampilkan status.
- Perbarui teks instruksi yang masih menyebut konfirmasi admin (lihat BUG-08).

**File terkait:**
- `app/Http/Controllers/CheckoutController.php:88-102, 222-229`
- `app/Http/Controllers/PesananController.php:29-59`
- `app/Http/Controllers/Admin/PesananController.php:72-102`
- `app/Models/Pesanan.php:16-30`
- `resources/views/pelanggan/pesanan/show.blade.php:91-135`
- `resources/views/admin/pesanan/show.blade.php:98-127`
- `routes/web.php:51-53, 67-70`
- `database/migrations/2026_01_01_000006_create_pesanan_table.php`
- `database/schema.sql`
- `tests/Feature/BladeRenderingTest.php:223`

> Catatan implementasi: `total_bayar` bertipe `INT` (`Pesanan.php:39`), jadi kode unik **tidak boleh** ditambahkan sebagai pecahan rupiah ke total; simpan sebagai kolom tersendiri dan tampilkan terpisah.

---

## BUG-03 — Kolom Aksi admin produk bertumpuk dan terpotong

**Halaman/route:** `GET /admin/produk`

**Gejala (terverifikasi langsung):**
- Sel Aksi berukuran **93×77px**; tombol edit berada di `y=190,7` sedangkan tombol hapus turun ke `y=221` — bertumpuk vertikal dan tampak melewati batas baris.
- Collapse terjadi karena lebar sel hanya ~93px sementara tombol `33px + margin 4px + 30px` ≈ 67px ditambah padding kanan 16px.

**Penyebab:**
- `resources/views/admin/produk/index.blade.php:42, 87-99` menaruh `<a>` dan `<form class="d-inline">` di dalam `<td class="pe-3 text-end">` tanpa container flex, tanpa `text-nowrap`, dan tanpa lebar minimum.

**File terkait:** `resources/views/admin/produk/index.blade.php:42, 87-99`
**Perbandingan:** `admin/kategori/index.blade.php:34-46` tidak bermasalah (sel 281px, kedua tombol sejajar di `y` yang sama) — pola ini bisa dipakai sebagai referensi, meski tetap lebih baik dibungkus flex.

**Rekomendasi (belum dilakukan):**
- Bungkus kedua tombol dengan `<div class="d-flex justify-content-end gap-2 flex-nowrap">`.
- Tambah `text-nowrap` dan lebar minimum (mis. `style="width: 120px;"`) pada `<th>`/`<td>` Aksi.
- Uji ulang desktop dan layar kecil.

---

## BUG-04 — Stok tidak auto-save; tombol simpan seharusnya tidak ada

**Halaman/route:** `GET /admin/produk`

**Gejala (terverifikasi langsung):**
- Setiap baris memiliki input stok + tombol ikon disket (`title="Simpan Stok"`).
- Tidak ditemukan listener `change` / `requestSubmit()` di halaman; perubahan hanya tersimpan jika tombol ditekan.

**Kondisi saat ini:**
- Form per baris: `resources/views/admin/produk/index.blade.php:69-78`; tombol simpan di baris 75-77.
- Endpoint `PATCH /admin/produk/{produk}/stok` sudah ada (`routes/web.php:65`) dan validasinya di `app/Http/Controllers/Admin/ProdukController.php:97-110`.
- `resources/views/layouts/admin.blade.php:117` menyediakan `@stack('scripts')`, jadi bisa langsung dipakai.

**Rekomendasi (belum dilakukan):**
- Hapus tombol simpan per baris.
- Tambah `@push('scripts')` yang menjalankan `form.requestSubmit()` saat input stok berubah (`change`, atau `input` dengan debounce), dengan guard agar tidak terkirim ganda saat request masih berjalan.
- Pertahankan validasi server (`numeric|min:0|max:999999`). Pertimbangkan respons JSON bila memakai `fetch` agar halaman tidak reload dan posisi scroll/filter tetap terjaga.
- Uji: ubah stok → reload → nilai tersimpan.

---

## BUG-05 — Jumlah barang di keranjang tidak auto-update

**Halaman/route:** `GET /keranjang`

**Gejala:**
- Tombol `+`/`-` hanya mengubah angka pada input; subtotal dan total tidak berubah.
- Perubahan baru tersimpan setelah menekan tombol `Update`.
- Saat pengujian Playwright keranjang dalam keadaan kosong, sehingga pembuktian bersumber dari kode; perilaku stepper juga dibahas di BUG-06.

**Kondisi saat ini:**
- Form per baris + tombol `Update`: `resources/views/pelanggan/keranjang/index.blade.php:70-91` (input baris 79, tombol 88-90).
- `public/template/js/main.js:135-148` mengubah `value` input tetapi tidak memicu event `change` dan tidak mensubmit.
- `app/Http/Controllers/KeranjangController.php:75-99` (update) dan `124-133` (validasi `min:0.5`).
- `routes/web.php:37`; `@stack('scripts')` tersedia di `resources/views/layouts/app.blade.php:270`.

**Rekomendasi (belum dilakukan):**
- Hapus tombol `Update`.
- Tambah listener `change` pada input jumlah untuk mengirim form otomatis (debounce + guard request ganda), lalu perbarui subtotal/total tanpa reload penuh bila memungkinkan.
- Ubah `main.js` agar tombol `+`/`-` memicu event `change` setelah mengubah nilai (lihat BUG-06).
- Uji: ubah jumlah → reload → subtotal/total berubah dan nilai tersimpan; jumlah di atas stok ditolak dengan pesan jelas.

---

## BUG-06 — Stepper quantity mengabaikan `step`, `min`, dan `max` stok (baru)

**Halaman/route:** `GET /keranjang`, `GET /produk/{produk}`

**Gejala / bukti kode:**
- `public/template/js/main.js:135-148`: `btn-plus` selalu `parseFloat(oldValue) + 1`, `btn-minus` selalu `-1` lalu mengclamp ke `0`.
- `resources/views/pelanggan/keranjang/index.blade.php:79`: `step="0.5" min="0.5" max="{{ stok }}"` — menekan `+` dari `0,5` menghasilkan `1,5`, bukan `1,0`; menekan `-` dari `0,5` menghasilkan `0`, yang ditolak server.
- `resources/views/katalog/detail.blade.php:74`: `step="0.5" min="1" max=stok` — `min="1"` bertentangan dengan validasi server `min:0.5` (`KeranjangController.php:112-122` dan `124-133`).
- `main.js` tidak membaca atribut `max`, sehingga jumlah bisa melebihi stok dan ditolak saat submit.
- `resources/views/partials/produk-card.blade.php:42` selalu mengirim `jumlah=1`, yang bisa melebihi stok pecahan (mis. sisa `0,5`).

**Dampak:** dengan auto-save (BUG-05), setiap klik stepper yang menghasilkan nilai invalid akan langsung memicu request yang ditolak — pengguna melihat error berulang.

**Rekomendasi (belum dilakukan):**
- Stepper membaca `step`, `min`, `max` dari input; gunakan `step` sebagai inkremen; clamp ke `[min, max]` dan bulatkan sesuai `step`.
- Samakan `min` di detail dengan aturan server (`0.5`) atau samakan validasi server ke `1` — pilih satu konvensi.
- Kirim `change` setelah perubahan nilai.
- Uji kasus: stok `0,5`, stok ganjil, klik `-` di batas bawah, klik `+` di batas stok.

---

## BUG-07 — Admin bisa menandai pesanan "Dibayar" tanpa pembayaran (baru)

**Halaman/route:** `GET /admin/pesanan/{pesanan}`

**Gejala / bukti kode:**
- `app/Http/Controllers/Admin/PesananController.php:104-146` (`updateStatus`) menerima **semua** key dari `OrderPricingService::statusPesanan()`:65-75, termasuk `dibayar`.
- Baris `134-142`: bila status diubah ke `dibayar` dan `dibayar_pada` masih kosong, sistem mengisi `dibayar_pada = now()` — padahal `status_pembayaran` bisa tetap `belum_dibayar`.
- Formnya tersedia di `resources/views/admin/pesanan/show.blade.php:129-157`.

**Dampak:**
- Status pesanan `dibayar` tetapi pembayaran `belum_dibayar` — data tidak konsisten.
- Admin tetap bisa "memvalidasi" pembayaran lewat jalur ini, sehingga penghapusan form di BUG-02 tidak cukup.
- `Admin\DashboardController.php:21-23` menghitung pendapatan hanya dari `status_pembayaran = 'lunas'`, jadi pesanan yang ditandai `dibayar` lewat jalur ini tidak masuk laporan.

**Rekomendasi (belum dilakukan):**
- Setelah BUG-02 diterapkan, status `dibayar` harus menjadi **turunan otomatis** dari `status_pembayaran = 'lunas'`, bukan opsi pilihan admin.
- Batasi pilihan admin pasca-pembayaran ke `dikemas`, `dikirim`, `selesai`, `dibatalkan`; tolak transisi `dibayar` manual.
- Tambah guard: status lanjutan hanya boleh jika `status_pembayaran === 'lunas'`.
- Uji: admin mencoba set `dibayar` pada pesanan belum dibayar → ditolak.

---

## BUG-08 — Instruksi metode pembayaran masih menyebut konfirmasi admin (baru)

**Bukti kode:** `app/Services/OrderPricingService.php:14` — deskripsi `transfer_bank`: "Transfer ke rekening resmi SegarMart dan **konfirmasi oleh admin**."

**Dampak:** Bertentangan dengan alur baru pada BUG-02 (pelanggan mengonfirmasi sendiri lewat form); menyesatkan pengguna.

**Rekomendasi (belum dilakukan):** Ubah menjadi misalnya "Transfer ke rekening resmi SegarMart, lalu masukkan kode unik pesanan pada halaman pembayaran untuk mengonfirmasi." Perbarui juga teks serupa di view bila ada.

---

## Audit lanjutan — fitur yang seharusnya otomatis & logika yang berjalan tidak seharusnya

Audit lanjutan dilakukan setelah BUG-01..08 dengan dua fokus: (A) kontrol manual yang seharusnya auto-save seperti stok/keranjang, dan (B) logika yang berjalan tidak seharusnya. Semua temuan diverifikasi terhadap kode sumber; label Tingkat dipakai untuk menentukan prioritas perbaikan.

### A. Kontrol manual yang seharusnya otomatis

**BUG-09 — Dropdown status admin masih memerlukan tombol "Simpan" (Sedang)**

- Bukti: `resources/views/admin/pesanan/show.blade.php:110-125` ("Simpan Status Pembayaran") dan `:137-152` ("Simpan Status Pesanan"). Kedua `<select>` hanya mengubah tampilan sampai tombol ditekan.
- Dampak: inkonsisten dengan pola auto-submit yang sudah dipakai katalog (`katalog/index.blade.php:43,52`); efek samping seperti pengembalian stok juga baru terjadi setelah klik.
- Catatan: akan hilang dengan sendirinya bila BUG-02 (form pembayaran admin dihapus) dan BUG-07 (status `dibayar` jadi turunan otomatis) dikerjakan. Sisa status `dikemas`/`dikirim`/`selesai` sebaiknya langsung diterapkan saat pilihan berubah, dengan konfirmasi untuk transisi berisiko.
- Endpoint: `routes/web.php:69-70` → `Admin\PesananController::updatePembayaran` / `updateStatus`.

**BUG-10 — "Alamat utama" memiliki dua kontrol dan keduanya manual (Sedang)**

- Bukti: checkbox `alamat_utama` di `resources/views/pelanggan/alamat/form.blade.php:91-99` baru tersimpan lewat "Simpan Alamat" (`:102-104`); tombol terpisah "Jadikan Alamat Utama" di `resources/views/pelanggan/alamat/index.blade.php:70-80`.
- Dampak: dua jalur menulis kolom yang sama (`AlamatController::update:70-90` dan `::setUtama:118-128`), membingungkan pengguna dan menyulitkan konsistensi data.
- Rekomendasi: pertahankan satu kontrol (tombol "Jadikan Utama" pada kartu alamat, yang sudah langsung diterapkan), hapus checkbox dari form edit, atau jadikan checkbox itu auto-save terpisah dari form alamat.

**BUG-11 — Toggle `organik`/`aktif` baru tersimpan setelah "Simpan Produk" (Rendah)**

- Bukti: `resources/views/admin/produk/form.blade.php:82-100` menggabungkan dua switch dengan seluruh form; di daftar produk `admin/produk/index.blade.php:80-86` status hanya berupa badge read-only.
- Dampak: tidak ada cara cepat mengaktifkan/menonaktifkan produk; perubahan kecil menunggu submit form besar.
- Rekomendasi: tambah toggle cepat per baris yang langsung menyimpan (endpoints baru atau reuse `admin.produk.update`), dengan konfirmasi bila menonaktifkan produk yang masih di keranjang.

**BUG-12 — Filter admin memakai tombol, filter katalog auto-submit (Rendah)**

- Bukti: `resources/views/admin/produk/index.blade.php:8-24` dan `admin/pesanan/index.blade.php:9-32` memakai tombol "Filter"; sementara `katalog/index.blade.php:42-43,52` memakai `onchange="this.form.submit()"`.
- Dampak: inkonsistensi pengalaman antarhalaman, bukan kehilangan data.
- Rekomendasi: samakan perilaku (auto-submit pada `change` untuk `<select>`, tetap tombol untuk input teks bila diperlukan).

### B. Logika yang berjalan tidak seharusnya

**BUG-13 — Checkbox "alamat utama" tidak bisa dimatikan saat edit (Tinggi)**

- Bukti: `app/Http/Controllers/AlamatController.php:74,84`:
  `$jadikanUtama = $request->boolean('alamat_utama');` lalu `'alamat_utama' => $jadikanUtama || $alamat->alamat_utama`.
- Alur: alamat A sedang utama → buka edit → matikan checkbox → simpan → karena nilai model lama masih `true`, hasilnya tetap `true`. Checkbox tampak bekerja tetapi tidak ada efek.
- Dampak: pengguna tidak bisa menurunkan status utama lewat form; satu-satunya jalur yang benar adalah tombol "Jadikan Alamat Utama" pada alamat lain.
- Rekomendasi: gunakan nilai request secara eksplisit; bila tidak ada alamat utama tersisa, pilih pengganti secara deterministik di dalam transaksi yang sama (mirip `destroy:100-112`).

**BUG-14 — Status pesanan dan pembayaran tidak konsisten; transisi status bebas (Tinggi)**

- Bukti:
  - `app/Http/Controllers/Admin/PesananController.php:104-146`: semua opsi `OrderPricingService::statusPesanan():65-75` diterima, termasuk `dibayar`; `lunas → gagal/belum_dibayar` tidak mengubah `status` dari `dibayar` dan tidak mengosongkan `dibayar_pada`.
  - Pembatalan admin (`Admin\PesananController.php:130-143`) mengembalikan stok tetapi **tidak** menyetel `status_pembayaran = 'gagal'`; pembatalan pelanggan sudah benar (`PesananController.php:83-91`).
  - UI `resources/views/admin/pesanan/show.blade.php:141-147` menampilkan semua opsi tanpa aturan transisi (`menunggu → selesai` dll. diperbolehkan).
- Dampak: pesanan bisa berstatus "Dibayar" tapi pembayaran "Belum Dibayar", atau "Dibatalkan" tapi tetap "Lunas"; pendapatan dashboard (`Admin\DashboardController.php:21-23`) menjadi tidak akurat.
- Rekomendasi: satu fungsi transisi status dengan matriks yang valid + invarian (`dibayar/dikemas/dikirim/selesai ⇒ lunas`, `dibatalkan ⇒ gagal`, `menunggu ⇒ belum_dibayar`), `lockForUpdate`, dan efek stok/pembayaran dilakukan di tempat yang sama. Terkait BUG-07.

**BUG-15 — Stok dipotong saat checkout tanpa TTL; edit stok + pembatalan bisa double-count (Tinggi)**

- Bukti:
  - `app/Http/Controllers/CheckoutController.php:88-102` membuat pesanan `belum_dibayar` dan `:217-219` langsung mengurangi stok; tidak ada batas waktu pembayaran/expiry.
  - `app/Http/Controllers/Admin/ProdukController.php:97-110` (dan `:80-95`) menimpa stok dengan nilai absolut; pengembalian stok di `PesananController.php:97-114` dan `Admin\PesananController.php:148-165` menambah ke nilai saat ini.
  - Skema tidak punya constraint `stok >= 0` (`database/schema.sql:51`, migrasi produk `:18`).
- Alur contoh: stok 10 → checkout unpaid memotong 8 (sisa 2) → admin menyetel stok 5 → pesanan dibatalkan menambah 8 → stok jadi 13, padahal barang fisik 10.
- Dampak: stok "mati" pada pesanan yang tidak dibayar, pembatalan bisa menambah stok berlebih, pembelian berikutnya gagal di checkout (`CheckoutController.php:182-186`).
- Rekomendasi: reservasi stok dengan TTL atau potong saat konfirmasi pembayaran; catat mutasi stok (adjustment/penjualan/pembatalan) dengan referensi pesanan; tambahkan constraint DB `CHECK (stok >= 0)`; validasi penyesuaian admin terhadap jumlah yang masih dipesan.

**BUG-16 — Harga bisa berubah antara halaman checkout dan submit (Sedang)**

- Bukti: `app/Http/Controllers/CheckoutController.php:40-43` menghitung subtotal dari `produk->harga` saat GET, `:75-86` menghitung ulang dari harga terbaru saat POST; `app/Models/KeranjangItem.php:38-45` juga memakai harga produk langsung. Tampilan di `resources/views/pelanggan/checkout/index.blade.php:191,200,224-234` memperlihatkan angka lama.
- Dampak: admin mengubah harga di antara GET dan POST → total yang dibayar pelanggan berubah tanpa pemberitahuan. Snapshot di `PesananItem` (`CheckoutController.php:207-215`) sudah benar, hanya halaman checkout yang belum.
- Rekomendasi: simpan snapshot harga di keranjang atau deteksi perubahan saat submit dan minta konfirmasi ulang sebelum membuat pesanan.

**BUG-17 — Validasi jumlah tidak menegakkan kelipatan `step` (Rendah)**

- Bukti: `app/Http/Controllers/KeranjangController.php:112-132` hanya memakai `numeric|min:0.5|max:999`, sehingga `0,7` diterima, padahal UI memakai `step="0.5"` (`resources/views/pelanggan/keranjang/index.blade.php:79`, `resources/views/katalog/detail.blade.php:74`). Kolom `DECIMAL(10,2)` (`database/migrations/2026_01_01_000005_create_keranjang_item_table.php:12`) menyimpan `0,70` dan subtotal dihitung dari nilai yang sudah dibulatkan.
- Dampak: jumlah tidak mengikuti aturan yang ditampilkan ke pengguna; ada pembulatan kecil pada perhitungan.
- Catatan koreksi: string kosong `''` **bukan** bug — middleware bawaan Laravel `ConvertEmptyStringsToNull` (`vendor/laravel/framework/src/Illuminate/Foundation/Configuration/Middleware.php:523-524`) mengubahnya menjadi `null`, sehingga `?? 1` di `KeranjangController.php:47` bekerja sebagaimana mestinya. Dicatat agar tidak dianggap temuan.
- Rekomendasi: validasi kelipatan `0,5` bila itu memang aturan bisnis; samakan dengan BUG-06.

**BUG-18 — Flash "berhasil" walau aksi tidak terjadi (Rendah)**

- Bukti: `app/Http/Controllers/PesananController.php:71-94`: pengecekan ulang di dalam transaksi bisa `return` (`:77-79`) tetapi flash "Pesanan berhasil dibatalkan" tetap dikirim (`:94`). Pola sama di `Admin\PesananController.php:120-145` (`:126-128` → `:145`).
- Dampak: pengguna melihat notifikasi sukses padahal tidak ada perubahan (misal dua klik pembatalan bersamaan).
- Rekomendasi: kembalikan status dari closure transaksi dan tampilkan pesan "tidak ada perubahan" bila memang tidak ada update.

**BUG-19 — Tambah item keranjang bersamaan dapat 500 (Rendah)**

- Bukti: `app/Http/Controllers/KeranjangController.php:49-70` melakukan `first()` lalu `update()`/`create()` (read-then-write), sementara tabel memiliki `unique(['pengguna_id','produk_id'])` (`database/migrations/2026_01_01_000005_create_keranjang_item_table.php:17`).
- Dampak: dua request bersamaan untuk produk yang sama bisa salah satu gagal dengan integrity error (500), bukan digabung.
- Rekomendasi: gunakan atomic upsert (`updateOrCreate` dengan transaksi/`lockForUpdate`, atau `upsert` MySQL) dan tangani duplikat secara idempoten.

### C. Detail tampilan & aksesibilitas

**BUG-20 — Tombol panah carousel berhadapan (Sedang)**

**Halaman/route:** `GET /` (beranda), bagian "Produk Kami" / `.vesitable`.

**Gejala (terverifikasi langsung, Playwright 2 Des 2026):**
- Tombol kiri menampilkan panah **kanan** (`→`), tombol kanan menampilkan panah **kiri** (`←`) — keduanya saling berhadapan, bukan saling membelakangi.
- Desktop 1280px: elemen `.owl-next` (panah kanan) berada di `x=1060`, `.owl-prev` (panah kiri) di `x=1148`. Mobile 390px: `x=195` vs `x=283` — urutan tetap terbalik.
- Warna oranye pada salah satu tombol (seperti pada screenshot yang dilaporkan) berasal dari state `:hover`: `background: var(--bs-secondary); color: var(--bs-white)`.

**Penyebab:**
1. `resources/views/beranda.blade.php:225` merender `.owl-carousel.vegetable-carousel`.
2. `public/template/js/main.js:82-93` menetapkan `navText = ['<i class="bi bi-arrow-left">', '<i class="bi bi-arrow-right">']`, sehingga `.owl-prev` berisi panah kiri dan `.owl-next` panah kanan (sudah benar).
3. `public/template/css/style.css:353-379` membalik posisinya: `.owl-prev { right: 0; }` berada di kanan, `.owl-next { right: 88px; }` di kiri. Akibatnya urutan visual menjadi `→ ←`.
4. Aturan yang sama ada di `.testimonial .owl-nav` (`style.css:420-449`). Saat ini tidak ada bagian testimonial di view, tetapi perlu ikut diperbaiki agar tidak muncul kembali.

**Rekomendasi (belum dilakukan):**
- Tukar posisi pada kedua blok: `.owl-prev { right: 88px; }` dan `.owl-next { right: 0; }` (atau pakai `left: 0` untuk prev dan `right: 0` untuk next).
- Uji urutan visual `← →` di desktop 1280px dan mobile 390px, termasuk state hover.

**BUG-21 — Tombol icon-only tanpa nama aksesibel (Rendah)**

- Bukti audit DOM: 2 `<button>` tanpa teks, `aria-label`, maupun `title` di beranda — `resources/views/layouts/app.blade.php:67-69` (navbar toggler) dan `:152` (tombol cari di modal).
- Dampak: pembaca layar tidak bisa menyebut fungsi tombol; bukan bug visual, tapi detail yang seharusnya rapi.
- Rekomendasi: tambah `aria-label="Buka menu"` dan `aria-label="Cari produk"`.

**BUG-22 — Link placeholder `href="#"` (Rendah)**

- Bukti audit DOM: 6 tautan `href="#"` — dropdown pengguna `resources/views/layouts/app.blade.php:103`, ikon sosial `:183-186`, dan tombol back-to-top `:258`.
- Dampak: back-to-top sebenarnya sudah punya handler JS (`main.js:41-44`) sehingga `href="#"` masih bisa diterima, tetapi ikon sosial tidak menuju ke mana pun dan dropdown toggle sebaiknya memakai `<button>`.
- Rekomendasi: isi URL sosial yang sebenarnya atau hapus bila belum tersedia; ubah dropdown toggle menjadi `<button type="button">`.

### D. Detail tampilan lanjutan (audit lintas CSS/Blade/JS)

**BUG-23 — Dot indikator carousel tidak terlihat (Sedang)**

- Bukti: `resources/views/beranda.blade.php:225` memakai `.owl-carousel.vegetable-carousel` (tanpa kelas `owl-theme`); `public/template/js/main.js:86` mengaktifkan `dots: true`; `resources/views/layouts/app.blade.php:20-22` hanya memuat `owl.carousel.min.css`, bukan theme CSS.
- Playwright: 2 elemen `.owl-dot` dirender, tetapi `<span>` di dalamnya berukuran **0×0** dan `background-color: rgba(0,0,0,0)`. Seluruh `.owl-dots` ber tinggi 0 — tidak ada indikator yang bisa dilihat/diklik.
- Dampak: fitur dots aktif di JS tetapi tidak tampil; pengguna tidak tahu posisi slide.
- Rekomendasi: muat `owl.theme.default.min.css` / tambah kelas `owl-theme`, atau tambahkan aturan `.owl-dots`/`.owl-dot span` di `custom.css`.

**BUG-24 — Label kategori putih di atas oranye, kontras rendah & tidak konsisten (Sedang)**

- Bukti: `resources/views/partials/produk-card.blade.php:10` memakai `text-white bg-secondary`; `public/template/css/bootstrap.min.css` mendefinisikan `--bs-secondary: #FFB524` dan `.text-white { color: #fff !important }`. Playwright: badge "Buah Berry & Pilihan" → `color: rgb(255,255,255)`, `background: rgb(255,181,36)` (kontras ±1,8:1).
- Inkonsistensi: data yang sama di `resources/views/katalog/detail.blade.php:31` memakai `badge bg-secondary **text-dark**`; `style.css:280-286` juga memaksa `color: white !important` pada `a.active`, mengalahkan `text-dark` di `beranda.blade.php:113-121`.
- Dampak: teks sulit dibaca dan warna badge berbeda antarhalaman.
- Rekomendasi: pakai `text-dark` untuk semua badge/pill berlatar `--bs-secondary`, atau gelapkan warna latar.

**BUG-25 — Tombol pencarian menimpa teks input (Sedang)**

- Bukti: `resources/views/layouts/app.blade.php:176-179` — input `w-100 ... px-4` (padding kanan terhitung **24px**) dengan tombol `position-absolute; top:0; right:0` selebar **158,6px**; Hero `beranda.blade.php:14-19` memakai pola sama (`right:25%`).
- Playwright: pada input footer (lebar 473px), tombol mulai pada offset ~314px dari tepi kiri input, sehingga teks yang panjang masuk di bawah tombol dan tertutup.
- Dampak: pengguna tidak bisa membaca query yang diketik panjang.
- Rekomendasi: tambah `pe-5`/`padding-right` pada input sesuai lebar tombol, atau gunakan `input-group` dengan tombol sebagai appended element.

**BUG-26 — Utility class tidak tersedia di Bootstrap bundle (Rendah)**

- Bukti: `public/template/css/bootstrap.min.css` tidak mendefinisikan `.fw-semibold` maupun `.bg-opacity-10`. Playwright di `/admin`: 4 elemen `.fw-semibold` memiliki `font-weight: 400` (tidak diterapkan); elemen `bg-primary bg-opacity-10 rounded-circle p-3 text-white bg-primary` di `admin/dashboard.blade.php:16` tetap solid `rgb(129,196,8)` dan memiliki kelas `bg-primary` **duplikat**. Class `fw-semibold` juga dipakai di `checkout/index.blade.php:44-46,95,141` dan `admin/pesanan/show.blade.php:34,44,48,81`.
- Dampak: label yang diharapkan semibold tampil normal; ikon dashboard tidak mendapat efek tint 10%.
- Rekomendasi: ganti `fw-semibold` → `fw-bold`, hapus duplikat `bg-primary`, dan definisikan utility yang dibutuhkan bila tetap dipakai.

**BUG-27 — Tombol disabled tetap berwarna hijau terang (Rendah)**

- Bukti kode: `resources/views/partials/produk-card.blade.php:43-48` memberi `text-primary` pada `<button>` dan `<i>` walaupun `$habis` (atribut `disabled` juga ditambahkan); `resources/views/pelanggan/checkout/index.blade.php:203-207` memakai pola sama saat alamat kosong. Bootstrap hanya menurunkan opacity `.btn:disabled` menjadi .65, sedangkan `.text-primary { color: #81c408 !important }` tetap menang.
- Dampak: tombol "Habis" tampak hijau terang dan seolah bisa diklik (state aktual: disabled). Tidak terverifikasi live karena tidak ada produk stok 0 pada data uji; temuan berbasis kode.
- Rekomendasi: hilangkan `text-primary` saat disabled, gunakan `btn-secondary`/`text-muted`.

### Yang sudah benar (tidak dicatat sebagai bug)

- Filter katalog sudah auto-submit: `resources/views/katalog/index.blade.php:43,52`.
- Perhitungan ongkir di checkout sudah diperbarui saat pilihan pengiriman berubah: `resources/views/pelanggan/checkout/index.blade.php:230-240`.
- Pengecekan kepemilikan/role sudah ada: `PesananController.php:31-33,63-65`, `KeranjangController.php:77-79,103-105`, `AlamatController.php:130-135`, `routes/web.php:34,57-71`, `app/Http/Middleware/EnsureUserHasRole.php`.
- Harga sudah di-snapshot dengan benar di `PesananItem` (`CheckoutController.php:207-215`).
- Checkout sudah memakai `lockForUpdate` pada keranjang dan produk (`CheckoutController.php:142-167`), sehingga double-submit bersamaan tidak menghasilkan dua pesanan dari keranjang yang sama.
- Produk dihapus tidak meninggalkan item keranjang yatim karena FK `ON DELETE CASCADE` (`migrasi keranjang_item:14`), meski item tersebut hilang tanpa pemberitahuan.
- Audit DOM halaman beranda (Playwright, desktop & mobile): **0** gambar rusak/ tanpa `alt`, **0** ID duplikat, **0** `<label for>` tidak cocok, **0** overflow horizontal.

---

## Rencana verifikasi setelah perbaikan (belum dilakukan)

1. Migrasi & test di container: `docker exec segarmart_app php artisan migrate` lalu `docker exec segarmart_app php artisan test` (PHPUnit memakai SQLite `:memory:`).
2. Perbarui `tests/Feature/BladeRenderingTest.php`: assertion `"Perbarui Status Pembayaran"` (baris 223) tidak berlaku lagi; ganti dengan assertion bahwa halaman admin hanya menampilkan badge status.
3. Tambah test alur pembayaran di `tests/Integration/EcommerceDatabaseTest.php`:
   - kode unik dari checkout benar → `lunas`, `status = dibayar`, `dibayar_pada` terisi;
   - kode unik salah/berbeda → ditolak, status tetap `belum_dibayar`;
   - submit ganda → hanya satu transaksi yang mengubah status;
   - pelanggan lain mencoba mengakses `/pesanan/{id}/pembayaran` → 403;
   - pesanan `dibatalkan` tidak bisa dibayar.
4. Uji Playwright:
   - `/katalog?page=2` desktop 1280px & mobile 390px: pagination horizontal, label "Sebelumnya"/"Berikutnya", tanpa "Showing ... results".
   - `/admin/produk`: tombol Aksi sejajar; ubah stok → tersimpan otomatis tanpa tombol simpan.
   - `/keranjang`: ubah jumlah → auto-update; stepper menghormati `min`/`max`/`step`.
   - `/pesanan/{id}/pembayaran`: kode unik sama seperti saat checkout walau halaman dibuka 5×; konfirmasi → lunas; klik ganda diabaikan.
   - `/admin/pesanan/{id}`: tidak ada form ubah status pembayaran; opsi status tidak lagi bisa `dibayar` manual.
5. Tambah test untuk audit lanjutan:
   - edit alamat utama lalu matikan checkbox → `alamat_utama` benar-benar `false` (BUG-13);
   - pembatalan admin menyetel `status_pembayaran = 'gagal'`; transisi `menunggu → selesai` ditolak (BUG-14);
   - checkout unpaid tidak mengurangi stok permanen / ada expiry, dan edit stok + batal tidak double-count (BUG-15);
   - harga produk diubah antara GET checkout dan POST → terdeteksi, tidak diam-diam mengubah total (BUG-16);
   - `jumlah=0,7` ditolak bila aturan `step=0.5` dipakai (BUG-17); `jumlah=''` sudah ditangani middleware Laravel (bukan bug);
   - klik batal dua kali → hanya satu notifikasi sukses (BUG-18).
6. Uji Playwright tambahan: checkbox alamat utama bisa dimatikan, toggle cepat produk tersimpan tanpa tombol, filter admin langsung bereaksi, dan tombol simpan tidak muncul lagi di tempat yang seharusnya otomatis.
7. Carousel beranda: pastikan urutan tombol `← →` (prev di kiri, next di kanan) pada 1280px dan 390px, termasuk state hover; cek `aria-label` pada tombol icon-only dan tautan placeholder di footer (BUG-20..22).
8. Detail tampilan lanjutan: dot carousel terlihat dan bisa diklik (BUG-23); kontras label kategori memadai dan konsisten di kartu/detail (BUG-24); teks panjang pada pencarian footer/hero tidak tertutup tombol (BUG-25); `fw-semibold` dan `bg-opacity-10` benar-benar diterapkan (BUG-26); tombol disabled tidak lagi hijau terang (BUG-27).

## Lampiran bukti

Dokumen ini dan seluruh lampiran berada di folder `docs/`.

- `docs/katalog-desktop-full.png` — pagination vertikal di katalog (desktop).
- `docs/katalog-mobile.png` — tampilan katalog mobile (label `pagination.previous`/`next`).
- `docs/admin-aksi-cell.png` — tombol Aksi bertumpuk.
- `docs/keranjang-desktop.png` — halaman keranjang (kosong saat pengujian).
- `.playwright-mcp/` — snapshot, log console, dan hasil inspeksi DOM dari pengujian 2 Desember 2026.
