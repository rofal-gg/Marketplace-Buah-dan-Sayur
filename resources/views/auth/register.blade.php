@extends('layouts.app')

@section('title', 'Daftar Akun Pelanggan - SegarMart')

@section('content')
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Registrasi Pelanggan</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
            <li class="breadcrumb-item active text-white">Daftar</li>
        </ol>
    </div>

    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-9 col-lg-6">
                    @include('partials.alerts')
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body p-4 p-md-5">
                            <div class="text-center mb-4">
                                <i class="fas fa-user-plus fa-2x text-primary mb-2"></i>
                                <h3 class="fw-bold">Buat Akun Baru</h3>
                                <p class="text-muted small mb-0">Nikmati kemudahan pesan buah &amp; sayur segar langsung ke rumah</p>
                            </div>

                            <form action="{{ route('register') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap</label>
                                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                                           class="form-control @error('nama_lengkap') is-invalid @enderror"
                                           placeholder="Contoh: Siti Rahmawati" required>
                                    @error('nama_lengkap')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label fw-semibold">Email</label>
                                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                                               class="form-control @error('email') is-invalid @enderror"
                                               placeholder="nama@email.com" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="no_hp" class="form-label fw-semibold">Nomor HP / WhatsApp</label>
                                        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
                                               class="form-control @error('no_hp') is-invalid @enderror"
                                               placeholder="08xxxxxxxxxx" required>
                                        @error('no_hp')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="kata_sandi" class="form-label fw-semibold">Kata Sandi</label>
                                        <input type="password" id="kata_sandi" name="kata_sandi"
                                               class="form-control @error('kata_sandi') is-invalid @enderror"
                                               placeholder="Minimal 8 karakter" required>
                                        @error('kata_sandi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label for="kata_sandi_confirmation" class="form-label fw-semibold">Ulangi Kata Sandi</label>
                                        <input type="password" id="kata_sandi_confirmation" name="kata_sandi_confirmation"
                                               class="form-control" placeholder="Konfirmasi kata sandi" required>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary text-white w-100 rounded-pill py-2 fw-bold">
                                    Daftar Sekarang
                                </button>
                            </form>

                            <hr class="my-4">
                            <p class="text-center mb-0 small">
                                Sudah memiliki akun?
                                <a href="{{ route('login') }}" class="fw-bold text-primary">Masuk di sini</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
