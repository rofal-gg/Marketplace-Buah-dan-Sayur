<?php

namespace App\Http\Controllers;

use App\Models\KeranjangItem;
use App\Models\Produk;
use App\Services\OrderPricingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KeranjangController extends Controller
{
    public function index(): View
    {
        $items = KeranjangItem::with('produk.kategori')
            ->where('pengguna_id', Auth::id())
            ->orderByDesc('id')
            ->get();

        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item->subtotal();
        }

        return view('pelanggan.keranjang.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'gratisOngkirMinimum' => OrderPricingService::GRATIS_ONGKIR_MIN_SUBTOTAL,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePenambahan($request);

        $produk = Produk::aktif()->find($validated['produk_id']);
        if (! $produk) {
            return back()->with('error', 'Produk tidak tersedia atau sedang nonaktif.');
        }

        if ($produk->stok <= 0) {
            return back()->with('error', 'Maaf, stok produk ' . $produk->nama . ' sedang habis.');
        }

        $jumlahTambah = (float) ($validated['jumlah'] ?? 1);

        $item = KeranjangItem::where('pengguna_id', Auth::id())
            ->where('produk_id', $produk->id)
            ->first();

        $jumlahBaru = $item ? ($item->jumlah + $jumlahTambah) : $jumlahTambah;

        if ($jumlahBaru > $produk->stok) {
            return back()->with(
                'error',
                "Jumlah melebihi stok tersedia ({$produk->formatStok()} {$produk->satuan})."
            );
        }

        if ($item) {
            $item->update(['jumlah' => $jumlahBaru]);
        } else {
            KeranjangItem::create([
                'pengguna_id' => Auth::id(),
                'produk_id' => $produk->id,
                'jumlah' => $jumlahBaru,
            ]);
        }

        return back()->with('success', "{$produk->nama} berhasil ditambahkan ke keranjang.");
    }

    public function update(Request $request, KeranjangItem $keranjangItem): RedirectResponse
    {
        if ($keranjangItem->pengguna_id !== Auth::id()) {
            abort(403);
        }

        $validated = $this->validateJumlah($request);

        $produk = $keranjangItem->produk;
        if (! $produk || ! $produk->aktif) {
            return back()->with('error', 'Produk sudah tidak tersedia.');
        }

        $jumlahBaru = (float) $validated['jumlah'];
        if ($jumlahBaru > $produk->stok) {
            return back()->with(
                'error',
                "Stok {$produk->nama} hanya tersisa {$produk->formatStok()} {$produk->satuan}."
            );
        }

        $keranjangItem->update(['jumlah' => $jumlahBaru]);

        return back()->with('success', 'Jumlah item keranjang berhasil diperbarui.');
    }

    public function destroy(KeranjangItem $keranjangItem): RedirectResponse
    {
        if ($keranjangItem->pengguna_id !== Auth::id()) {
            abort(403);
        }

        $keranjangItem->delete();

        return back()->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    private function validatePenambahan(Request $request): array
    {
        return $request->validate([
            'produk_id' => ['required', 'integer', 'exists:produk,id'],
            'jumlah' => ['nullable', 'numeric', 'min:0.5', 'max:999'],
        ], [
            'produk_id.required' => 'Produk tidak ditemukan.',
            'jumlah.numeric' => 'Jumlah harus berupa angka.',
            'jumlah.min' => 'Jumlah minimal adalah 0,5.',
        ]);
    }

    private function validateJumlah(Request $request): array
    {
        return $request->validate([
            'jumlah' => ['required', 'numeric', 'min:0.5', 'max:999'],
        ], [
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.numeric' => 'Jumlah harus berupa angka.',
            'jumlah.min' => 'Jumlah minimal adalah 0,5.',
        ]);
    }
}
