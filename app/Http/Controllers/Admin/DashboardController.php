<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Services\OrderPricingService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProdukAktif = Produk::aktif()->count();
        $totalKategori = Kategori::count();
        $totalPelanggan = Pengguna::where('peran', Pengguna::PERAN_PELANGGAN)->count();
        $pesananMenunggu = Pesanan::where('status', 'menunggu')->count();
        $totalPendapatan = (int) Pesanan::where('status_pembayaran', 'lunas')
            ->where('status', '!=', 'dibatalkan')
            ->sum('total_bayar');

        $pesananTerbaru = Pesanan::with(['pengguna', 'alamat'])
            ->withCount('items')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        $produkStokMenipis = Produk::with('kategori')
            ->where('stok', '<=', 15)
            ->orderBy('stok')
            ->take(8)
            ->get();

        return view('admin.dashboard', [
            'totalProdukAktif' => $totalProdukAktif,
            'totalKategori' => $totalKategori,
            'totalPelanggan' => $totalPelanggan,
            'pesananMenunggu' => $pesananMenunggu,
            'totalPendapatan' => $totalPendapatan,
            'pesananTerbaru' => $pesananTerbaru,
            'produkStokMenipis' => $produkStokMenipis,
            'statusPesananMap' => OrderPricingService::statusPesanan(),
            'statusBayarMap' => OrderPricingService::statusPembayaran(),
        ]);
    }
}
