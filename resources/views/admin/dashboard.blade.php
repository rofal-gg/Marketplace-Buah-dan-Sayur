@extends('layouts.admin')

@section('title', 'Dashboard Admin - SegarMart')
@section('page_title', 'Dashboard Toko')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Produk Aktif</small>
                            <h3 class="fw-bold mb-0 mt-1">{{ $totalProdukAktif }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3 text-white bg-primary">
                            <i class="fas fa-apple-alt fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Pesanan Menunggu</small>
                            <h3 class="fw-bold mb-0 mt-1">{{ $pesananMenunggu }}</h3>
                        </div>
                        <div class="rounded-circle p-3 text-dark bg-secondary">
                            <i class="fas fa-clock fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Total Pelanggan</small>
                            <h3 class="fw-bold mb-0 mt-1">{{ $totalPelanggan }}</h3>
                        </div>
                        <div class="rounded-circle p-3 text-white bg-info">
                            <i class="fas fa-users fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Pendapatan Lunas</small>
                            <h4 class="fw-bold mb-0 mt-1 text-primary">{{ @rupiah($totalPendapatan) }}</h4>
                        </div>
                        <div class="rounded-circle p-3 text-white bg-success">
                            <i class="fas fa-wallet fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Pesanan Masuk Terbaru</h6>
                    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-3">Kode</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Pembayaran</th>
                                    <th>Status</th>
                                    <th class="pe-3 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pesananTerbaru as $pesanan)
                                    @php
                                        $infoStatus = $statusPesananMap[$pesanan->status] ?? ['label' => $pesanan->status, 'badge' => 'bg-secondary'];
                                        $infoBayar = $statusBayarMap[$pesanan->status_pembayaran] ?? ['label' => $pesanan->status_pembayaran, 'badge' => 'bg-secondary'];
                                    @endphp
                                    <tr>
                                        <td class="ps-3 fw-bold">{{ $pesanan->kode_pesanan }}</td>
                                        <td>
                                            <div>{{ $pesanan->pengguna?->nama_lengkap ?? '-' }}</div>
                                            <small class="text-muted">{{ $pesanan->alamat?->kota ?? '-' }}</small>
                                        </td>
                                        <td class="fw-semibold">{{ @rupiah($pesanan->total_bayar) }}</td>
                                        <td><span class="badge {{ $infoBayar['badge'] }}">{{ $infoBayar['label'] }}</span></td>
                                        <td><span class="badge {{ $infoStatus['badge'] }}">{{ $infoStatus['label'] }}</span></td>
                                        <td class="pe-3 text-end">
                                            <a href="{{ route('admin.pesanan.show', $pesanan) }}" class="btn btn-sm btn-outline-primary">Kelola</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">Belum ada pesanan masuk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Stok Perlu Perhatian</h6>
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Kelola Stok</a>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($produkStokMenipis as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <div class="fw-semibold">{{ $item->nama }}</div>
                                    <small class="text-muted">{{ $item->kategori?->nama }}</small>
                                </div>
                                <span class="badge {{ $item->stok <= 5 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                    {{ $item->formatStok() }} {{ $item->satuan }}
                                </span>
                            </li>
                        @empty
                            <li class="list-group-item text-center py-4 text-muted">Semua stok produk dalam kondisi aman.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
