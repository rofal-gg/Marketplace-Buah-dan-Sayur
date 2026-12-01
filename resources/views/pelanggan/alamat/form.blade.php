@extends('layouts.app')

@section('title', ($modeEdit ? 'Ubah Alamat' : 'Tambah Alamat') . ' - SegarMart')

@section('content')
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">{{ $modeEdit ? 'Ubah Alamat Pengiriman' : 'Tambah Alamat Pengiriman' }}</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('alamat.index') }}">Alamat</a></li>
            <li class="breadcrumb-item active text-white">{{ $modeEdit ? 'Ubah' : 'Tambah' }}</li>
        </ol>
    </div>

    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    @include('partials.alerts')
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body p-4 p-md-5">
                            <h4 class="fw-bold mb-4">{{ $modeEdit ? 'Perbarui Data Alamat' : 'Data Alamat Baru' }}</h4>
                            <form action="{{ $modeEdit ? route('alamat.update', $alamat) : route('alamat.store') }}" method="POST">
                                @csrf
                                @if ($modeEdit)
                                    @method('PUT')
                                @endif
                                @if (request('redirect_to'))
                                    <input type="hidden" name="redirect_to" value="{{ request('redirect_to') }}">
                                @endif

                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="label" class="form-label fw-semibold">Label Alamat *</label>
                                        <input type="text" id="label" name="label" value="{{ old('label', $alamat->label) }}"
                                               class="form-control @error('label') is-invalid @enderror"
                                               placeholder="Rumah / Kantor / Kos" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="nama_penerima" class="form-label fw-semibold">Nama Penerima *</label>
                                        <input type="text" id="nama_penerima" name="nama_penerima"
                                               value="{{ old('nama_penerima', $alamat->nama_penerima ?: auth()->user()->nama_lengkap) }}"
                                               class="form-control @error('nama_penerima') is-invalid @enderror" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="no_hp" class="form-label fw-semibold">No. HP Penerima *</label>
                                        <input type="text" id="no_hp" name="no_hp"
                                               value="{{ old('no_hp', $alamat->no_hp ?: auth()->user()->no_hp) }}"
                                               class="form-control @error('no_hp') is-invalid @enderror" required>
                                    </div>

                                    <div class="col-12">
                                        <label for="alamat_lengkap" class="form-label fw-semibold">Alamat Lengkap (Jalan, No. Rumah, RT/RW) *</label>
                                        <textarea id="alamat_lengkap" name="alamat_lengkap" rows="3"
                                                  class="form-control @error('alamat_lengkap') is-invalid @enderror" required>{{ old('alamat_lengkap', $alamat->alamat_lengkap) }}</textarea>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="kelurahan" class="form-label fw-semibold">Kelurahan / Desa *</label>
                                        <input type="text" id="kelurahan" name="kelurahan" value="{{ old('kelurahan', $alamat->kelurahan) }}"
                                               class="form-control @error('kelurahan') is-invalid @enderror" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="kecamatan" class="form-label fw-semibold">Kecamatan *</label>
                                        <input type="text" id="kecamatan" name="kecamatan" value="{{ old('kecamatan', $alamat->kecamatan) }}"
                                               class="form-control @error('kecamatan') is-invalid @enderror" required>
                                    </div>

                                    <div class="col-md-5">
                                        <label for="kota" class="form-label fw-semibold">Kota / Kabupaten *</label>
                                        <input type="text" id="kota" name="kota" value="{{ old('kota', $alamat->kota) }}"
                                               class="form-control @error('kota') is-invalid @enderror" required>
                                    </div>
                                    <div class="col-md-5">
                                        <label for="provinsi" class="form-label fw-semibold">Provinsi *</label>
                                        <input type="text" id="provinsi" name="provinsi" value="{{ old('provinsi', $alamat->provinsi) }}"
                                               class="form-control @error('provinsi') is-invalid @enderror" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="kode_pos" class="form-label fw-semibold">Kode Pos *</label>
                                        <input type="text" id="kode_pos" name="kode_pos" value="{{ old('kode_pos', $alamat->kode_pos) }}"
                                               class="form-control @error('kode_pos') is-invalid @enderror" required>
                                    </div>

                                    <div class="col-12">
                                        <label for="patokan" class="form-label fw-semibold">Patokan / Catatan Lokasi</label>
                                        <input type="text" id="patokan" name="patokan" value="{{ old('patokan', $alamat->patokan) }}"
                                               class="form-control" placeholder="Contoh: Rumah cat putih depan masjid">
                                    </div>

                                    <div class="col-12 mt-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="alamat_utama" name="alamat_utama" value="1"
                                                   {{ old('alamat_utama', $alamat->alamat_utama) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="alamat_utama">
                                                Tetapkan sebagai alamat pengiriman utama
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-12 mt-4 d-flex gap-2">
                                        <button type="submit" class="btn btn-primary text-white rounded-pill px-4 py-2 fw-bold">
                                            <i class="fas fa-save me-2"></i>Simpan Alamat
                                        </button>
                                        <a href="{{ request('redirect_to') === 'checkout' ? route('checkout.index') : route('alamat.index') }}"
                                           class="btn btn-outline-secondary rounded-pill px-4 py-2">
                                            Batal
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
