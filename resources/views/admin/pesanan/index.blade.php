@extends('layouts.admin')

@section('title', 'Daftar Pesanan Masuk - Panel Admin')
@section('page_title', 'Pesanan Masuk')

@section('content')
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.pesanan.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode pesanan atau nama pelanggan...">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status Pesanan</option>
                        @foreach ($daftarStatusPesanan as $key => $item)
                            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $item['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="status_pembayaran" class="form-select">
                        <option value="">Semua Status Pembayaran</option>
                        @foreach ($daftarStatusPembayaran as $key => $item)
                            <option value="{{ $key }}" {{ request('status_pembayaran') === $key ? 'selected' : '' }}>{{ $item['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary text-white">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-3">Kode Pesanan</th>
                            <th>Pelanggan &amp; Tujuan</th>
                            <th>Tanggal</th>
                            <th>Total Bayar</th>
                            <th>Pembayaran</th>
                            <th>Status Pesanan</th>
                            <th class="pe-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarPesanan as $pesanan)
                            @php
                                $infoStatus = $daftarStatusPesanan[$pesanan->status] ?? ['label' => $pesanan->status, 'badge' => 'bg-secondary'];
                                $infoBayar = $daftarStatusPembayaran[$pesanan->status_pembayaran] ?? ['label' => $pesanan->status_pembayaran, 'badge' => 'bg-secondary'];
                            @endphp
                            <tr>
                                <td class="ps-3 fw-bold">
                                    {{ $pesanan->kode_pesanan }}
                                    <small class="d-block fw-normal text-muted">{{ $pesanan->items_count }} item</small>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $pesanan->pengguna?->nama_lengkap ?? '-' }}</div>
                                    <small class="text-muted">{{ $pesanan->alamat?->kota ?? '-' }} &middot; {{ $pesanan->jadwal_antar }}</small>
                                </td>
                                <td class="small">{{ $pesanan->dibuat_pada?->format('d M Y, H:i') }}</td>
                                <td class="fw-bold text-primary">{{ @rupiah($pesanan->total_bayar) }}</td>
                                <td><span class="badge {{ $infoBayar['badge'] }}">{{ $infoBayar['label'] }}</span></td>
                                <td><span class="badge {{ $infoStatus['badge'] }}">{{ $infoStatus['label'] }}</span></td>
                                <td class="pe-3 text-end">
                                    <a href="{{ route('admin.pesanan.show', $pesanan) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        Detail &amp; Proses
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada pesanan yang sesuai filter.</td>
                            </tr>
                        @endforelse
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
@endsection
