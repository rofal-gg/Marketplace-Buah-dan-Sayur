@extends('layouts.app')

@section('title', 'Alamat Pengiriman - SegarMart')

@section('content')
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Alamat Pengiriman</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
            <li class="breadcrumb-item active text-white">Alamat Pengiriman</li>
        </ol>
    </div>

    <div class="container-fluid py-5">
        <div class="container py-5">
            @include('partials.alerts')

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h2 class="mb-1">Daftar Alamat Saya</h2>
                    <p class="text-muted mb-0">Kelola alamat pengiriman untuk memudahkan proses checkout.</p>
                </div>
                <a href="{{ route('alamat.create') }}" class="btn btn-primary text-white rounded-pill px-4 py-2 fw-bold">
                    <i class="fas fa-plus me-2"></i>Tambah Alamat Baru
                </a>
            </div>

            @if ($daftarAlamat->isEmpty())
                <div class="bg-light rounded p-5 text-center">
                    <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                    <h5>Belum Ada Alamat Tersimpan</h5>
                    <p class="text-muted mb-4">Tambahkan alamat pengiriman Anda agar proses checkout lebih cepat.</p>
                    <a href="{{ route('alamat.create') }}" class="btn btn-primary text-white rounded-pill px-4">Tambah Alamat Sekarang</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($daftarAlamat as $alamat)
                        <div class="col-md-6">
                            <div class="card h-100 shadow-sm {{ $alamat->alamat_utama ? 'border-primary border-2' : 'border' }}">
                                <div class="card-body p-4 d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <span class="badge bg-secondary text-dark me-1">{{ $alamat->label }}</span>
                                            @if ($alamat->alamat_utama)
                                                <span class="badge bg-primary text-white"><i class="fas fa-check me-1"></i>Alamat Utama</span>
                                            @endif
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('alamat.edit', $alamat) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                                <i class="fas fa-edit me-1"></i>Ubah
                                            </a>
                                            <form action="{{ route('alamat.destroy', $alamat) }}" method="POST"
                                                  onsubmit="return confirm('Hapus alamat ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <h5 class="fw-bold text-dark mt-2 mb-1">{{ $alamat->nama_penerima }}</h5>
                                    <p class="text-muted small mb-2"><i class="fas fa-phone-alt me-1 text-primary"></i>{{ $alamat->no_hp }}</p>
                                    <p class="mb-2">{{ $alamat->ringkasanAlamat() }}</p>
                                    @if ($alamat->patokan)
                                        <p class="small text-muted mb-3"><i class="fas fa-info-circle me-1"></i>Patokan: {{ $alamat->patokan }}</p>
                                    @endif

                                    @if (! $alamat->alamat_utama)
                                        <div class="mt-auto pt-2">
                                            <form action="{{ route('alamat.utama', $alamat) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm border-secondary rounded-pill text-primary px-3">
                                                    Jadikan Alamat Utama
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
