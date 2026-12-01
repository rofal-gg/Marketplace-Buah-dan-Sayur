<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Panel Admin - SegarMart')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="{{ asset('template/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template/css/custom.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Desktop -->
            <aside class="col-lg-3 col-xl-2 d-none d-lg-flex flex-column p-3 admin-sidebar text-white">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center mb-4 text-white text-decoration-none">
                    <i class="fas fa-leaf fa-lg text-primary me-2"></i>
                    <div>
                        <div class="fs-5 fw-bold">SegarMart</div>
                        <small class="text-white-50">Panel Admin</small>
                    </div>
                </a>
                <ul class="nav nav-pills flex-column mb-auto">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.kategori.index') }}" class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                            <i class="fas fa-tags me-2"></i>Kategori
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.produk.index') }}" class="nav-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                            <i class="fas fa-apple-alt me-2"></i>Produk &amp; Stok
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.pesanan.index') }}" class="nav-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
                            <i class="fas fa-shopping-basket me-2"></i>Pesanan Masuk
                        </a>
                    </li>
                </ul>
                <hr class="border-secondary">
                <a href="{{ route('beranda') }}" class="btn btn-outline-light btn-sm mb-2">
                    <i class="fas fa-store me-1"></i> Lihat Toko
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm w-100">
                        <i class="fas fa-sign-out-alt me-1"></i> Keluar
                    </button>
                </form>
            </aside>

            <!-- Main Content -->
            <div class="col-lg-9 col-xl-10 px-0 d-flex flex-column min-vh-100">
                <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4 py-3 shadow-sm">
                    <div class="d-flex align-items-center justify-content-between w-100">
                        <div class="d-flex align-items-center">
                            <button class="btn btn-outline-primary d-lg-none me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileSidebar">
                                <i class="fas fa-bars"></i>
                            </button>
                            <h5 class="mb-0 fw-bold text-dark">@yield('page_title', 'Dashboard Admin')</h5>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="text-muted small d-none d-sm-inline">
                                <i class="fas fa-user-shield text-primary me-1"></i>{{ auth()->user()->nama_lengkap }}
                            </span>
                            <a href="{{ route('beranda') }}" class="btn btn-sm btn-outline-secondary d-lg-none">Toko</a>
                        </div>
                    </div>
                </nav>

                <main class="p-4 flex-grow-1">
                    @include('partials.alerts')
                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    <!-- Offcanvas Sidebar Mobile -->
    <div class="offcanvas offcanvas-start admin-sidebar text-white" tabindex="-1" id="adminMobileSidebar">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title text-white"><i class="fas fa-leaf text-primary me-2"></i>SegarMart Admin</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <ul class="nav nav-pills flex-column mb-auto">
                <li><a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                <li><a href="{{ route('admin.kategori.index') }}" class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"><i class="fas fa-tags me-2"></i>Kategori</a></li>
                <li><a href="{{ route('admin.produk.index') }}" class="nav-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}"><i class="fas fa-apple-alt me-2"></i>Produk &amp; Stok</a></li>
                <li><a href="{{ route('admin.pesanan.index') }}" class="nav-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}"><i class="fas fa-shopping-basket me-2"></i>Pesanan Masuk</a></li>
            </ul>
            <hr class="border-secondary">
            <a href="{{ route('beranda') }}" class="btn btn-outline-light btn-sm mb-2">Lihat Toko</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm w-100">Keluar</button>
            </form>
        </div>
    </div>

    <script src="{{ asset('template/js/jquery.min.js') }}"></script>
    <script src="{{ asset('template/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>

</html>
