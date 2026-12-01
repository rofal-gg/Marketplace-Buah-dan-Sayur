<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(): View
    {
        $daftarKategori = Kategori::withCount('produk')->orderBy('nama')->paginate(12);

        return view('admin.kategori.index', [
            'daftarKategori' => $daftarKategori,
        ]);
    }

    public function create(): View
    {
        return view('admin.kategori.form', [
            'kategori' => new Kategori(),
            'modeEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateKategori($request);

        Kategori::create($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori): View
    {
        return view('admin.kategori.form', [
            'kategori' => $kategori,
            'modeEdit' => true,
        ]);
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $data = $this->validateKategori($request, $kategori);

        $kategori->update($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        if ($kategori->produk()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    private function validateKategori(Request $request, ?Kategori $kategori = null): array
    {
        $slug = $request->input('slug');
        if (empty($slug)) {
            $slug = $request->input('nama');
        }

        $request->merge(['slug' => Str::slug((string) $slug)]);

        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'slug' => [
                'required',
                'string',
                'max:120',
                Rule::unique('kategori', 'slug')->ignore($kategori?->id),
            ],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'slug.required' => 'Slug kategori wajib diisi.',
            'slug.unique' => 'Slug kategori sudah digunakan.',
        ]);
    }
}
