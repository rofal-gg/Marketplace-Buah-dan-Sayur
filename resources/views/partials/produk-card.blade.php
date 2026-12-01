@php
    $habis = $produk->stok <= 0;
@endphp
<div class="rounded position-relative fruite-item h-100 d-flex flex-column bg-white">
    <div class="fruite-img position-relative">
        <a href="{{ route('katalog.detail', $produk) }}">
            <img src="{{ $produk->gambar_url }}" class="img-fluid w-100 rounded-top" alt="{{ $produk->nama }}">
        </a>
    </div>
    <div class="text-white bg-secondary px-3 py-1 rounded position-absolute" style="top: 10px; left: 10px; font-size: 0.85rem;">
        {{ $produk->kategori?->nama ?? 'Produk' }}
    </div>
    @if ($produk->organik)
        <div class="text-white bg-primary px-2 py-1 rounded position-absolute" style="top: 10px; right: 10px; font-size: 0.78rem;">
            <i class="fas fa-leaf me-1"></i>Organik
        </div>
    @endif
    <div class="p-4 border border-secondary border-top-0 rounded-bottom d-flex flex-column flex-grow-1">
        <a href="{{ route('katalog.detail', $produk) }}" class="text-dark">
            <h5 class="mb-1">{{ $produk->nama }}</h5>
        </a>
        <small class="text-muted mb-2 d-block">
            <i class="fas fa-map-marker-alt text-primary me-1"></i>{{ $produk->asal_daerah }}
            &middot;
            @if ($habis)
                <span class="text-danger fw-bold">Stok Habis</span>
            @else
                <span>Stok: {{ $produk->formatStok() }} {{ $produk->satuan }}</span>
            @endif
        </small>
        <p class="small text-muted flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($produk->deskripsi, 78) }}</p>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-auto">
            <p class="text-dark fs-5 fw-bold mb-0">
                {{ @rupiah($produk->harga) }}
                <small class="fw-normal fs-6 text-muted">/ {{ $produk->satuan }}</small>
            </p>
            @auth
                @if (auth()->user()->isPelanggan())
                    <form action="{{ route('keranjang.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                        <input type="hidden" name="jumlah" value="1">
                        <button type="submit"
                                class="btn border border-secondary rounded-pill px-3 text-primary {{ $habis ? 'disabled' : '' }}"
                                {{ $habis ? 'disabled' : '' }}>
                            <i class="fa fa-shopping-bag me-1 text-primary"></i>
                            {{ $habis ? 'Habis' : 'Tambah' }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('katalog.detail', $produk) }}" class="btn border border-secondary rounded-pill px-3 text-primary">
                        <i class="fa fa-eye me-1 text-primary"></i> Detail
                    </a>
                @endif
            @else
                <a href="{{ route('katalog.detail', $produk) }}" class="btn border border-secondary rounded-pill px-3 text-primary">
                    <i class="fa fa-eye me-1 text-primary"></i> Detail
                </a>
            @endauth
        </div>
    </div>
</div>
