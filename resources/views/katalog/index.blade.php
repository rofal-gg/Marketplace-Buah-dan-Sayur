@extends('layouts.app')

@section('title', 'Katalog Produk - SegarMart')

@section('content')
    <!-- Single Page Header start -->
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Katalog Buah &amp; Sayur</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
            <li class="breadcrumb-item active text-white">Katalog</li>
        </ol>
    </div>
    <!-- Single Page Header End -->

    <!-- Fruits Shop Start-->
    <div class="container-fluid fruite py-5">
        <div class="container py-5">
            @include('partials.alerts')
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <h1 class="mb-0">Katalog Produk Segar</h1>
                <span class="text-muted">Menampilkan {{ $daftarProduk->total() }} produk aktif</span>
            </div>

            <div class="row g-4">
                <div class="col-lg-12">
                    <form action="{{ route('katalog.index') }}" method="GET" id="filterForm">
                        @if ($slugKategoriAktif)
                            <input type="hidden" name="kategori" value="{{ $slugKategoriAktif }}">
                        @endif
                        <div class="row g-4 mb-4 align-items-center">
                            <div class="col-xl-4">
                                <div class="input-group w-100 mx-auto d-flex">
                                    <input type="search" name="q" value="{{ $kataKunci }}" class="form-control p-3" placeholder="Cari nama buah, sayur, asal daerah...">
                                    <button type="submit" class="input-group-text p-3 bg-primary text-white border-primary">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-xl-4">
                                <div class="form-check form-switch bg-light rounded p-3 ps-5">
                                    <input class="form-check-input" type="checkbox" id="filterOrganik" name="organik" value="1"
                                           {{ $hanyaOrganik ? 'checked' : '' }} onchange="this.form.submit()">
                                    <label class="form-check-label fw-semibold text-dark" for="filterOrganik">
                                        <i class="fas fa-leaf text-primary me-1"></i> Hanya Produk Organik
                                    </label>
                                </div>
                            </div>
                            <div class="col-xl-4">
                                <div class="bg-light px-3 py-3 rounded d-flex justify-content-between align-items-center">
                                    <label for="urut" class="mb-0 me-2 text-nowrap">Urutkan:</label>
                                    <select id="urut" name="urut" class="border-0 form-select bg-light" onchange="this.form.submit()">
                                        <option value="terbaru" {{ $urutAktif === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                                        <option value="termurah" {{ $urutAktif === 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
                                        <option value="termahal" {{ $urutAktif === 'termahal' ? 'selected' : '' }}>Harga Termahal</option>
                                        <option value="nama" {{ $urutAktif === 'nama' ? 'selected' : '' }}>Nama (A-Z)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="row g-4">
                        <div class="col-lg-3">
                            <div class="row g-4">
                                <div class="col-lg-12">
                                    <div class="mb-3 bg-light p-4 rounded">
                                        <h4 class="mb-3">Kategori</h4>
                                        <ul class="list-unstyled fruite-categorie mb-0">
                                            <li>
                                                <div class="d-flex justify-content-between fruite-name">
                                                    <a href="{{ route('katalog.index', array_filter(['q' => $kataKunci, 'organik' => $hanyaOrganik ? 1 : null, 'urut' => $urutAktif])) }}"
                                                       class="{{ ! $slugKategoriAktif ? 'fw-bold text-secondary' : '' }}">
                                                        <i class="fas fa-apple-alt me-2"></i>Semua Kategori
                                                    </a>
                                                </div>
                                            </li>
                                            @foreach ($daftarKategori as $kat)
                                                <li>
                                                    <div class="d-flex justify-content-between fruite-name">
                                                        <a href="{{ route('katalog.index', array_filter(['kategori' => $kat->slug, 'q' => $kataKunci, 'organik' => $hanyaOrganik ? 1 : null, 'urut' => $urutAktif])) }}"
                                                           class="{{ $slugKategoriAktif === $kat->slug ? 'fw-bold text-secondary' : '' }}">
                                                            <i class="fas fa-leaf me-2"></i>{{ $kat->nama }}
                                                        </a>
                                                        <span>({{ $kat->produk_count }})</span>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                        @if ($kataKunci || $slugKategoriAktif || $hanyaOrganik)
                                            <div class="mt-3 pt-3 border-top">
                                                <a href="{{ route('katalog.index') }}" class="btn btn-sm btn-outline-secondary w-100 rounded-pill">
                                                    Reset Filter
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="position-relative">
                                        <img src="{{ asset('template/img/banner-fruits.jpg') }}" class="img-fluid w-100 rounded" alt="Buah Segar">
                                        <div class="position-absolute" style="top: 50%; right: 15px; transform: translateY(-50%);">
                                            <h3 class="text-secondary fw-bold">Panen<br>Segar<br>Setiap Hari</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-9">
                            <div class="row g-4">
                                @forelse ($daftarProduk as $produk)
                                    <div class="col-md-6 col-lg-6 col-xl-4">
                                        @include('partials.produk-card', ['produk' => $produk])
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="alert alert-light border text-center p-5 rounded">
                                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                                            <h5>Produk Tidak Ditemukan</h5>
                                            <p class="text-muted mb-3">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                                            <a href="{{ route('katalog.index') }}" class="btn btn-primary text-white rounded-pill px-4">Lihat Semua Produk</a>
                                        </div>
                                    </div>
                                @endforelse

                                @if ($daftarProduk->hasPages())
                                    <div class="col-12">
                                        <div class="d-flex justify-content-center mt-4">
                                            {{ $daftarProduk->links() }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Fruits Shop End-->
@endsection
