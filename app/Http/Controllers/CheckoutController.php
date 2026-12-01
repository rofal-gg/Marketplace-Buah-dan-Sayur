<?php

namespace App\Http\Controllers;

use App\Models\Alamat;
use App\Models\KeranjangItem;
use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use App\Services\OrderPricingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $userId = Auth::id();

        $items = KeranjangItem::with('produk.kategori')
            ->where('pengguna_id', $userId)
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Keranjang belanja masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        $daftarAlamat = Alamat::where('pengguna_id', $userId)
            ->orderByDesc('alamat_utama')
            ->orderByDesc('id')
            ->get();

        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item->subtotal();
        }

        $ongkirPerJenis = [];
        $ongkirLabelPerJenis = [];
        foreach (OrderPricingService::jenisPengiriman() as $kode => $opsi) {
            $ongkir = OrderPricingService::hitungOngkosKirim($kode, $subtotal);
            $ongkirPerJenis[$kode] = $ongkir;
            $ongkirLabelPerJenis[$kode] = $ongkir === 0
                ? 'Gratis'
                : OrderPricingService::rupiah($ongkir);
        }

        return view('pelanggan.checkout.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'daftarAlamat' => $daftarAlamat,
            'ongkirPerJenis' => $ongkirPerJenis,
            'ongkirLabelPerJenis' => $ongkirLabelPerJenis,
            'metodePembayaran' => OrderPricingService::metodePembayaran(),
            'jenisPengiriman' => OrderPricingService::jenisPengiriman(),
            'jadwalAntar' => OrderPricingService::jadwalAntar(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = Auth::id();
        $validated = $this->validateCheckout($request, $userId);

        $pesanan = DB::transaction(function () use ($userId, $validated): Pesanan {
            $keranjangItems = $this->ambilKeranjangTerkunci($userId);
            $daftarProduk = $this->ambilProdukTerkunci($keranjangItems);
            $itemSnapshots = $this->siapkanSnapshot($keranjangItems, $daftarProduk);

            $subtotal = 0;
            foreach ($itemSnapshots as $snapshot) {
                $subtotal += $snapshot['total_harga'];
            }

            $ongkosKirim = OrderPricingService::hitungOngkosKirim(
                $validated['jenis_pengiriman'],
                $subtotal
            );
            $totalBayar = $subtotal + $ongkosKirim;

            $pesanan = Pesanan::create([
                'kode_pesanan' => $this->generateKodePesanan(),
                'pengguna_id' => $userId,
                'alamat_id' => $validated['alamat_id'],
                'status' => 'menunggu',
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'status_pembayaran' => 'belum_dibayar',
                'dibayar_pada' => null,
                'jenis_pengiriman' => $validated['jenis_pengiriman'],
                'jadwal_antar' => $validated['jadwal_antar'],
                'catatan_pengiriman' => $validated['catatan_pengiriman'] ?? null,
                'subtotal' => $subtotal,
                'ongkos_kirim' => $ongkosKirim,
                'total_bayar' => $totalBayar,
            ]);

            foreach ($itemSnapshots as $snapshot) {
                $this->simpanItemPesanan($pesanan, $snapshot);
            }

            KeranjangItem::where('pengguna_id', $userId)->delete();

            return $pesanan;
        });

        return redirect()->route('pesanan.show', $pesanan)
            ->with('success', "Pesanan {$pesanan->kode_pesanan} berhasil dibuat! Silakan ikuti petunjuk pembayaran.");
    }

    private function validateCheckout(Request $request, $userId): array
    {
        $metode = array_keys(OrderPricingService::metodePembayaran());
        $pengiriman = array_keys(OrderPricingService::jenisPengiriman());
        $jadwal = array_keys(OrderPricingService::jadwalAntar());

        return $request->validate([
            'alamat_id' => [
                'required',
                'integer',
                Rule::exists('alamat', 'id')->where('pengguna_id', $userId),
            ],
            'metode_pembayaran' => ['required', 'string', Rule::in($metode)],
            'jenis_pengiriman' => ['required', 'string', Rule::in($pengiriman)],
            'jadwal_antar' => ['required', 'string', Rule::in($jadwal)],
            'catatan_pengiriman' => ['nullable', 'string', 'max:1000'],
        ], [
            'alamat_id.required' => 'Silakan pilih alamat pengiriman terlebih dahulu.',
            'alamat_id.exists' => 'Alamat pengiriman yang dipilih tidak valid.',
            'metode_pembayaran.required' => 'Silakan pilih metode pembayaran.',
            'jenis_pengiriman.required' => 'Silakan pilih jenis pengiriman.',
            'jadwal_antar.required' => 'Silakan pilih jadwal pengiriman.',
        ]);
    }

    private function ambilKeranjangTerkunci($userId)
    {
        $items = KeranjangItem::where('pengguna_id', $userId)
            ->orderBy('produk_id')
            ->lockForUpdate()
            ->get();

        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'keranjang' => 'Keranjang belanja Anda kosong.',
            ]);
        }

        return $items;
    }

    private function ambilProdukTerkunci($keranjangItems)
    {
        $produkIds = $keranjangItems->pluck('produk_id')->all();

        return Produk::whereIn('id', $produkIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');
    }

    private function siapkanSnapshot($keranjangItems, $daftarProduk): array
    {
        $snapshots = [];

        foreach ($keranjangItems as $item) {
            $produk = $daftarProduk->get($item->produk_id);

            if (! $produk || ! $produk->aktif) {
                throw ValidationException::withMessages([
                    'keranjang' => 'Salah satu produk di keranjang sudah tidak aktif. Silakan periksa keranjang Anda.',
                ]);
            }

            if ($item->jumlah <= 0 || $produk->stok < $item->jumlah) {
                throw ValidationException::withMessages([
                    'keranjang' => "Stok {$produk->nama} tidak mencukupi (tersedia {$produk->formatStok()} {$produk->satuan}).",
                ]);
            }

            $totalHarga = OrderPricingService::hitungItemSubtotal($produk->harga, (float) $item->jumlah);

            $snapshots[] = [
                'produk' => $produk,
                'nama_produk' => $produk->nama,
                'satuan' => $produk->satuan,
                'harga_satuan' => $produk->harga,
                'jumlah' => (float) $item->jumlah,
                'total_harga' => $totalHarga,
            ];
        }

        return $snapshots;
    }

    private function simpanItemPesanan(Pesanan $pesanan, array $snapshot): void
    {
        $produk = $snapshot['produk'];

        PesananItem::create([
            'pesanan_id' => $pesanan->id,
            'produk_id' => $produk->id,
            'nama_produk' => $snapshot['nama_produk'],
            'satuan' => $snapshot['satuan'],
            'harga_satuan' => $snapshot['harga_satuan'],
            'jumlah' => $snapshot['jumlah'],
            'total_harga' => $snapshot['total_harga'],
        ]);

        $produk->update([
            'stok' => round($produk->stok - $snapshot['jumlah'], 2),
        ]);
    }

    private function generateKodePesanan(): string
    {
        do {
            $kode = 'TBS-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (Pesanan::where('kode_pesanan', $kode)->exists());

        return $kode;
    }
}
