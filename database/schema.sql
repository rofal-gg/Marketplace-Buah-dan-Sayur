-- Schema MySQL untuk Sistem Informasi Toko Buah & Sayur Segar (PDM 7 Tabel)
CREATE DATABASE IF NOT EXISTS `toko_buah_sayur` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `toko_buah_sayur`;

CREATE TABLE IF NOT EXISTS `pengguna` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_lengkap` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `kata_sandi_hash` VARCHAR(255) NOT NULL,
  `peran` VARCHAR(20) NOT NULL DEFAULT 'Pelanggan',
  `dibuat_pada` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengguna_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `alamat` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pengguna_id` BIGINT UNSIGNED NOT NULL,
  `label` VARCHAR(50) NOT NULL,
  `nama_penerima` VARCHAR(120) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `alamat_lengkap` TEXT NOT NULL,
  `kelurahan` VARCHAR(100) NOT NULL,
  `kecamatan` VARCHAR(100) NOT NULL,
  `kota` VARCHAR(100) NOT NULL,
  `provinsi` VARCHAR(100) NOT NULL,
  `kode_pos` VARCHAR(10) NOT NULL,
  `patokan` TEXT NULL,
  `alamat_utama` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `alamat_pengguna_id_foreign` (`pengguna_id`),
  CONSTRAINT `alamat_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `kategori` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `produk` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kategori_id` BIGINT UNSIGNED NOT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `deskripsi` TEXT NULL,
  `satuan` VARCHAR(20) NOT NULL,
  `harga` INT NOT NULL,
  `stok` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `asal_daerah` VARCHAR(100) NOT NULL,
  `organik` TINYINT(1) NOT NULL DEFAULT 0,
  `url_gambar` TEXT NULL,
  `aktif` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `produk_kategori_id_foreign` (`kategori_id`),
  CONSTRAINT `produk_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `keranjang_item` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pengguna_id` BIGINT UNSIGNED NOT NULL,
  `produk_id` BIGINT UNSIGNED NOT NULL,
  `jumlah` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `keranjang_item_pengguna_produk_unique` (`pengguna_id`, `produk_id`),
  KEY `keranjang_item_produk_id_foreign` (`produk_id`),
  CONSTRAINT `keranjang_item_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE,
  CONSTRAINT `keranjang_item_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pesanan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_pesanan` VARCHAR(30) NOT NULL,
  `pengguna_id` BIGINT UNSIGNED NOT NULL,
  `alamat_id` BIGINT UNSIGNED NOT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'menunggu',
  `metode_pembayaran` VARCHAR(30) NOT NULL,
  `status_pembayaran` VARCHAR(20) NOT NULL DEFAULT 'belum_dibayar',
  `dibayar_pada` TIMESTAMP NULL DEFAULT NULL,
  `jenis_pengiriman` VARCHAR(30) NOT NULL,
  `jadwal_antar` VARCHAR(50) NOT NULL,
  `catatan_pengiriman` TEXT NULL,
  `subtotal` INT NOT NULL,
  `ongkos_kirim` INT NOT NULL,
  `total_bayar` INT NOT NULL,
  `dibuat_pada` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pesanan_kode_pesanan_unique` (`kode_pesanan`),
  KEY `pesanan_pengguna_id_foreign` (`pengguna_id`),
  KEY `pesanan_alamat_id_foreign` (`alamat_id`),
  CONSTRAINT `pesanan_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pesanan_alamat_id_foreign` FOREIGN KEY (`alamat_id`) REFERENCES `alamat` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pesanan_item` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pesanan_id` BIGINT UNSIGNED NOT NULL,
  `produk_id` BIGINT UNSIGNED NOT NULL,
  `nama_produk` VARCHAR(150) NOT NULL,
  `satuan` VARCHAR(20) NOT NULL,
  `harga_satuan` INT NOT NULL,
  `jumlah` DECIMAL(10,2) NOT NULL,
  `total_harga` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `pesanan_item_pesanan_id_foreign` (`pesanan_id`),
  KEY `pesanan_item_produk_id_foreign` (`produk_id`),
  CONSTRAINT `pesanan_item_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pesanan_item_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
