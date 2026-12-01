@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $pesanan->kode_pesanan . ' - Panel Admin')
@section('page_title', 'Detail Pesanan: ' . $pesanan->kode_pesanan)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i>Kembali ke Daftar Pesanan
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Item Pesanan</h6>
                    <span class="small text-muted">Dibuat: {{ $pesanan->dibuat_pada?->format('d M Y, H:i') }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-3">Produk</th>
                                    <th>Harga Satuan</th>
                                    <th>Jumlah</th>
                                    <th class="pe-3 text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pesanan->items as $item)
                                    <tr>
                                        <td class="ps-3 fw-semibold">{{ $item->nama_produk }}</td>
                                        <td>{{ @rupiah($item->harga_satuan) }} / {{ $item->satuan }}</td>
                                        <td>{{ $item->jumlah }} {{ $item->satuan }}</td>
                                        <td class="pe-3 text-end fw-bold">{{ @rupiah($item->total_harga) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="3" class="ps-3 text-end">Subtotal</td>
                                    <td class="pe-3 text-end fw-semibold">{{ @rupiah($pesanan->subtotal) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="ps-3 text-end">Ongkos Kirim</td>
                                    <td class="pe-3 text-end fw-semibold">{{ @rupiah($pesanan->ongkos_kirim) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="ps-3 text-end fw-bold fs-5">Total Bayar</td>
                                    <td class="pe-3 text-end fw-bold fs-5 text-primary">{{ @rupiah($pesanan->total_bayar) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Informasi Pelanggan &amp; Alamat Pengiriman</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="small text-muted">Pelanggan</div>
                            <div class="fw-bold">{{ $pesanan->pengguna?->nama_lengkap ?? '-' }}</div>
                            <div class="small">{{ $pesanan->pengguna?->email }}</div>
                            <div class="small">{{ $pesanan->pengguna?->no_hp }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-muted">Pengiriman</div>
                            <div class="fw-bold">{{ $kirimMap[$pesanan->jenis_pengiriman]['label'] ?? $pesanan->jenis_pengiriman }}</div>
                            <div class="small">Jadwal: {{ $pesanan->jadwal_antar }}</div>
                            <div class="small">Pembayaran: {{ $metodeMap[$pesanan->metode_pembayaran]['label'] ?? $pesanan->metode_pembayaran }}</div>
                        </div>
                        <div class="col-12 border-top pt-3">
                            <div class="small text-muted mb-1">Alamat Tujuan ({{ $pesanan->alamat?->label ?? '-' }})</div>
                            @if ($pesanan->alamat)
                                <div class="fw-semibold">{{ $pesanan->alamat->nama_penerima }} ({{ $pesanan->alamat->no_hp }})</div>
                                <div>{{ $pesanan->alamat->ringkasanAlamat() }}</div>
                                @if ($pesanan->alamat->patokan)
                                    <div class="small text-muted mt-1">Patokan: {{ $pesanan->alamat->patokan }}</div>
                                @endif
                            @endif
                            @if ($pesanan->catatan_pengiriman)
                                <div class="alert alert-light border mt-3 mb-0 small">
                                    <strong>Catatan Pelanggan:</strong> {{ $pesanan->catatan_pengiriman }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Perbarui Status Pembayaran</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        Saat ini: <span class="badge {{ $infoBayar['badge'] }}">{{ $infoBayar['label'] }}</span>
                        @if ($pesanan->dibayar_pada)
                            <small class="d-block text-muted mt-1">Dibayar: {{ $pesanan->dibayar_pada->format('d M Y, H:i') }}</small>
                        @endif
                    </div>
                    <form action="{{ route('admin.pesanan.pembayaran', $pesanan) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <select name="status_pembayaran" class="form-select">
                                @foreach ($daftarStatusPembayaran as $kode => $item)
                                    <option value="{{ $kode }}" {{ $pesanan->status_pembayaran === $kode ? 'selected' : '' }}>
                                        {{ $item['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary text-white w-100 rounded-pill">
                            Simpan Status Pembayaran
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Perbarui Status Pesanan</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        Saat ini: <span class="badge {{ $infoStatus['badge'] }}">{{ $infoStatus['label'] }}</span>
                    </div>
                    <form action="{{ route('admin.pesanan.status', $pesanan) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <select name="status" class="form-select">
                                @foreach ($daftarStatusPesanan as $kode => $item)
                                    <option value="{{ $kode }}" {{ $pesanan->status === $kode ? 'selected' : '' }}>
                                        {{ $item['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-secondary text-dark fw-bold w-100 rounded-pill">
                            Simpan Status Pesanan
                        </button>
                    </form>
                    <small class="text-muted d-block mt-2">
                        Jika diubah menjadi <strong>Dibatalkan</strong>, stok produk akan otomatis dikembalikan.
                    </small>
                </div>
            </div>
        </div>
    </div>
@endsection
