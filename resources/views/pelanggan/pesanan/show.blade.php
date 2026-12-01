@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $pesanan->kode_pesanan . ' - SegarMart')

@section('content')
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Detail Pesanan</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pesanan.index') }}">Pesanan Saya</a></li>
            <li class="breadcrumb-item active text-white">{{ $pesanan->kode_pesanan }}</li>
        </ol>
    </div>

    <div class="container-fluid py-5">
        <div class="container py-5">
            @include('partials.alerts')

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <h3 class="fw-bold mb-1">Kode Pesanan: {{ $pesanan->kode_pesanan }}</h3>
                    <small class="text-muted">Dipesan pada {{ $pesanan->dibuat_pada?->format('d M Y, H:i') }} WIB</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge {{ $infoBayar['badge'] }} fs-6 px-3 py-2">Pembayaran: {{ $infoBayar['label'] }}</span>
                    <span class="badge {{ $infoStatus['badge'] }} fs-6 px-3 py-2">Status: {{ $infoStatus['label'] }}</span>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-3 mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">Item Pesanan</h5>
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>Harga Satuan</th>
                                            <th>Jumlah</th>
                                            <th class="text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pesanan->items as $item)
                                            <tr>
                                                <td>
                                                    <strong>{{ $item->nama_produk }}</strong>
                                                    <small class="d-block text-muted">Satuan: {{ $item->satuan }}</small>
                                                </td>
                                                <td>{{ @rupiah($item->harga_satuan) }}</td>
                                                <td>{{ $item->jumlah }} {{ $item->satuan }}</td>
                                                <td class="text-end fw-bold">{{ @rupiah($item->total_harga) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">Alamat &amp; Pengiriman</h5>
                            @if ($pesanan->alamat)
                                <p class="mb-1"><strong>{{ $pesanan->alamat->nama_penerima }}</strong> ({{ $pesanan->alamat->no_hp }})</p>
                                <p class="text-muted mb-2">{{ $pesanan->alamat->ringkasanAlamat() }}</p>
                                @if ($pesanan->alamat->patokan)
                                    <p class="small text-muted mb-2">Patokan: {{ $pesanan->alamat->patokan }}</p>
                                @endif
                            @endif
                            <hr>
                            <div class="row g-2 small">
                                <div class="col-md-6">
                                    <strong>Jenis Pengiriman:</strong> {{ $infoKirim['label'] ?? $pesanan->jenis_pengiriman }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Jadwal Antar:</strong> {{ $pesanan->jadwal_antar }}
                                </div>
                                @if ($pesanan->catatan_pengiriman)
                                    <div class="col-12 mt-2">
                                        <strong>Catatan:</strong> {{ $pesanan->catatan_pengiriman }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-3 mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">Ringkasan Pembayaran</h5>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span>{{ @rupiah($pesanan->subtotal) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Ongkos Kirim</span>
                                <span>{{ $ongkirLabel }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold">Total Bayar</span>
                                <h4 class="fw-bold text-primary mb-0">{{ @rupiah($pesanan->total_bayar) }}</h4>
                            </div>

                            <div class="bg-light p-3 rounded small mb-3">
                                <div class="fw-bold text-dark mb-1">Metode: {{ $infoMetode['label'] ?? $pesanan->metode_pembayaran }}</div>
                                @if ($infoMetode)
                                    <div class="text-muted">{{ $infoMetode['instruksi'] }}</div>
                                @endif
                                @if ($pesanan->dibayar_pada)
                                    <div class="text-success mt-2 fw-semibold">
                                        Dibayar pada {{ $pesanan->dibayar_pada->format('d M Y, H:i') }}
                                    </div>
                                @endif
                            </div>

                            @if ($pesanan->bisaDibatalkan())
                                <form action="{{ route('pesanan.batal', $pesanan) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger w-100 rounded-pill fw-bold">
                                        <i class="fas fa-times-circle me-1"></i> Batalkan Pesanan
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('pesanan.index') }}" class="btn btn-outline-secondary w-100 rounded-pill mt-2">
                                Kembali ke Daftar Pesanan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
