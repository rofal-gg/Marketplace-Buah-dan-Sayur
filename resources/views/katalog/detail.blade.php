@extends('layouts.app')

@section('title', $produk->nama . ' - SegarMart')

@section('content')
    <!-- Single Page Header start -->
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Detail Produk</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('katalog.index') }}">Katalog</a></li>
            <li class="breadcrumb-item active text-white">{{ $produk->nama }}</li>
        </ol>
    </div>
    <!-- Single Page Header End -->

    <!-- Single Product Start -->
    <div class="container-fluid py-5 mt-3">
        <div class="container py-5">
            @include('partials.alerts')
            <div class="row g-4 mb-5">
                <div class="col-lg-8 col-xl-9">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="border rounded overflow-hidden">
                                <img src="{{ $produk->gambar_url }}" class="img-fluid rounded product-detail-img" alt="{{ $produk->nama }}">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-secondary text-dark px-3 py-2">{{ $produk->kategori?->nama ?? 'Umum' }}</span>
                                @if ($produk->organik)
                                    <span class="badge bg-primary text-white px-3 py-2">
                                        <i class="fas fa-leaf me-1"></i>Organik
                                    </span>
                                @endif
                            </div>
                            <h3 class="fw-bold mb-2">{{ $produk->nama }}</h3>
                            <p class="text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i> Asal Daerah: <strong>{{ $produk->asal_daerah }}</strong>
                            </p>
                            <h4 class="fw-bold text-primary mb-3">
                                {{ @rupiah($produk->harga) }}
                                <small class="fs-6 fw-normal text-muted">/ {{ $produk->satuan }}</small>
                            </h4>

                            <div class="mb-3">
                                @if ($produk->stok > 0)
                                    <span class="badge bg-success px-3 py-2">
                                        <i class="fas fa-check-circle me-1"></i>Stok Tersedia: {{ $produk->formatStok() }} {{ $produk->satuan }}
                                    </span>
                                @else
                                    <span class="badge bg-danger px-3 py-2">
                                        <i class="fas fa-times-circle me-1"></i>Stok Habis
                                    </span>
                                @endif
                            </div>

                            <p class="mb-4">{{ $produk->deskripsi ?: 'Produk segar berkualitas langsung dari petani pilihan.' }}</p>

                            @auth
                                @if (auth()->user()->isPelanggan())
                                    @if ($produk->stok > 0)
                                        <form action="{{ route('keranjang.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                                            <div class="d-flex align-items-center gap-3 mb-4">
                                                <div class="input-group quantity" style="width: 130px;">
                                                    <div class="input-group-btn">
                                                        <button type="button" class="btn btn-sm btn-minus rounded-circle bg-light border">
                                                            <i class="fa fa-minus"></i>
                                                        </button>
                                                    </div>
                                                    <input type="number" name="jumlah" step="0.5" min="1" max="{{ $produk->stok }}"
                                                           class="form-control form-control-sm text-center border-0" value="1">
                                                    <div class="input-group-btn">
                                                        <button type="button" class="btn btn-sm btn-plus rounded-circle bg-light border">
                                                            <i class="fa fa-plus"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <span class="text-muted small">{{ $produk->satuan }}</span>
                                            </div>
                                            <button type="submit" class="btn border border-secondary rounded-pill px-4 py-2 text-primary fw-bold">
                                                <i class="fa fa-shopping-bag me-2 text-primary"></i> Tambah ke Keranjang
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-secondary rounded-pill px-4 py-2 disabled" disabled>
                                            Stok Sedang Habis
                                        </button>
                                    @endif
                                @else
                                    <div class="alert alert-info small">
                                        Anda masuk sebagai Admin. Gunakan akun Pelanggan untuk berbelanja.
                                    </div>
                                @endif
                            @else
                                <div class="alert alert-light border">
                                    Ingin memesan produk ini?
                                    <a href="{{ route('login') }}" class="fw-bold text-primary">Masuk</a> atau
                                    <a href="{{ route('register') }}" class="fw-bold text-primary">Daftar Akun</a> untuk menambahkan ke keranjang.
                                </div>
                            @endauth
                        </div>

                        <div class="col-lg-12 mt-5">
                            <nav>
                                <div class="nav nav-tabs mb-3">
                                    <button class="nav-link active border-white border-bottom-0" type="button" role="tab"
                                            id="nav-detail-tab" data-bs-toggle="tab" data-bs-target="#nav-detail">Spesifikasi Produk</button>
                                    <button class="nav-link border-white border-bottom-0" type="button" role="tab"
                                            id="nav-kirim-tab" data-bs-toggle="tab" data-bs-target="#nav-kirim">Informasi Pengiriman</button>
                                </div>
                            </nav>
                            <div class="tab-content mb-5">
                                <div class="tab-pane active" id="nav-detail" role="tabpanel">
                                    <p>{{ $produk->deskripsi ?: 'Buah dan sayuran segar pilihan yang dikemas rapi dan higienis.' }}</p>
                                    <div class="row g-4 mt-2">
                                        <div class="col-md-8">
                                            <div class="row bg-light align-items-center py-2 px-3 rounded-top">
                                                <div class="col-6 fw-semibold">Kategori</div>
                                                <div class="col-6">{{ $produk->kategori?->nama ?? '-' }}</div>
                                            </div>
                                            <div class="row align-items-center py-2 px-3">
                                                <div class="col-6 fw-semibold">Satuan Jual</div>
                                                <div class="col-6">{{ $produk->satuan }}</div>
                                            </div>
                                            <div class="row bg-light align-items-center py-2 px-3">
                                                <div class="col-6 fw-semibold">Asal Daerah</div>
                                                <div class="col-6">{{ $produk->asal_daerah }}</div>
                                            </div>
                                            <div class="row align-items-center py-2 px-3">
                                                <div class="col-6 fw-semibold">Status Organik</div>
                                                <div class="col-6">{{ $produk->organik ? 'Ya (Organik)' : 'Konvensional Segar' }}</div>
                                            </div>
                                            <div class="row bg-light align-items-center py-2 px-3 rounded-bottom">
                                                <div class="col-6 fw-semibold">Stok Saat Ini</div>
                                                <div class="col-6">{{ $produk->formatStok() }} {{ $produk->satuan }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="nav-kirim" role="tabpanel">
                                    <p>Tersedia layanan pengiriman <strong>Instan (2-3 Jam)</strong>, <strong>Same Day</strong>, <strong>Reguler</strong> (gratis ongkir untuk belanja minimal Rp 150.000), serta <strong>Ambil di Toko</strong>. Anda juga dapat memilih jadwal antar Pagi, Siang, atau Sore saat checkout.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-xl-3">
                    <div class="bg-light p-4 rounded mb-4">
                        <h4 class="mb-3">Kategori Produk</h4>
                        <ul class="list-unstyled fruite-categorie mb-0">
                            @foreach ($daftarKategori as $kat)
                                <li>
                                    <div class="d-flex justify-content-between fruite-name">
                                        <a href="{{ route('katalog.index', ['kategori' => $kat->slug]) }}">
                                            <i class="fas fa-leaf me-2"></i>{{ $kat->nama }}
                                        </a>
                                        <span>({{ $kat->produk_count }})</span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="position-relative">
                        <img src="{{ asset('template/img/banner-fruits.jpg') }}" class="img-fluid w-100 rounded" alt="SegarMart">
                        <div class="position-absolute" style="top: 50%; right: 15px; transform: translateY(-50%);">
                            <h3 class="text-secondary fw-bold">Segar<br>Setiap<br>Hari</h3>
                        </div>
                    </div>
                </div>
            </div>

            @if ($produkTerkait->isNotEmpty())
                <h2 class="fw-bold mb-4">Produk Terkait</h2>
                <div class="row g-4">
                    @foreach ($produkTerkait->take(4) as $terkait)
                        <div class="col-md-6 col-lg-3">
                            @include('partials.produk-card', ['produk' => $terkait])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    <!-- Single Product End -->
@endsection
