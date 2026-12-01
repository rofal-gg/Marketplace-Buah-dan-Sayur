@extends('layouts.app')

@section('title', 'Checkout Pesanan - SegarMart')

@section('content')
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Checkout Pesanan</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('keranjang.index') }}">Keranjang</a></li>
            <li class="breadcrumb-item active text-white">Checkout</li>
        </ol>
    </div>

    <div class="container-fluid py-5">
        <div class="container py-5">
            @include('partials.alerts')

            <h2 class="mb-4 fw-bold">Detail Pengiriman &amp; Pembayaran</h2>
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <div class="row g-5">
                    <div class="col-md-12 col-lg-6 col-xl-7">
                        <!-- 1. Alamat Pengiriman -->
                        <div class="card border-0 shadow-sm rounded-3 mb-4">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-bold mb-0"><i class="fas fa-map-marker-alt text-primary me-2"></i>1. Alamat Pengiriman</h5>
                                    <a href="{{ route('alamat.create', ['redirect_to' => 'checkout']) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        <i class="fas fa-plus me-1"></i>Tambah Alamat
                                    </a>
                                </div>

                                @if ($daftarAlamat->isEmpty())
                                    <div class="alert alert-warning mb-0">
                                        Anda belum memiliki alamat pengiriman. Silakan
                                        <a href="{{ route('alamat.create', ['redirect_to' => 'checkout']) }}" class="fw-bold">tambah alamat terlebih dahulu</a>.
                                    </div>
                                @else
                                    <div class="row g-3">
                                        @foreach ($daftarAlamat as $alamat)
                                            @php
                                                $dipilih = old('alamat_id')
                                                    ? (int) old('alamat_id') === $alamat->id
                                                    : $alamat->alamat_utama || $loop->first;
                                            @endphp
                                            <div class="col-12">
                                                <label class="border rounded p-3 d-block cursor-pointer {{ $dipilih ? 'border-primary bg-light' : '' }}">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="alamat_id"
                                                               value="{{ $alamat->id }}" {{ $dipilih ? 'checked' : '' }} required>
                                                        <div class="form-check-label w-100">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <div>
                                                                    <span class="badge bg-secondary text-dark me-1">{{ $alamat->label }}</span>
                                                                    <strong>{{ $alamat->nama_penerima }}</strong>
                                                                    <span class="text-muted">({{ $alamat->no_hp }})</span>
                                                                </div>
                                                                @if ($alamat->alamat_utama)
                                                                    <span class="badge bg-primary text-white">Utama</span>
                                                                @endif
                                                            </div>
                                                            <div class="small text-muted mt-1">{{ $alamat->ringkasanAlamat() }}</div>
                                                            @if ($alamat->patokan)
                                                                <div class="small text-muted">Patokan: {{ $alamat->patokan }}</div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- 2. Jenis & Jadwal Pengiriman -->
                        <div class="card border-0 shadow-sm rounded-3 mb-4">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3"><i class="fas fa-truck text-primary me-2"></i>2. Jenis &amp; Jadwal Pengiriman</h5>
                                <div class="row g-3 mb-3">
                                    @foreach ($jenisPengiriman as $kode => $opsi)
                                        @php
                                            $ongkirOpsi = $ongkirPerJenis[$kode];
                                            $terpilihKirim = old('jenis_pengiriman', 'kurir_toko') === $kode;
                                        @endphp
                                        <div class="col-md-6">
                                            <label class="border rounded p-3 h-100 d-block cursor-pointer">
                                                <div class="form-check">
                                                    <input class="form-check-input shipping-option" type="radio"
                                                           name="jenis_pengiriman" value="{{ $kode }}"
                                                           data-ongkir="{{ $ongkirOpsi }}"
                                                           {{ $terpilihKirim ? 'checked' : '' }} required>
                                                    <div class="form-check-label">
                                                        <div class="fw-bold text-dark">{{ $opsi['label'] }}</div>
                                                        <div class="small text-muted">{{ $opsi['estimasi'] }}</div>
                                                        <div class="fw-bold text-primary mt-1">
                                                            {{ $ongkirLabelPerJenis[$kode] }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mb-3">
                                    <label for="jadwal_antar" class="form-label fw-semibold">Jadwal Antar *</label>
                                    <select id="jadwal_antar" name="jadwal_antar" class="form-select" required>
                                        @foreach ($jadwalAntar as $nilai => $labelSlot)
                                            <option value="{{ $nilai }}" {{ old('jadwal_antar') === $nilai ? 'selected' : '' }}>
                                                {{ $labelSlot }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="catatan_pengiriman" class="form-label fw-semibold">Catatan Pengiriman (Opsional)</label>
                                    <textarea id="catatan_pengiriman" name="catatan_pengiriman" rows="2" class="form-control"
                                              placeholder="Contoh: Pilih buah yang tidak terlalu matang, titip di pos satpam...">{{ old('catatan_pengiriman') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Metode Pembayaran -->
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3"><i class="fas fa-wallet text-primary me-2"></i>3. Metode Pembayaran</h5>
                                <div class="row g-3">
                                    @foreach ($metodePembayaran as $kode => $metode)
                                        @php
                                            $terpilihBayar = old('metode_pembayaran', 'transfer_bank') === $kode;
                                        @endphp
                                        <div class="col-md-6">
                                            <label class="border rounded p-3 h-100 d-block cursor-pointer">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="metode_pembayaran"
                                                           value="{{ $kode }}" {{ $terpilihBayar ? 'checked' : '' }} required>
                                                    <div class="form-check-label">
                                                        <div class="fw-bold text-dark">{{ $metode['label'] }}</div>
                                                        <div class="small text-muted">{{ $metode['deskripsi'] }}</div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan Pesanan -->
                    <div class="col-md-12 col-lg-6 col-xl-5">
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                                <div class="table-responsive">
                                    <table class="table align-middle">
                                        <thead>
                                            <tr>
                                                <th scope="col">Produk</th>
                                                <th scope="col">Qty</th>
                                                <th scope="col" class="text-end">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($items as $item)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="{{ $item->produk->gambar_url }}" class="rounded-circle me-2"
                                                                 style="width: 48px; height: 48px; object-fit: cover;" alt="{{ $item->produk->nama }}">
                                                            <div>
                                                                <div class="fw-semibold text-dark small">{{ $item->produk->nama }}</div>
                                                                <small class="text-muted">{{ @rupiah($item->produk->harga) }}/{{ $item->produk->satuan }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="small">{{ $item->jumlah }} {{ $item->produk->satuan }}</td>
                                                    <td class="text-end fw-semibold small">{{ @rupiah($item->subtotal()) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="border-top pt-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal Produk</span>
                                        <strong id="checkoutSubtotal" data-subtotal="{{ $subtotal }}">{{ @rupiah($subtotal) }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Ongkos Kirim</span>
                                        <strong id="checkoutOngkir">Rp 0</strong>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h5 class="mb-0 fw-bold">Total Bayar</h5>
                                        <h4 class="mb-0 fw-bold text-primary" id="checkoutTotal">{{ @rupiah($subtotal) }}</h4>
                                    </div>

                                    <button type="submit"
                                            class="btn border-secondary py-3 px-4 text-uppercase w-100 text-primary fw-bold rounded-pill {{ $daftarAlamat->isEmpty() ? 'disabled' : '' }}"
                                            {{ $daftarAlamat->isEmpty() ? 'disabled' : '' }}>
                                        Buat Pesanan Sekarang
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const subtotalEl = document.getElementById('checkoutSubtotal');
    const ongkirEl = document.getElementById('checkoutOngkir');
    const totalEl = document.getElementById('checkoutTotal');
    const subtotal = parseInt(subtotalEl?.dataset.subtotal || '0', 10);

    function formatRupiah(num) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
    }

    function updateTotal() {
        const checked = document.querySelector('.shipping-option:checked');
        const ongkir = checked ? parseInt(checked.dataset.ongkir || '0', 10) : 0;
        ongkirEl.textContent = ongkir === 0 ? 'Gratis' : formatRupiah(ongkir);
        totalEl.textContent = formatRupiah(subtotal + ongkir);
    }

    document.querySelectorAll('.shipping-option').forEach(function (el) {
        el.addEventListener('change', updateTotal);
    });
    updateTotal();
});
</script>
@endpush
