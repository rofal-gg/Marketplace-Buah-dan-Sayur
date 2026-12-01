@extends('layouts.app')

@section('title', 'Masuk Akun - SegarMart')

@section('content')
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Masuk ke SegarMart</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
            <li class="breadcrumb-item active text-white">Masuk</li>
        </ol>
    </div>

    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-5">
                    @include('partials.alerts')
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body p-4 p-md-5">
                            <div class="text-center mb-4">
                                <i class="fas fa-leaf fa-2x text-primary mb-2"></i>
                                <h3 class="fw-bold">Selamat Datang Kembali</h3>
                                <p class="text-muted small mb-0">Masuk untuk melanjutkan belanja buah &amp; sayur segar</p>
                            </div>

                            <form action="{{ route('login') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">Email</label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                                           class="form-control @error('email') is-invalid @enderror"
                                           placeholder="nama@email.com" required autofocus>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="kata_sandi" class="form-label fw-semibold">Kata Sandi</label>
                                    <input type="password" id="kata_sandi" name="kata_sandi"
                                           class="form-control @error('kata_sandi') is-invalid @enderror"
                                           placeholder="Masukkan kata sandi" required>
                                    @error('kata_sandi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary text-white w-100 rounded-pill py-2 fw-bold">
                                    Masuk Sekarang
                                </button>
                            </form>

                            <hr class="my-4">
                            <p class="text-center mb-3 small">
                                Belum punya akun?
                                <a href="{{ route('register') }}" class="fw-bold text-primary">Daftar Pelanggan Baru</a>
                            </p>

                            <div class="bg-light rounded p-3 small text-muted">
                                <div class="fw-bold text-dark mb-1"><i class="fas fa-info-circle text-primary me-1"></i>Akun Demo (Seeder):</div>
                                <div><strong>Pelanggan:</strong> budi@segarmart.test / password123</div>
                                <div><strong>Admin:</strong> admin@segarmart.test / password123</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
