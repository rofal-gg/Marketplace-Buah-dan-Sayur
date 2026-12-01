<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KatalogController extends Controller
{
    public function beranda(): View
    {
        $daftarKategori = Kategori::withCount([
            'produk' => function ($query): void {
                $query->aktif();
            },
        ])->orderBy('nama')->get();

        $produkUtama = Produk::with('kategori')
            ->aktif()
            ->orderByDesc('id')
            ->take(8)
            ->get();

        $produkOrganik = Produk::with('kategori')
            ->aktif()
            ->where('organik', true)
            ->orderByDesc('id')
            ->take(8)
            ->get();

        $produkTerlaris = Produk::with('kategori')
            ->aktif()
            ->where('stok', '>', 0)
            ->orderBy('harga')
            ->take(6)
            ->get();

        return view('beranda', [
            'daftarKategori' => $daftarKategori,
            'produkUtama' => $produkUtama,
            'produkOrganik' => $produkOrganik,
            'produkTerlaris' => $produkTerlaris,
        ]);
    }

    public function index(Request $request): View
    {
        $daftarKategori = Kategori::withCount([
            'produk' => function ($query): void {
                $query->aktif();
            },
        ])->orderBy('nama')->get();

        $query = Produk::with('kategori')->aktif();

        $kataKunci = trim((string) $request->query('q', ''));
        if ($kataKunci !== '') {
            $query->where(function ($sub) use ($kataKunci): void {
                $sub->where('nama', 'like', "%{$kataKunci}%")
                    ->orWhere('deskripsi', 'like', "%{$kataKunci}%")
                    ->orWhere('asal_daerah', 'like', "%{$kataKunci}%");
            });
        }

        $slugKategori = $request->query('kategori');
        if ($slugKategori) {
            $query->whereHas('kategori', function ($q) use ($slugKategori): void {
                $q->where('slug', $slugKategori);
            });
        }

        $hanyaOrganik = $request->boolean('organik');
        if ($hanyaOrganik) {
            $query->where('organik', true);
        }

        $urut = (string) $request->query('urut', 'terbaru');
        if ($urut === 'termurah') {
            $query->orderBy('harga', 'asc');
        } elseif ($urut === 'termahal') {
            $query->orderBy('harga', 'desc');
        } elseif ($urut === 'nama') {
            $query->orderBy('nama', 'asc');
        } else {
            $query->orderByDesc('id');
        }

        $daftarProduk = $query->paginate(9)->withQueryString();

        return view('katalog.index', [
            'daftarKategori' => $daftarKategori,
            'daftarProduk' => $daftarProduk,
            'kataKunci' => $kataKunci,
            'slugKategoriAktif' => $slugKategori,
            'hanyaOrganik' => $hanyaOrganik,
            'urutAktif' => $urut,
        ]);
    }

    public function show(Produk $produk): View
    {
        if (! $produk->aktif) {
            abort(404);
        }

        $produk->load('kategori');

        $daftarKategori = Kategori::withCount([
            'produk' => function ($query): void {
                $query->aktif();
            },
        ])->orderBy('nama')->get();

        $produkTerkait = Produk::with('kategori')
            ->aktif()
            ->where('id', '!=', $produk->id)
            ->where('kategori_id', $produk->kategori_id)
            ->take(6)
            ->get();

        return view('katalog.detail', [
            'produk' => $produk,
            'daftarKategori' => $daftarKategori,
            'produkTerkait' => $produkTerkait,
        ]);
    }

    public function kontak(): View
    {
        return view('kontak');
    }
}
