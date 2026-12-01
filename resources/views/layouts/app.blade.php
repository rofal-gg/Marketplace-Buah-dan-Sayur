<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'SegarMart - Toko Buah & Sayur Segar')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="buah segar, sayur segar, organik, toko online" name="keywords">
    <meta content="Sistem Informasi Toko Buah dan Sayur Segar Kelompok 13" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('template/lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet (Fruitables Bootstrap 5) -->
    <link href="{{ asset('template/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('template/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('template/css/custom.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body>

    <!-- Spinner Start -->
    <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Start -->
    <div class="container-fluid fixed-top">
        <div class="container topbar bg-primary d-none d-lg-block">
            <div class="d-flex justify-content-between">
                <div class="top-info ps-2">
                    <small class="me-3">
                        <i class="fas fa-map-marker-alt me-2 text-secondary"></i>
                        <span class="text-white">Jl. Raya Telang No. 13, Bangkalan</span>
                    </small>
                    <small class="me-3">
                        <i class="fas fa-envelope me-2 text-secondary"></i>
                        <span class="text-white">halo@segarmart.id</span>
                    </small>
                </div>
                <div class="top-link pe-2">
                    <a href="{{ route('katalog.index', ['organik' => 1]) }}" class="text-white"><small class="text-white mx-2">Produk Organik</small>/</a>
                    <a href="{{ route('katalog.index') }}" class="text-white"><small class="text-white mx-2">Gratis Ongkir Min. Rp 150rb</small>/</a>
                    <a href="{{ route('kontak') }}" class="text-white"><small class="text-white ms-2">Bantuan</small></a>
                </div>
            </div>
        </div>
        <div class="container px-0">
            <nav class="navbar navbar-light bg-white navbar-expand-xl">
                <a href="{{ route('beranda') }}" class="navbar-brand">
                    <h1 class="text-primary display-6 mb-0">SegarMart</h1>
                </a>
                <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars text-primary"></span>
                </button>
                <div class="collapse navbar-collapse bg-white" id="navbarCollapse">
                    <div class="navbar-nav mx-auto">
                        <a href="{{ route('beranda') }}" class="nav-item nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>
                        <a href="{{ route('katalog.index') }}" class="nav-item nav-link {{ request()->routeIs('katalog.*') ? 'active' : '' }}">Katalog</a>
                        @auth
                            @if (auth()->user()->isPelanggan())
                                <a href="{{ route('pesanan.index') }}" class="nav-item nav-link {{ request()->routeIs('pesanan.*') ? 'active' : '' }}">Pesanan Saya</a>
                                <a href="{{ route('alamat.index') }}" class="nav-item nav-link {{ request()->routeIs('alamat.*') ? 'active' : '' }}">Alamat</a>
                            @endif
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="nav-item nav-link">Panel Admin</a>
                            @endif
                        @endauth
                        <a href="{{ route('kontak') }}" class="nav-item nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a>
                    </div>
                    <div class="d-flex m-3 me-0 align-items-center">
                        <button class="btn-search btn border border-secondary btn-md-square rounded-circle bg-white me-3"
                                data-bs-toggle="modal" data-bs-target="#searchModal" title="Cari Produk">
                            <i class="fas fa-search text-primary"></i>
                        </button>

                        @auth
                            @if (auth()->user()->isPelanggan())
                                <a href="{{ route('keranjang.index') }}" class="position-relative me-4 my-auto text-primary" title="Keranjang Belanja">
                                    <i class="fa fa-shopping-bag fa-2x"></i>
                                    <span class="position-absolute bg-secondary rounded-circle d-flex align-items-center justify-content-center text-dark px-1 fw-bold"
                                          style="top: -5px; left: 15px; height: 20px; min-width: 20px; font-size: 0.75rem;">
                                        {{ $jumlahKeranjangNav ?? 0 }}
                                    </span>
                                </a>
                            @endif

                            <div class="dropdown">
                                <a href="#" class="my-auto dropdown-toggle text-primary d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user-circle fa-2x me-2"></i>
                                    <span class="d-none d-sm-inline fw-semibold text-dark">{{ \Illuminate\Support\Str::words(auth()->user()->nama_lengkap, 2, '') }}</span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                    <li class="px-3 py-2 border-bottom">
                                        <div class="fw-bold text-dark">{{ auth()->user()->nama_lengkap }}</div>
                                        <small class="text-muted">{{ auth()->user()->peran }}</small>
                                    </li>
                                    @if (auth()->user()->isAdmin())
                                        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin</a></li>
                                    @else
                                        <li><a class="dropdown-item" href="{{ route('keranjang.index') }}"><i class="fas fa-shopping-bag me-2"></i>Keranjang Belanja</a></li>
                                        <li><a class="dropdown-item" href="{{ route('pesanan.index') }}"><i class="fas fa-receipt me-2"></i>Riwayat Pesanan</a></li>
                                        <li><a class="dropdown-item" href="{{ route('alamat.index') }}"><i class="fas fa-map-marker-alt me-2"></i>Alamat Pengiriman</a></li>
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-sign-out-alt me-2"></i>Keluar
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill px-3 me-2">Masuk</a>
                            <a href="{{ route('register') }}" class="btn btn-primary text-white rounded-pill px-3">Daftar</a>
                        @endauth
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Modal Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content rounded-0">
                <div class="modal-header">
                    <h5 class="modal-title" id="searchModalLabel">Cari Buah &amp; Sayur Segar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body d-flex align-items-center">
                    <form action="{{ route('katalog.index') }}" method="GET" class="input-group w-75 mx-auto d-flex">
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control p-3" placeholder="Ketik nama buah, sayur, atau asal daerah..." aria-describedby="search-icon-1">
                        <button type="submit" id="search-icon-1" class="input-group-text p-3 bg-primary text-white border-primary">
                            <i class="fa fa-search"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Search End -->

    @yield('content')

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5">
        <div class="container py-5">
            <div class="pb-4 mb-4" style="border-bottom: 1px solid rgba(226, 175, 24, 0.5);">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-4">
                        <a href="{{ route('beranda') }}">
                            <h1 class="text-primary mb-0">SegarMart</h1>
                            <p class="text-secondary mb-0">Toko Buah &amp; Sayur Segar Nusantara</p>
                        </a>
                    </div>
                    <div class="col-lg-5">
                        <form action="{{ route('katalog.index') }}" method="GET" class="position-relative mx-auto">
                            <input class="form-control border-0 w-100 py-3 px-4 rounded-pill" type="search" name="q" placeholder="Cari produk segar favorit Anda...">
                            <button type="submit" class="btn btn-primary border-0 border-secondary py-3 px-4 position-absolute rounded-pill text-white" style="top: 0; right: 0;">Cari</button>
                        </form>
                    </div>
                    <div class="col-lg-3">
                        <div class="d-flex justify-content-lg-end pt-2">
                            <a class="btn btn-outline-secondary me-2 btn-md-square rounded-circle" href="#"><i class="fab fa-instagram"></i></a>
                            <a class="btn btn-outline-secondary me-2 btn-md-square rounded-circle" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-secondary me-2 btn-md-square rounded-circle" href="#"><i class="fab fa-whatsapp"></i></a>
                            <a class="btn btn-outline-secondary btn-md-square rounded-circle" href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <div class="footer-item">
                        <h4 class="text-light mb-3">Kenapa SegarMart?</h4>
                        <p class="mb-4">Kami menghadirkan buah dan sayur segar langsung dari petani lokal terpilih, dikemas higienis dan dikirim sesuai jadwal pilihan Anda.</p>
                        <a href="{{ route('katalog.index') }}" class="btn border-secondary py-2 px-4 rounded-pill text-primary">Belanja Sekarang</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex flex-column text-start footer-item">
                        <h4 class="text-light mb-3">Informasi Toko</h4>
                        <a class="btn-link" href="{{ route('beranda') }}">Beranda</a>
                        <a class="btn-link" href="{{ route('katalog.index') }}">Katalog Produk</a>
                        <a class="btn-link" href="{{ route('katalog.index', ['organik' => 1]) }}">Produk Organik</a>
                        <a class="btn-link" href="{{ route('kontak') }}">Kontak &amp; Bantuan</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex flex-column text-start footer-item">
                        <h4 class="text-light mb-3">Akun Pelanggan</h4>
                        @auth
                            @if (auth()->user()->isPelanggan())
                                <a class="btn-link" href="{{ route('keranjang.index') }}">Keranjang Belanja</a>
                                <a class="btn-link" href="{{ route('checkout.index') }}">Checkout</a>
                                <a class="btn-link" href="{{ route('pesanan.index') }}">Riwayat Pesanan</a>
                                <a class="btn-link" href="{{ route('alamat.index') }}">Alamat Pengiriman</a>
                            @else
                                <a class="btn-link" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                            @endif
                        @else
                            <a class="btn-link" href="{{ route('login') }}">Masuk Akun</a>
                            <a class="btn-link" href="{{ route('register') }}">Daftar Pelanggan</a>
                        @endauth
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-item">
                        <h4 class="text-light mb-3">Hubungi Kami</h4>
                        <p>Alamat: Jl. Raya Telang No. 13, Kamal, Bangkalan</p>
                        <p>Email: halo@segarmart.id</p>
                        <p>WhatsApp: 0812-3456-7890</p>
                        <p class="mb-2">Metode Pembayaran</p>
                        <img src="{{ asset('template/img/payment.png') }}" class="img-fluid" alt="Pembayaran">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <div class="container-fluid copyright bg-dark py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <span class="text-light"><a href="{{ route('beranda') }}"><i class="fas fa-copyright text-light me-2"></i>SegarMart - Kelompok 13 PAW</a>, Seluruh hak cipta dilindungi.</span>
                </div>
                <div class="col-md-6 my-auto text-center text-md-end text-white">
                    Template UI oleh <a class="border-bottom" href="https://htmlcodex.com" target="_blank" rel="noopener">HTML Codex</a>
                    &amp; <a class="border-bottom" href="https://themewagon.com" target="_blank" rel="noopener">ThemeWagon</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary border-3 border-primary rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="{{ asset('template/js/jquery.min.js') }}"></script>
    <script src="{{ asset('template/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('template/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('template/lib/lightbox/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('template/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('template/js/main.js') }}"></script>
    @stack('scripts')
</body>

</html>
