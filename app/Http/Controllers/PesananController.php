<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Services\OrderPricingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(): View
    {
        $daftarPesanan = Pesanan::withCount('items')
            ->where('pengguna_id', Auth::id())
            ->orderByDesc('id')
            ->paginate(10);

        return view('pelanggan.pesanan.index', [
            'daftarPesanan' => $daftarPesanan,
            'statusPesananMap' => OrderPricingService::statusPesanan(),
            'statusBayarMap' => OrderPricingService::statusPembayaran(),
        ]);
    }

    public function show(Pesanan $pesanan): View
    {
        if ($pesanan->pengguna_id !== Auth::id()) {
            abort(403);
        }

        $pesanan->load(['alamat', 'items.produk']);

        $statusPesanan = OrderPricingService::statusPesanan();
        $statusBayar = OrderPricingService::statusPembayaran();
        $metode = OrderPricingService::metodePembayaran();
        $kirim = OrderPricingService::jenisPengiriman();

        $infoStatus = $statusPesanan[$pesanan->status] ?? ['label' => $pesanan->status, 'badge' => 'bg-secondary'];
        $infoBayar = $statusBayar[$pesanan->status_pembayaran] ?? ['label' => $pesanan->status_pembayaran, 'badge' => 'bg-secondary'];
        $infoMetode = $metode[$pesanan->metode_pembayaran] ?? null;
        $infoKirim = $kirim[$pesanan->jenis_pengiriman] ?? null;

        $ongkirLabel = $pesanan->ongkos_kirim === 0
            ? 'Gratis'
            : OrderPricingService::rupiah($pesanan->ongkos_kirim);

        return view('pelanggan.pesanan.show', [
            'pesanan' => $pesanan,
            'infoStatus' => $infoStatus,
            'infoBayar' => $infoBayar,
            'infoMetode' => $infoMetode,
            'infoKirim' => $infoKirim,
            'ongkirLabel' => $ongkirLabel,
        ]);
    }

    public function batal(Pesanan $pesanan): RedirectResponse
    {
        if ($pesanan->pengguna_id !== Auth::id()) {
            abort(403);
        }

        if (! $pesanan->bisaDibatalkan()) {
            return back()->with('error', 'Hanya pesanan dengan status menunggu yang dapat dibatalkan.');
        }

        DB::transaction(function () use ($pesanan): void {
            $pesananTerkunci = Pesanan::with('items')
                ->where('id', $pesanan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $pesananTerkunci->bisaDibatalkan()) {
                return;
            }

            $this->kembalikanStok($pesananTerkunci);

            $statusPembayaran = $pesananTerkunci->status_pembayaran;
            if ($statusPembayaran === 'belum_dibayar') {
                $statusPembayaran = 'dibatalkan';
            }

            $pesananTerkunci->update([
                'status' => 'dibatalkan',
                'status_pembayaran' => $statusPembayaran,
            ]);
        });

        return back()->with('success', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.');
    }

    private function kembalikanStok(Pesanan $pesanan): void
    {
        $produkIds = $pesanan->items->pluck('produk_id')->all();
        $daftarProduk = Produk::whereIn('id', $produkIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($pesanan->items as $item) {
            $produk = $daftarProduk->get($item->produk_id);
            if ($produk) {
                $produk->update([
                    'stok' => round($produk->stok + $item->jumlah, 2),
                ]);
            }
        }
    }
}
