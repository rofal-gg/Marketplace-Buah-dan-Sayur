@extends('layouts.app')

@section('title', 'Kontak & Bantuan - SegarMart')

@section('content')
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Kontak &amp; Informasi Toko</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
            <li class="breadcrumb-item active text-white">Kontak</li>
        </ol>
    </div>

    <div class="container-fluid contact py-5">
        <div class="container py-5">
            <div class="p-5 bg-light rounded">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="text-center mx-auto" style="max-width: 700px;">
                            <h2 class="text-primary">Hubungi SegarMart</h2>
                            <p class="mb-4">Butuh bantuan terkait pesanan buah &amp; sayur segar, konfirmasi pembayaran, atau informasi jadwal pengiriman? Tim kami siap melayani setiap hari pukul 06:00 – 20:00 WIB.</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="d-flex p-4 rounded bg-white h-100">
                            <i class="fas fa-map-marker-alt fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Alamat Gerai</h4>
                                <p class="mb-0">Jl. Raya Telang No. 13, Kec. Kamal, Kab. Bangkalan, Jawa Timur 69162</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="d-flex p-4 rounded bg-white h-100">
                            <i class="fas fa-envelope fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Email Layanan</h4>
                                <p class="mb-0">halo@segarmart.id</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="d-flex p-4 rounded bg-white h-100">
                            <i class="fa fa-phone-alt fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Telepon &amp; WhatsApp</h4>
                                <p class="mb-0">0812-3456-7890</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
