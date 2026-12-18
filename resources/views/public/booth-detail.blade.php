@extends('layouts.app')

@section('title', 'Warung ' . $booth->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('booths.index') }}" class="text-decoration-none">Daftar Warung</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $booth->name }}</li>
    </ol>
</nav>

<!-- Profil Warung & Identitas Penjual -->
<div class="card card-coop shadow-sm p-4 mb-4">
    <div class="row g-4 align-items-center">
        <div class="col-md-4">
            @if ($booth->photoUrl())
                <img
                    src="{{ $booth->photoUrl() }}"
                    alt="Logo atau Foto Warung {{ $booth->name }}"
                    class="img-fluid rounded border w-100 object-fit-cover"
                    style="max-height: 230px;"
                >
            @else
                <div class="d-flex flex-column justify-content-center align-items-center bg-body-secondary text-muted-coop rounded border p-4" style="height: 210px;">
                    <span class="small fw-semibold">[LOGO / FOTO WARUNG BELUM DIUNGGAH]</span>
                    <span class="small mt-1">{{ $booth->name }}</span>
                </div>
            @endif
        </div>

        <div class="col-md-8">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                @if ($booth->is_open)
                    <span class="badge bg-success">Warung Sedang Buka</span>
                @else
                    <span class="badge bg-secondary">Warung Sedang Tutup</span>
                @endif
                <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle">
                    {{ $booth->location ?: 'Area Koperasi UNSADA' }}
                </span>
            </div>

            <h1 class="h3 fw-bold mb-2">{{ $booth->name }}</h1>
            <p class="text-muted-coop mb-3">
                {{ $booth->description ?: 'Penjual belum menambahkan deskripsi khusus untuk warung ini.' }}
            </p>

            <div class="row g-3 small p-3 rounded bg-body-tertiary border">
                <div class="col-sm-6">
                    <div class="text-muted-coop">Nama Penjual UMKM</div>
                    <div class="fw-semibold">{{ $booth->user->name ?? '-' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted-coop">Kontak / WhatsApp Warung</div>
                    <div class="fw-semibold">{{ $booth->phone ?: ($booth->user->phone ?? '-') }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted-coop">Tarif Pengantaran (Delivery)</div>
                    <div class="fw-semibold tabular-nums">
                        {{ $booth->deliveryFeeAmount() > 0 ? 'Rp ' . number_format($booth->deliveryFeeAmount(), 0, ',', '.') : 'Gratis Ongkir (Rp 0)' }}
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted-coop">Informasi Pembayaran Manual yang Diterima</div>
                    <div class="fw-semibold">{{ $booth->payment_info ?: 'Tunai saat pengambilan pesanan di Warung' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Produk Milik Warung Ini -->
<section aria-labelledby="heading-booth-products">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h2 id="heading-booth-products" class="h4 fw-bold mb-1">Menu Produk di {{ $booth->name }}</h2>
            <p class="small text-muted-coop mb-0">
                Tersedia {{ $products->count() }} menu pada warung ini. Klik salah satu produk untuk melihat ulasan lengkap atau melakukan pemesanan.
            </p>
        </div>
    </div>

    @if ($products->isEmpty())
        <div class="card card-coop p-5 text-center">
            <h3 class="h6 fw-bold mb-1">Belum Ada Produk</h3>
            <p class="small text-muted-coop mb-0">
                Penjual pada warung ini belum menambahkan produk ke katalog.
            </p>
        </div>
    @else
        <div class="row g-3">
            @foreach ($products as $product)
                <div class="col-md-6 col-lg-3">
                    <div class="card card-coop h-100 shadow-sm">
                        @if ($product->photoUrl())
                            <img
                                src="{{ $product->photoUrl() }}"
                                alt="Foto {{ $product->name }}"
                                class="card-img-top object-fit-cover"
                                style="height: 165px;"
                            >
                        @else
                            <div class="d-flex flex-column justify-content-center align-items-center bg-body-secondary text-muted-coop border-bottom" style="height: 165px;">
                                <span class="small fw-semibold">[FOTO PRODUK BELUM DIUNGGAH]</span>
                                <span class="small">{{ $product->category->name ?? 'Menu UMKM' }}</span>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center small text-muted-coop mb-1">
                                <span>{{ $product->category->name ?? 'Umum' }}</span>
                                @if ($product->is_available && $product->stock > 0 && $booth->is_open)
                                    <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">
                                        Stok: {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle">
                                        Habis / Tutup
                                    </span>
                                @endif
                            </div>

                            <h3 class="h6 fw-bold mb-1">
                                <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-reset">
                                    {{ $product->name }}
                                </a>
                            </h3>

                            <div class="fw-bold text-success mb-2">
                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                            </div>

                            <p class="small text-muted-coop mb-3 flex-grow-1">
                                {{ \Illuminate\Support\Str::limit($product->description, 80) }}
                            </p>

                            <div class="border-top pt-2 mb-3 small">
                                @if ((int) $product->ratings_count > 0)
                                    <span class="fw-semibold text-warning-emphasis">
                                        ★ {{ number_format((float) $product->ratings_avg_stars, 1, ',', '.') }} / 5,0
                                    </span>
                                    <span class="text-muted-coop">({{ $product->ratings_count }} penilaian)</span>
                                @else
                                    <span class="text-muted-coop fst-italic">Belum memiliki penilaian</span>
                                @endif
                            </div>

                            <div class="d-flex gap-2">
                                @if (auth()->check() && auth()->user()->isPembeli() && $product->is_available && $product->stock > 0 && $booth->is_open)
                                    <form action="{{ route('pembeli.cart.add') }}" method="POST" class="flex-shrink-0">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-sm btn-coop-amber px-2" title="Tambah ke Keranjang">
                                            + Keranjang
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-sm btn-coop-primary flex-grow-1 justify-content-center">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
