@extends('layouts.admin')

@section('title', 'Kelola Produk & Stok - Panel Admin')
@section('page_title', 'Manajemen Produk & Stok')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <form action="{{ route('admin.produk.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" style="width: 220px;" placeholder="Cari nama / asal daerah...">
            <select name="kategori_id" class="form-select" style="width: 180px;">
                <option value="">Semua Kategori</option>
                @foreach ($daftarKategori as $kat)
                    <option value="{{ $kat->id }}" {{ (string) request('kategori_id') === (string) $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama }}
                    </option>
                @endforeach
            </select>
            <select name="aktif" class="form-select" style="width: 140px;">
                <option value="">Semua Status</option>
                <option value="1" {{ request('aktif') === '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ request('aktif') === '0' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <button type="submit" class="btn btn-outline-primary">Filter</button>
        </form>

        <a href="{{ route('admin.produk.create') }}" class="btn btn-primary text-white rounded-pill px-4">
            <i class="fas fa-plus me-2"></i>Tambah Produk
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-3">Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th style="width: 230px;">Kelola Stok Cepat</th>
                            <th>Status</th>
                            <th class="pe-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarProduk as $produk)
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $produk->gambar_url }}" class="rounded me-3"
                                             style="width: 55px; height: 55px; object-fit: cover;" alt="{{ $produk->nama }}">
                                        <div>
                                            <div class="fw-bold text-dark">{{ $produk->nama }}</div>
                                            <small class="text-muted">
                                                {{ $produk->asal_daerah }}
                                                @if ($produk->organik)
                                                    &middot; <span class="text-success fw-semibold">Organik</span>
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $produk->kategori?->nama ?? '-' }}</td>
                                <td class="fw-semibold">
                                    {{ @rupiah($produk->harga) }}
                                    <small class="text-muted">/ {{ $produk->satuan }}</small>
                                </td>
                                <td>
                                    <form action="{{ route('admin.produk.stok', $produk) }}" method="POST" class="d-flex gap-1 align-items-center">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" step="0.5" min="0" name="stok" value="{{ $produk->stok }}"
                                               class="form-control form-control-sm" style="width: 90px;">
                                        <span class="small text-muted">{{ $produk->satuan }}</span>
                                        <button type="submit" class="btn btn-sm btn-outline-primary" title="Simpan Stok">
                                            <i class="fas fa-save"></i>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    @if ($produk->aktif)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="pe-3 text-end">
                                    <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-sm btn-outline-secondary me-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.produk.destroy', $produk) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus produk {{ $produk->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada produk ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($daftarProduk->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $daftarProduk->links() }}
        </div>
    @endif
@endsection
