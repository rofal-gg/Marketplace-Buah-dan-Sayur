@extends('layouts.app')

@section('title', 'Riwayat Pesanan - SegarMart')

@section('content')
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Riwayat Pesanan Saya</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
            <li class="breadcrumb-item active text-white">Riwayat Pesanan</li>
        </ol>
    </div>

    <div class="container-fluid py-5">
        <div class="container py-5">
            @include('partials.alerts')

            @if ($daftarPesanan->isEmpty())
                <div class="bg-light rounded p-5 text-center">
                    <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                    <h4>Belum Ada Riwayat Pesanan</h4>
                    <p class="text-muted mb-4">Pesanan yang Anda buat akan muncul di halaman ini.</p>
                    <a href="{{ route('katalog.index') }}" class="btn btn-primary text-white rounded-pill px-4">Mulai Belanja</a>
                </div>
            @else
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4 py-3">Kode Pesanan</th>
                                        <th>Tanggal</th>
                                        <th>Total Bayar</th>
                                        <th>Pembayaran</th>
                                        <th>Status Pesanan</th>
                                        <th class="pe-4 text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($daftarPesanan as $pesanan)
                                        @php
                                            $infoStatus = $statusPesananMap[$pesanan->status] ?? ['label' => $pesanan->status, 'badge' => 'bg-secondary'];
                                            $infoBayar = $statusBayarMap[$pesanan->status_pembayaran] ?? ['label' => $pesanan->status_pembayaran, 'badge' => 'bg-secondary'];
                                        @endphp
                                        <tr>
                                            <td class="ps-4 fw-bold text-dark">
                                                {{ $pesanan->kode_pesanan }}
                                                <small class="d-block fw-normal text-muted">{{ $pesanan->items_count }} item</small>
                                            </td>
                                            <td>{{ $pesanan->dibuat_pada?->format('d M Y, H:i') }}</td>
                                            <td class="fw-bold text-primary">{{ @rupiah($pesanan->total_bayar) }}</td>
                                            <td><span class="badge {{ $infoBayar['badge'] }}">{{ $infoBayar['label'] }}</span></td>
                                            <td><span class="badge {{ $infoStatus['badge'] }}">{{ $infoStatus['label'] }}</span></td>
                                            <td class="pe-4 text-end">
                                                <a href="{{ route('pesanan.show', $pesanan) }}" class="btn btn-sm border-secondary rounded-pill px-3 text-primary">
                                                    Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @if ($daftarPesanan->hasPages())
                    <div class="mt-4 d-flex justify-content-center">
                        {{ $daftarPesanan->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
