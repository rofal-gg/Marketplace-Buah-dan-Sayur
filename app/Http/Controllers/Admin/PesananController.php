<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Services\OrderPricingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pesanan::with(['pengguna', 'alamat'])->withCount('items');

        $status = $request->query('status');
        if ($status) {
            $query->where('status', $status);
        }

        $statusPembayaran = $request->query('status_pembayaran');
        if ($statusPembayaran) {
            $query->where('status_pembayaran', $statusPembayaran);
        }

        $kataKunci = trim((string) $request->query('q', ''));
        if ($kataKunci !== '') {
            $query->where(function ($sub) use ($kataKunci): void {
                $sub->where('kode_pesanan', 'like', "%{$kataKunci}%")
                    ->orWhereHas('pengguna', function ($q) use ($kataKunci): void {
                        $q->where('nama_lengkap', 'like', "%{$kataKunci}%")
                            ->orWhere('email', 'like', "%{$kataKunci}%");
                    });
            });
        }

        $daftarPesanan = $query->orderByDesc('id')->paginate(12)->withQueryString();

        return view('admin.pesanan.index', [
            'daftarPesanan' => $daftarPesanan,
            'daftarStatusPesanan' => OrderPricingService::statusPesanan(),
            'daftarStatusPembayaran' => OrderPricingService::statusPembayaran(),
        ]);
    }

    public function show(Pesanan $pesanan): View
    {
        $pesanan->load(['pengguna', 'alamat', 'items.produk']);

        $statusPesanan = OrderPricingService::statusPesanan();
        $statusBayar = OrderPricingService::statusPembayaran();

        $infoStatus = $statusPesanan[$pesanan->status] ?? ['label' => $pesanan->status, 'badge' => 'bg-secondary'];
        $infoBayar = $statusBayar[$pesanan->status_pembayaran] ?? ['label' => $pesanan->status_pembayaran, 'badge' => 'bg-secondary'];

        return view('admin.pesanan.show', [
            'pesanan' => $pesanan,
            'infoStatus' => $infoStatus,
            'infoBayar' => $infoBayar,
            'daftarStatusPesanan' => $statusPesanan,
            'daftarStatusPembayaran' => $statusBayar,
            'metodeMap' => OrderPricingService::metodePembayaran(),
            'kirimMap' => OrderPricingService::jenisPengiriman(),
        ]);
    }

    public function updatePembayaran(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $validated = $request->validate([
            'status_pembayaran' => [
                'required',
                'string',
                Rule::in(array_keys(OrderPricingService::statusPembayaran())),
            ],
        ]);

        $statusPembayaranBaru = $validated['status_pembayaran'];
        $statusPesananBaru = $pesanan->status;
        $dibayarPada = $pesanan->dibayar_pada;

        if ($statusPembayaranBaru === 'lunas') {
            if (! $dibayarPada) {
                $dibayarPada = now();
            }
            if ($statusPesananBaru === 'menunggu') {
                $statusPesananBaru = 'dibayar';
            }
        }

        $pesanan->update([
            'status_pembayaran' => $statusPembayaranBaru,
            'status' => $statusPesananBaru,
            'dibayar_pada' => $dibayarPada,
        ]);

        return back()->with('success', 'Status pembayaran pesanan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                Rule::in(array_keys(OrderPricingService::statusPesanan())),
            ],
        ]);

        $statusBaru = $validated['status'];

        if ($pesanan->status === 'dibatalkan' && $statusBaru !== 'dibatalkan') {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak dapat diaktifkan kembali.');
        }

        DB::transaction(function () use ($pesanan, $statusBaru): void {
            $pesananTerkunci = Pesanan::with('items')
                ->where('id', $pesanan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pesananTerkunci->status === $statusBaru) {
                return;
            }

            if ($statusBaru === 'dibatalkan' && $pesananTerkunci->status !== 'dibatalkan') {
                $this->kembalikanStok($pesananTerkunci);
            }

            $dibayarPada = $pesananTerkunci->dibayar_pada;
            if ($statusBaru === 'dibayar' && ! $dibayarPada) {
                $dibayarPada = now();
            }

            $pesananTerkunci->update([
                'status' => $statusBaru,
                'dibayar_pada' => $dibayarPada,
            ]);
        });

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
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
