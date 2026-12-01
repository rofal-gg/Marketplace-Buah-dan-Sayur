@extends('layouts.admin')

@section('title', 'Kelola Kategori - Panel Admin')
@section('page_title', 'Manajemen Kategori')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted mb-0">Kelola kategori produk buah dan sayur segar.</p>
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary text-white rounded-pill px-4">
            <i class="fas fa-plus me-2"></i>Tambah Kategori
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th>Jumlah Produk</th>
                            <th class="pe-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarKategori as $kat)
                            <tr>
                                <td class="ps-4">{{ $kat->id }}</td>
                                <td class="fw-bold">{{ $kat->nama }}</td>
                                <td><code>{{ $kat->slug }}</code></td>
                                <td><span class="badge bg-light text-dark border">{{ $kat->produk_count }} produk</span></td>
                                <td class="pe-4 text-end">
                                    <a href="{{ route('admin.kategori.edit', $kat) }}" class="btn btn-sm btn-outline-secondary me-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.kategori.destroy', $kat) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus kategori {{ $kat->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($daftarKategori->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $daftarKategori->links() }}
        </div>
    @endif
@endsection
