@extends('layouts.app')

@section('title', 'Keranjang Belanja - SegarMart')

@section('content')
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Keranjang Belanja</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('katalog.index') }}">Katalog</a></li>
            <li class="breadcrumb-item active text-white">Keranjang</li>
        </ol>
    </div>

    <div class="container-fluid py-5">
        <div class="container py-5">
            @include('partials.alerts')

            @if ($items->isEmpty())
                <div class="text-center py-5 bg-light rounded p-5">
                    <i class="fa fa-shopping-bag fa-4x text-muted mb-3"></i>
                    <h3>Keranjang Belanja Anda Masih Kosong</h3>
                    <p class="text-muted mb-4">Yuk pilih buah dan sayuran segar pilihan kami untuk kebutuhan harian Anda.</p>
                    <a href="{{ route('katalog.index') }}" class="btn border-secondary rounded-pill px-4 py-3 text-primary fw-bold">
                        Jelajahi Katalog Produk
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th scope="col">Produk</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Harga</th>
                                <th scope="col">Jumlah</th>
                                <th scope="col">Total</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                @php $produk = $item->produk; @endphp
                                <tr>
                                    <th scope="row">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $produk?->gambar_url ?? asset('template/img/fruite-item-1.jpg') }}"
                                                 class="img-fluid me-4 rounded-circle"
                                                 style="width: 75px; height: 75px; object-fit: cover;"
                                                 alt="{{ $produk?->nama }}">
                                        </div>
                                    </th>
                                    <td>
                                        @if ($produk)
                                            <a href="{{ route('katalog.detail', $produk) }}" class="fw-bold text-dark d-block">
                                                {{ $produk->nama }}
                                            </a>
                                            <small class="text-muted">Stok: {{ $produk->formatStok() }} {{ $produk->satuan }}</small>
                                        @else
                                            <span class="text-danger">Produk tidak tersedia</span>
                                        @endif
                                    </td>
                                    <td>
                                        <p class="mb-0">
                                            {{ @rupiah($produk?->harga ?? 0) }}
                                            <small class="text-muted">/ {{ $produk?->satuan }}</small>
                                        </p>
                                    </td>
                                    <td>
                                        <form action="{{ route('keranjang.update', $item) }}" method="POST" class="d-flex align-items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <div class="input-group quantity" style="width: 120px;">
                                                <div class="input-group-btn">
                                                    <button type="button" class="btn btn-sm btn-minus rounded-circle bg-light border">
                                                        <i class="fa fa-minus"></i>
                                                    </button>
                                                </div>
                                                <input type="number" name="jumlah" step="0.5" min="0.5" max="{{ $produk?->stok ?? 999 }}"
                                                       class="form-control form-control-sm text-center border-0"
                                                       value="{{ $item->jumlah }}">
                                                <div class="input-group-btn">
                                                    <button type="button" class="btn btn-sm btn-plus rounded-circle bg-light border">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3" title="Simpan Jumlah">
                                                Update
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <p class="mb-0 fw-bold text-dark">{{ @rupiah($item->subtotal()) }}</p>
                                    </td>
                                    <td>
                                        <form action="{{ route('keranjang.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm('Hapus item ini dari keranjang?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-md rounded-circle bg-light border" title="Hapus">
                                                <i class="fa fa-times text-danger"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="row g-4 justify-content-end mt-4">
                    <div class="col-lg-6">
                        <a href="{{ route('katalog.index') }}" class="btn border-secondary rounded-pill px-4 py-3 text-primary">
                            <i class="fas fa-arrow-left me-2"></i>Lanjut Belanja
                        </a>
                    </div>
                    <div class="col-sm-8 col-md-7 col-lg-6 col-xl-5">
                        <div class="bg-light rounded">
                            <div class="p-4">
                                <h2 class="display-6 mb-4">Ringkasan <span class="fw-normal">Belanja</span></h2>
                                <div class="d-flex justify-content-between mb-3">
                                    <h5 class="mb-0 me-4">Subtotal:</h5>
                                    <p class="mb-0 fw-bold text-dark">{{ @rupiah($subtotal) }}</p>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <h5 class="mb-0 me-4">Pengiriman:</h5>
                                    <div class="text-end">
                                        @if ($subtotal >= $gratisOngkirMinimum)
                                            <span class="badge bg-success">Gratis Ongkir Kurir Toko Tersedia!</span>
                                        @else
                                            <small class="text-muted">Dihitung saat checkout berdasarkan metode kirim</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="py-4 mb-4 border-top border-bottom d-flex justify-content-between px-4">
                                <h5 class="mb-0">Estimasi Total</h5>
                                <p class="mb-0 fw-bold fs-5 text-primary">{{ @rupiah($subtotal) }}</p>
                            </div>
                            <div class="px-4 pb-4">
                                <a href="{{ route('checkout.index') }}"
                                   class="btn border-secondary rounded-pill px-4 py-3 text-primary text-uppercase w-100 fw-bold">
                                    Lanjut ke Checkout <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
