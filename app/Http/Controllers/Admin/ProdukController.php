<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(Request $request): View
    {
        $daftarKategori = Kategori::orderBy('nama')->get();

        $query = Produk::with('kategori');

        if ($kataKunci = trim((string) $request->query('q', ''))) {
            $query->where(function ($sub) use ($kataKunci): void {
                $sub->where('nama', 'like', "%{$kataKunci}%")
                    ->orWhere('asal_daerah', 'like', "%{$kataKunci}%");
            });
        }

        if ($kategoriId = $request->query('kategori_id')) {
            $query->where('kategori_id', $kategoriId);
        }

        if ($request->filled('aktif')) {
            $query->where('aktif', $request->query('aktif') === '1');
        }

        $daftarProduk = $query->orderByDesc('id')->paginate(12)->withQueryString();

        return view('admin.produk.index', [
            'daftarProduk' => $daftarProduk,
            'daftarKategori' => $daftarKategori,
        ]);
    }

    public function create(): View
    {
        return view('admin.produk.form', [
            'produk' => new Produk(['aktif' => true, 'organik' => false]),
            'daftarKategori' => Kategori::orderBy('nama')->get(),
            'modeEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduk($request);

        if ($request->hasFile('foto')) {
            $data['url_gambar'] = $request->file('foto')->store('produk', 'public');
        } else {
            $data['url_gambar'] = $data['url_gambar'] ?: 'template/img/fruite-item-1.jpg';
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk baru berhasil ditambahkan.');
    }

    public function edit(Produk $produk): View
    {
        return view('admin.produk.form', [
            'produk' => $produk,
            'daftarKategori' => Kategori::orderBy('nama')->get(),
            'modeEdit' => true,
        ]);
    }

    public function update(Request $request, Produk $produk): RedirectResponse
    {
        $data = $this->validateProduk($request);

        if ($request->hasFile('foto')) {
            $this->hapusFotoLokal($produk->url_gambar);
            $data['url_gambar'] = $request->file('foto')->store('produk', 'public');
        } elseif (empty($data['url_gambar'])) {
            $data['url_gambar'] = $produk->url_gambar;
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function updateStok(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $request->validate([
            'stok' => ['required', 'numeric', 'min:0', 'max:999999'],
        ], [
            'stok.required' => 'Stok wajib diisi.',
            'stok.numeric' => 'Stok harus berupa angka.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
        ]);

        $produk->update(['stok' => (float) $validated['stok']]);

        return back()->with('success', "Stok {$produk->nama} diperbarui menjadi {$produk->formatStok()} {$produk->satuan}.");
    }

    public function destroy(Produk $produk): RedirectResponse
    {
        if ($produk->pesananItems()->exists()) {
            return back()->with(
                'error',
                'Produk sudah pernah dipesan pelanggan dan tidak boleh dihapus. Nonaktifkan status produk sebagai gantinya.'
            );
        }

        $this->hapusFotoLokal($produk->url_gambar);
        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function validateProduk(Request $request): array
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'integer', 'exists:kategori,id'],
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'satuan' => ['required', 'string', 'max:20', Rule::in(['kg', 'ons', 'ikat', 'pack', 'buah'])],
            'harga' => ['required', 'integer', 'min:100'],
            'stok' => ['required', 'numeric', 'min:0', 'max:999999'],
            'asal_daerah' => ['required', 'string', 'max:100'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'url_gambar' => ['nullable', 'string', 'max:500'],
        ], [
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'nama.required' => 'Nama produk wajib diisi.',
            'satuan.required' => 'Satuan wajib diisi (kg, ons, ikat, pack, atau buah).',
            'satuan.in' => 'Satuan harus salah satu dari: kg, ons, ikat, pack, buah.',
            'harga.required' => 'Harga produk wajib diisi.',
            'harga.integer' => 'Harga harus berupa bilangan bulat.',
            'harga.min' => 'Harga minimal Rp 100.',
            'stok.required' => 'Stok produk wajib diisi.',
            'asal_daerah.required' => 'Asal daerah wajib diisi.',
            'foto.image' => 'File harus berupa gambar yang valid.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        unset($validated['foto']);
        $validated['organik'] = $request->boolean('organik');
        $validated['aktif'] = $request->boolean('aktif');

        return $validated;
    }

    private function hapusFotoLokal(?string $path): void
    {
        if (! $path || Str::startsWith($path, ['http://', 'https://', 'template/', '/'])) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
