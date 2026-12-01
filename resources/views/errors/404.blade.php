@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan - SegarMart')

@section('content')
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">404 Halaman Tidak Ditemukan</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
            <li class="breadcrumb-item active text-white">404</li>
        </ol>
    </div>

    <div class="container-fluid py-5">
        <div class="container py-5 text-center">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <i class="bi bi-exclamation-triangle display-1 text-secondary"></i>
                    <h1 class="display-1">404</h1>
                    <h2 class="mb-4">Halaman Tidak Ditemukan</h2>
                    <p class="mb-4">Maaf, halaman atau produk yang Anda cari tidak tersedia atau sudah dinonaktifkan.</p>
                    <a class="btn border-secondary rounded-pill py-3 px-5 text-primary fw-bold" href="{{ route('beranda') }}">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
