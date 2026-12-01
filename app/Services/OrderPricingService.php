<?php

namespace App\Services;

class OrderPricingService
{
    public const GRATIS_ONGKIR_MIN_SUBTOTAL = 150000;

    public static function metodePembayaran(): array
    {
        return [
            'transfer_bank' => [
                'label' => 'Transfer Bank (BCA / BRI / Mandiri)',
                'deskripsi' => 'Transfer ke rekening resmi SegarMart dan konfirmasi oleh admin.',
                'instruksi' => 'BCA 1234567890 a.n. SegarMart Nusantara / Mandiri 0987654321',
            ],
            'qris' => [
                'label' => 'QRIS (Semua E-Wallet & Mobile Banking)',
                'deskripsi' => 'Pembayaran instan melalui QRIS toko.',
                'instruksi' => 'Scan QRIS SegarMart di aplikasi mobile banking atau e-wallet Anda.',
            ],
            'ewallet' => [
                'label' => 'E-Wallet (GoPay / OVO / DANA)',
                'deskripsi' => 'Transfer saldo dompet digital ke nomor resmi toko.',
                'instruksi' => 'Kirim ke 0812-3456-7890 a.n. SegarMart Official.',
            ],
            'cod' => [
                'label' => 'Bayar di Tempat (COD)',
                'deskripsi' => 'Bayar tunai langsung saat kurir mengantar pesanan Anda.',
                'instruksi' => 'Siapkan uang pas saat kurir tiba di alamat tujuan.',
            ],
        ];
    }

    public static function jenisPengiriman(): array
    {
        return [
            'instan' => [
                'label' => 'Instan Kurir (2-3 Jam)',
                'estimasi' => 'Tiba di hari yang sama dalam 2-3 jam',
                'biaya' => 15000,
            ],
            'same_day' => [
                'label' => 'Same Day Delivery',
                'estimasi' => 'Dikirim sesuai jadwal antar hari ini',
                'biaya' => 10000,
            ],
            'reguler' => [
                'label' => 'Reguler Segar',
                'estimasi' => 'Gratis ongkir untuk belanja >= Rp 150.000',
                'biaya' => 7000,
            ],
            'ambil_di_toko' => [
                'label' => 'Ambil di Toko',
                'estimasi' => 'Siap diambil di gerai SegarMart sesuai jadwal',
                'biaya' => 0,
            ],
        ];
    }

    public static function jadwalAntar(): array
    {
        return [
            'Pagi (07:00 - 10:00)' => 'Pagi (07:00 - 10:00)',
            'Siang (11:00 - 14:00)' => 'Siang (11:00 - 14:00)',
            'Sore (15:00 - 18:00)' => 'Sore (15:00 - 18:00)',
        ];
    }

    public static function statusPesanan(): array
    {
        return [
            'menunggu' => ['label' => 'Menunggu', 'badge' => 'bg-warning text-dark'],
            'dibayar' => ['label' => 'Dibayar', 'badge' => 'bg-info text-dark'],
            'dikemas' => ['label' => 'Dikemas', 'badge' => 'bg-primary text-white'],
            'dikirim' => ['label' => 'Dikirim', 'badge' => 'bg-secondary text-dark'],
            'selesai' => ['label' => 'Selesai', 'badge' => 'bg-success text-white'],
            'dibatalkan' => ['label' => 'Dibatalkan', 'badge' => 'bg-danger text-white'],
        ];
    }

    public static function statusPembayaran(): array
    {
        return [
            'belum_dibayar' => ['label' => 'Belum Dibayar', 'badge' => 'bg-warning text-dark'],
            'menunggu_verifikasi' => ['label' => 'Menunggu Verifikasi', 'badge' => 'bg-info text-dark'],
            'lunas' => ['label' => 'Lunas', 'badge' => 'bg-success text-white'],
            'gagal' => ['label' => 'Gagal', 'badge' => 'bg-danger text-white'],
            'dibatalkan' => ['label' => 'Dibatalkan', 'badge' => 'bg-secondary text-white'],
        ];
    }

    public static function hitungOngkosKirim(string $jenisPengiriman, int $subtotal): int
    {
        $daftar = self::jenisPengiriman();

        if (! isset($daftar[$jenisPengiriman])) {
            return 0;
        }

        if ($jenisPengiriman === 'reguler' && $subtotal >= self::GRATIS_ONGKIR_MIN_SUBTOTAL) {
            return 0;
        }

        return (int) $daftar[$jenisPengiriman]['biaya'];
    }

    public static function hitungItemSubtotal(int $hargaSatuan, float $jumlah): int
    {
        return (int) round($hargaSatuan * $jumlah);
    }

    public static function rupiah(int|float $nominal): string
    {
        return 'Rp ' . number_format((float) $nominal, 0, ',', '.');
    }
}
