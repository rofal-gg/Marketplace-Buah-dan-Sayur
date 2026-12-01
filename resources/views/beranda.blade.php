@extends('layouts.app')

@section('title', 'SegarMart - Toko Buah & Sayur Segar Online')

@section('content')
    <!-- Hero Start -->
    <div class="container-fluid py-5 mb-5 hero-header">
        <div class="container py-5">
            @include('partials.alerts')
            <div class="row g-5 align-items-center">
                <div class="col-md-12 col-lg-7">
                    <h4 class="mb-3 text-secondary">100% Segar Langsung dari Kebun</h4>
                    <h1 class="mb-5 display-3 text-primary">Buah &amp; Sayur Segar Pilihan Keluarga</h1>
                    <form action="{{ route('katalog.index') }}" method="GET" class="position-relative mx-auto">
                        <input class="form-control border-2 border-secondary w-75 py-3 px-4 rounded-pill"
                               type="search" name="q" placeholder="Cari apel, jeruk, brokoli, tomat...">
                        <button type="submit"
                                class="btn btn-primary border-2 border-secondary py-3 px-4 position-absolute rounded-pill text-white h-100"
                                style="top: 0; right: 25%;">Cari Sekarang</button>
                    </form>
                </div>
                <div class="col-md-12 col-lg-5">
                    <div id="carouselId" class="carousel slide position-relative" data-bs-ride="carousel">
                        <div class="carousel-inner" role="listbox">
                            <div class="carousel-item active rounded">
                                <img src="{{ asset('template/img/hero-img-1.png') }}" class="img-fluid w-100 h-100 bg-secondary rounded" alt="Buah Segar">
                                <a href="{{ route('katalog.index', ['kategori' => 'buah-segar']) }}" class="btn px-4 py-2 text-white rounded">Buah Segar</a>
                            </div>
                            <div class="carousel-item rounded">
                                <img src="{{ asset('template/img/hero-img-2.jpg') }}" class="img-fluid w-100 h-100 rounded" alt="Sayuran Segar">
                                <a href="{{ route('katalog.index', ['kategori' => 'sayuran-hijau']) }}" class="btn px-4 py-2 text-white rounded">Sayur Organik</a>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Sebelumnya</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Berikutnya</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->

    <!-- Featurs Section Start -->
    <div class="container-fluid featurs py-5">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="featurs-item text-center rounded bg-light p-4 h-100">
                        <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                            <i class="fas fa-car-side fa-3x text-white"></i>
                        </div>
                        <div class="featurs-content text-center">
                            <h5>Gratis Ongkir</h5>
                            <p class="mb-0">Pengiriman kurir toko gratis min. belanja Rp 150.000</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="featurs-item text-center rounded bg-light p-4 h-100">
                        <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                            <i class="fas fa-leaf fa-3x text-white"></i>
                        </div>
                        <div class="featurs-content text-center">
                            <h5>Jaminan Kesegaran</h5>
                            <p class="mb-0">Dipanen setiap pagi langsung dari petani mitra</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="featurs-item text-center rounded bg-light p-4 h-100">
                        <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                            <i class="fas fa-clock fa-3x text-white"></i>
                        </div>
                        <div class="featurs-content text-center">
                            <h5>Pilih Jadwal Antar</h5>
                            <p class="mb-0">Tersedia slot pengiriman Pagi, Siang, dan Sore</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="featurs-item text-center rounded bg-light p-4 h-100">
                        <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                            <i class="fas fa-shield-alt fa-3x text-white"></i>
                        </div>
                        <div class="featurs-content text-center">
                            <h5>Pembayaran Fleksibel</h5>
                            <p class="mb-0">Mendukung Transfer Bank, QRIS, E-Wallet &amp; COD</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Featurs Section End -->

    <!-- Produk Kami Start -->
    <div class="container-fluid fruite py-5">
        <div class="container py-5">
            <div class="tab-class text-center">
                <div class="row g-4 align-items-center mb-4">
                    <div class="col-lg-4 text-start">
                        <h1 class="mb-0">Produk Segar Kami</h1>
                    </div>
                    <div class="col-lg-8 text-end">
                        <ul class="nav nav-pills d-inline-flex text-center mb-2">
                            <li class="nav-item">
                                <a class="d-flex m-2 py-2 bg-light rounded-pill active" data-bs-toggle="pill" href="#tab-semua">
                                    <span class="text-dark" style="width: 130px;">Semua Produk</span>
                                </a>
                            </li>
                            @foreach ($daftarKategori as $kat)
                                <li class="nav-item">
                                    <a class="d-flex m-2 py-2 bg-light rounded-pill" data-bs-toggle="pill" href="#tab-kat-{{ $kat->id }}">
                                        <span class="text-dark" style="width: 140px;">{{ $kat->nama }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="tab-content text-start">
                    <div id="tab-semua" class="tab-pane fade show p-0 active">
                        <div class="row g-4">
                            @forelse ($produkUtama as $produk)
                                <div class="col-md-6 col-lg-4 col-xl-3">
                                    @include('partials.produk-card', ['produk' => $produk])
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert-light border text-center py-5">Belum ada produk tersedia.</div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                    @foreach ($daftarKategori as $kat)
                        <div id="tab-kat-{{ $kat->id }}" class="tab-pane fade show p-0">
                            <div class="row g-4">
                                @php
                                    $produkKategori = $produkUtama->where('kategori_id', $kat->id);
                                @endphp
                                @forelse ($produkKategori as $produk)
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        @include('partials.produk-card', ['produk' => $produk])
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="alert alert-light border text-center py-4">
                                            Lihat produk kategori {{ $kat->nama }} di halaman <a href="{{ route('katalog.index', ['kategori' => $kat->slug]) }}">Katalog</a>.
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-5 text-center">
                    <a href="{{ route('katalog.index') }}" class="btn border border-secondary rounded-pill px-5 py-3 text-primary fw-bold">
                        Lihat Semua Katalog <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Produk Kami End -->

    <!-- Featurs Promo Cards Start -->
    <div class="container-fluid service py-5">
        <div class="container py-5">
            <div class="row g-4 justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('katalog.index', ['kategori' => 'buah-segar']) }}">
                        <div class="service-item bg-secondary rounded border border-secondary">
                            <img src="{{ asset('template/img/featur-1.jpg') }}" class="img-fluid rounded-top w-100" alt="Apel Segar">
                            <div class="px-4 rounded-bottom">
                                <div class="service-content bg-primary text-center p-4 rounded">
                                    <h5 class="text-white">Apel &amp; Jeruk Segar</h5>
                                    <h3 class="mb-0">Panen Harian</h3>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('katalog.index', ['organik' => 1]) }}">
                        <div class="service-item bg-dark rounded border border-dark">
                            <img src="{{ asset('template/img/featur-2.jpg') }}" class="img-fluid rounded-top w-100" alt="Buah Organik">
                            <div class="px-4 rounded-bottom">
                                <div class="service-content bg-light text-center p-4 rounded">
                                    <h5 class="text-primary">Pilihan Organik</h5>
                                    <h3 class="mb-0">Bebas Pestisida</h3>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('katalog.index', ['kategori' => 'sayuran-hijau']) }}">
                        <div class="service-item bg-primary rounded border border-primary">
                            <img src="{{ asset('template/img/featur-3.jpg') }}" class="img-fluid rounded-top w-100" alt="Sayuran Segar">
                            <div class="px-4 rounded-bottom">
                                <div class="service-content bg-secondary text-center p-4 rounded">
                                    <h5 class="text-white">Sayuran Eksotis</h5>
                                    <h3 class="mb-0">Kirim Hari Ini</h3>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Featurs Promo Cards End -->

    <!-- Produk Organik Carousel Start -->
    @if ($produkOrganik->isNotEmpty())
        <div class="container-fluid vesitable py-5">
            <div class="container py-5">
                <h1 class="mb-0">Pilihan Organik &amp; Segar</h1>
                <div class="owl-carousel vegetable-carousel justify-content-center">
                    @foreach ($produkOrganik as $produk)
                        <div class="border border-primary rounded position-relative vesitable-item bg-white">
                            <div class="vesitable-img">
                                <a href="{{ route('katalog.detail', $produk) }}">
                                    <img src="{{ $produk->gambar_url }}" class="img-fluid w-100 rounded-top" alt="{{ $produk->nama }}">
                                </a>
                            </div>
                            <div class="text-white bg-primary px-3 py-1 rounded position-absolute" style="top: 10px; right: 10px;">
                                {{ $produk->kategori?->nama ?? 'Organik' }}
                            </div>
                            <div class="p-4 rounded-bottom">
                                <a href="{{ route('katalog.detail', $produk) }}" class="text-dark">
                                    <h5>{{ $produk->nama }}</h5>
                                </a>
                                <p class="small text-muted mb-2">{{ $produk->asal_daerah }}</p>
                                <div class="d-flex justify-content-between align-items-center flex-lg-wrap gap-2">
                                    <p class="text-dark fs-5 fw-bold mb-0">{{ @rupiah($produk->harga) }} / {{ $produk->satuan }}</p>
                                    <a href="{{ route('katalog.detail', $produk) }}" class="btn border border-secondary rounded-pill px-3 text-primary">
                                        <i class="fa fa-shopping-bag me-1 text-primary"></i> Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
    <!-- Produk Organik Carousel End -->

    <!-- Banner Section Start -->
    <div class="container-fluid banner bg-secondary my-5">
        <div class="container py-5">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="py-4">
                        <h1 class="display-3 text-white">Buah Eksotis Segar</h1>
                        <p class="fw-normal display-5 text-dark mb-4">Tersedia di SegarMart</p>
                        <p class="mb-4 text-dark">Belanja kebutuhan buah dan sayuran dapur keluarga lebih mudah. Pilih alamat, tentukan jadwal antar Pagi, Siang, atau Sore sesuai waktu luang Anda.</p>
                        <a href="{{ route('katalog.index') }}" class="banner-btn btn border-2 border-white rounded-pill text-dark py-3 px-5">BELANJA SEKARANG</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="{{ asset('template/img/baner-1.png') }}" class="img-fluid w-100 rounded" alt="Buah Segar SegarMart">
                        <div class="d-flex align-items-center justify-content-center bg-white rounded-circle position-absolute" style="width: 140px; height: 140px; top: 0; left: 0;">
                            <h1 style="font-size: 64px;" class="mb-0">100</h1>
                            <div class="d-flex flex-column">
                                <span class="h2 mb-0">%</span>
                                <span class="h6 text-muted mb-0">Segar</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner Section End -->

    <!-- Produk Pilihan Hemat Start -->
    @if ($produkTerlaris->isNotEmpty())
        <div class="container-fluid py-5">
            <div class="container py-5">
                <div class="text-center mx-auto mb-5" style="max-width: 700px;">
                    <h1 class="display-4">Rekomendasi Hemat</h1>
                    <p>Produk segar pilihan dengan harga terbaik langsung dari petani daerah di seluruh Indonesia.</p>
                </div>
                <div class="row g-4">
                    @foreach ($produkTerlaris as $item)
                        <div class="col-lg-6 col-xl-4">
                            <div class="p-4 rounded bg-light h-100">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <img src="{{ $item->gambar_url }}" class="img-fluid rounded-circle w-100" style="height: 140px; object-fit: cover;" alt="{{ $item->nama }}">
                                    </div>
                                    <div class="col-6">
                                        <a href="{{ route('katalog.detail', $item) }}" class="h5 text-dark d-block">{{ $item->nama }}</a>
                                        <small class="text-muted d-block mb-2">{{ $item->asal_daerah }}</small>
                                        <div class="d-flex my-2">
                                            @for ($i = 0; $i < 5; $i++)
                                                <i class="fas fa-star text-primary"></i>
                                            @endfor
                                        </div>
                                        <h5 class="mb-3 text-primary">{{ @rupiah($item->harga) }}/{{ $item->satuan }}</h5>
                                        <a href="{{ route('katalog.detail', $item) }}" class="btn border border-secondary rounded-pill px-3 text-primary">
                                            <i class="fa fa-shopping-bag me-1 text-primary"></i> Beli
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
    <!-- Produk Pilihan Hemat End -->
@endsection
