@extends('layouts.admin')

@section('title', ($modeEdit ? 'Edit Kategori' : 'Tambah Kategori') . ' - Panel Admin')
@section('page_title', $modeEdit ? 'Edit Kategori' : 'Tambah Kategori Baru')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ $modeEdit ? route('admin.kategori.update', $kategori) : route('admin.kategori.store') }}" method="POST">
                        @csrf
                        @if ($modeEdit)
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama Kategori *</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama', $kategori->nama) }}"
                                   class="form-control @error('nama') is-invalid @enderror" required>
                        </div>

                        <div class="mb-4">
                            <label for="slug" class="form-label fw-semibold">Slug URL</label>
                            <input type="text" id="slug" name="slug" value="{{ old('slug', $kategori->slug) }}"
                                   class="form-control @error('slug') is-invalid @enderror"
                                   placeholder="Otomatis dari nama jika dikosongkan">
                            <small class="text-muted">Contoh: <code>buah-segar</code></small>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary text-white rounded-pill px-4">
                                <i class="fas fa-save me-2"></i>Simpan
                            </button>
                            <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
