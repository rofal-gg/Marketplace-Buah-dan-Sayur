@extends('layouts.admin')

@section('title', ($modeEdit ? 'Edit Produk' : 'Tambah Produk') . ' - Panel Admin')
@section('page_title', $modeEdit ? 'Edit Produk' : 'Tambah Produk Baru')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ $modeEdit ? route('admin.produk.update', $produk) : route('admin.produk.store') }}"
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        @if ($modeEdit)
                            @method('PUT')
                        @endif

                        <div class="row g-3">
                            <div class="col-md-7">
                                <label for="nama" class="form-label fw-semibold">Nama Produk *</label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama', $produk->nama) }}"
                                       class="form-control @error('nama') is-invalid @enderror" required>
                            </div>
                            <div class="col-md-5">
                                <label for="kategori_id" class="form-label fw-semibold">Kategori *</label>
                                <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($daftarKategori as $kat)
                                        <option value="{{ $kat->id }}" {{ (string) old('kategori_id', $produk->kategori_id) === (string) $kat->id ? 'selected' : '' }}>
                                            {{ $kat->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="harga" class="form-label fw-semibold">Harga (Rp) *</label>
                                <input type="number" id="harga" name="harga" min="100" value="{{ old('harga', $produk->harga) }}"
                                       class="form-control @error('harga') is-invalid @enderror" required>
                            </div>
                            <div class="col-md-4">
                                <label for="satuan" class="form-label fw-semibold">Satuan *</label>
                                <input type="text" id="satuan" name="satuan" value="{{ old('satuan', $produk->satuan) }}"
                                       class="form-control @error('satuan') is-invalid @enderror"
                                       placeholder="kg / ons / ikat / pack / buah" required>
                            </div>
                            <div class="col-md-4">
                                <label for="stok" class="form-label fw-semibold">Stok *</label>
                                <input type="number" id="stok" name="stok" step="0.5" min="0" value="{{ old('stok', $produk->stok ?? 0) }}"
                                       class="form-control @error('stok') is-invalid @enderror" required>
                            </div>

                            <div class="col-md-6">
                                <label for="asal_daerah" class="form-label fw-semibold">Asal Daerah *</label>
                                <input type="text" id="asal_daerah" name="asal_daerah" value="{{ old('asal_daerah', $produk->asal_daerah) }}"
                                       class="form-control @error('asal_daerah') is-invalid @enderror"
                                       placeholder="Contoh: Malang, Jawa Timur" required>
                            </div>
                            <div class="col-md-6">
                                <label for="foto" class="form-label fw-semibold">Upload Foto Produk (JPG/PNG/WEBP, maks 2MB)</label>
                                <input type="file" id="foto" name="foto" accept="image/*"
                                       class="form-control @error('foto') is-invalid @enderror">
                            </div>

                            <div class="col-12">
                                <label for="url_gambar" class="form-label fw-semibold">Atau Path/URL Gambar Alternatif (Opsional)</label>
                                <input type="text" id="url_gambar" name="url_gambar" value="{{ old('url_gambar', $produk->url_gambar) }}"
                                       class="form-control" placeholder="template/img/fruite-item-1.jpg">
                                @if ($modeEdit && $produk->url_gambar)
                                    <div class="mt-2 d-flex align-items-center gap-3">
                                        <img src="{{ $produk->gambar_url }}" class="rounded border" style="width: 80px; height: 80px; object-fit: cover;" alt="Preview">
                                        <small class="text-muted">Gambar saat ini</small>
                                    </div>
                                @endif
                            </div>

                            <div class="col-12">
                                <label for="deskripsi" class="form-label fw-semibold">Deskripsi Produk</label>
                                <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                            </div>

                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="organik" name="organik" value="1"
                                           {{ old('organik', $produk->organik) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="organik">Produk Organik</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="aktif" name="aktif" value="1"
                                           {{ old('aktif', $produk->aktif) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="aktif">Tampilkan di Katalog (Aktif)</label>
                                </div>
                            </div>

                            <div class="col-12 mt-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary text-white rounded-pill px-4">
                                    <i class="fas fa-save me-2"></i>Simpan Produk
                                </button>
                                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
