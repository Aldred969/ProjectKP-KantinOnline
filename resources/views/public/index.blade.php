@extends('layouts.app')

@section('title', 'Beranda Katalog & Produk Unggulan')

@section('content')
<!-- Bagian 1: Identitas Portal & Pencarian Langsung -->
<section class="card card-coop shadow-sm p-4 mb-4">
    <div class="row g-4 align-items-center">
        <div class="col-lg-7">
            <span class="badge bg-warning text-dark fw-semibold mb-2">
                Unit Koperasi & UMKM Universitas Darma Persada
            </span>
            <h1 class="h3 fw-bold mb-2">Sistem Informasi Kantin Online UMKM</h1>
            <p class="text-muted-coop mb-3">
                Temukan menu makanan dan minuman dari berbagai booth UMKM kampus, bandingkan penilaian asli pembeli, dan pesan langsung untuk diambil di lokasi booth tanpa antre panjang.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('booths.index') }}" class="btn btn-coop-primary px-3">
                    Lihat Direktori Seluruh Booth ({{ $booths->count() }} Outlet)
                </a>
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary px-3">
                        Masuk Akun Pembeli / Penjual
                    </a>
                @endguest
            </div>
        </div>

        <div class="col-lg-5">
            <form action="{{ route('home') }}" method="GET" class="p-3 rounded border bg-body-tertiary">
                <h2 class="h6 fw-bold mb-3">Cari Menu atau Saring Kategori</h2>
                <div class="mb-2">
                    <label for="q" class="form-label small fw-semibold mb-1">Kata Kunci Produk / Booth</label>
                    <input
                        type="search"
                        id="q"
                        name="q"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="Ketik nama makanan, minuman, atau booth..."
                    >
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label for="category" class="form-label small fw-semibold mb-1">Kategori</label>
                        <select id="category" name="category" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ $selectedCategory === $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->products_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label for="booth" class="form-label small fw-semibold mb-1">Pilih Booth</label>
                        <select id="booth" name="booth" class="form-select">
                            <option value="">Semua Booth</option>
                            @foreach ($booths as $b)
                                <option value="{{ $b->slug }}" {{ $selectedBooth === $b->slug ? 'selected' : '' }}>
                                    {{ $b->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-coop-amber flex-grow-1 justify-content-center">
                        Terapkan Filter Katalog
                    </button>
                    @if ($search !== '' || $categorySlug = $selectedCategory !== '' || $selectedBooth !== '')
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Bagian 2: Produk Unggulan (Berdasarkan Skor Berbobot / Weighted Rating) -->
<section class="mb-5" aria-labelledby="heading-featured">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-3 gap-2">
        <div>
            <h2 id="heading-featured" class="h4 fw-bold mb-1">Produk Unggulan UMKM</h2>
            <p class="small text-muted-coop mb-0">
                Diurutkan menggunakan metode <strong>Skor Berbobot (Bayesian Weighted Rating)</strong> dari rata-rata bintang dan jumlah ulasan transaksi asli (rata-rata global sistem: <strong>{{ number_format($globalAverageRating, 2, ',', '.') }}</strong>, bobot minimum pembanding: <strong>{{ $minWeightVotes }} ulasan</strong>).
            </p>
        </div>
    </div>

    @if ($featuredProducts->isEmpty())
        <div class="card card-coop p-4 text-center">
            <p class="mb-0 text-muted-coop">
                Belum ada produk yang memenuhi syarat minimum penilaian untuk ditampilkan sebagai Produk Unggulan.
            </p>
        </div>
    @else
        <div class="row g-3">
            @foreach ($featuredProducts as $index => $featured)
                <div class="col-md-6 col-xl-3">
                    <div class="card card-coop h-100 shadow-sm">
                        <div class="position-relative">
                            @if ($featured->photoUrl())
                                <img
                                    src="{{ $featured->photoUrl() }}"
                                    alt="Foto {{ $featured->name }}"
                                    class="card-img-top object-fit-cover"
                                    style="height: 175px;"
                                >
                            @else
                                <div class="d-flex flex-column justify-content-center align-items-center bg-body-secondary text-muted-coop border-bottom" style="height: 175px;">
                                    <span class="small fw-semibold">[FOTO PRODUK BELUM DIUNGGAH]</span>
                                    <span class="small">{{ $featured->category->name ?? 'Menu UMKM' }}</span>
                                </div>
                            @endif
                            <span class="badge badge-featured position-absolute top-0 start-0 m-2">
                                #{{ $index + 1 }} Unggulan (Skor {{ number_format($featured->weighted_score, 2, ',', '.') }})
                            </span>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <div class="small text-muted-coop mb-1">
                                {{ $featured->category->name ?? 'Umum' }} •
                                <a href="{{ route('booths.show', $featured->booth->slug) }}" class="text-decoration-none fw-semibold">
                                    {{ $featured->booth->name }}
                                </a>
                            </div>

                            <h3 class="h6 fw-bold mb-1">
                                <a href="{{ route('products.show', $featured->slug) }}" class="text-decoration-none text-reset">
                                    {{ $featured->name }}
                                </a>
                            </h3>

                            <div class="fw-bold text-success mb-2">
                                Rp {{ number_format((float) $featured->price, 0, ',', '.') }}
                            </div>

                            <p class="small text-muted-coop mb-3 flex-grow-1">
                                {{ \Illuminate\Support\Str::limit($featured->description, 75) }}
                            </p>

                            <div class="p-2 rounded bg-body-tertiary border small mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold text-warning-emphasis">
                                        ★ {{ number_format((float) $featured->ratings_avg_stars, 1, ',', '.') }} / 5,0
                                    </span>
                                    <span class="text-muted-coop">
                                        {{ $featured->ratings_count }} penilaian
                                    </span>
                                </div>
                                <div class="text-muted-coop mt-1">
                                    Stok tersedia: <strong>{{ $featured->stock }} porsi</strong>
                                </div>
                            </div>

                            <a href="{{ route('products.show', $featured->slug) }}" class="btn btn-sm btn-coop-primary w-100 justify-content-center">
                                Lihat Detail & Pesan
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

<!-- Bagian 3: Daftar Ringkas Booth UMKM -->
<section class="mb-5" aria-labelledby="heading-booths">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h2 id="heading-booths" class="h4 fw-bold mb-1">Daftar Booth Penjual UMKM</h2>
            <p class="small text-muted-coop mb-0">
                Pilih booth untuk melihat profil penjual, lokasi blok koperasi, dan seluruh menu yang dijual pada outlet tersebut.
            </p>
        </div>
        <a href="{{ route('booths.index') }}" class="btn btn-sm btn-outline-primary px-3">
            Buka Halaman Seluruh Booth
        </a>
    </div>

    @if ($booths->isEmpty())
        <div class="card card-coop p-4 text-center">
            <p class="mb-0 text-muted-coop">Belum ada booth UMKM yang terdaftar.</p>
        </div>
    @else
        <div class="row g-3">
            @foreach ($booths as $boothItem)
                <div class="col-md-4">
                    <div class="card card-coop h-100 shadow-sm p-3">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <h3 class="h6 fw-bold mb-1">{{ $boothItem->name }}</h3>
                                <div class="small text-muted-coop">
                                    Penjual: {{ $boothItem->user->name ?? '-' }}
                                </div>
                            </div>
                            @if ($boothItem->is_open)
                                <span class="badge bg-success">Buka</span>
                            @else
                                <span class="badge bg-secondary">Tutup</span>
                            @endif
                        </div>

                        <p class="small text-muted-coop mb-2 flex-grow-1">
                            {{ \Illuminate\Support\Str::limit($boothItem->description, 90) }}
                        </p>

                        <div class="small text-muted-coop border-top pt-2 mb-3">
                            <div>Lokasi: <strong>{{ $boothItem->location ?: 'Area Koperasi' }}</strong></div>
                            <div>Koleksi Menu: <strong>{{ $boothItem->products_count }} produk</strong></div>
                        </div>

                        <a href="{{ route('booths.show', $boothItem->slug) }}" class="btn btn-sm btn-outline-primary w-100 justify-content-center">
                            Kunjungi Booth {{ $boothItem->name }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

<!-- Bagian 4: Katalog Seluruh Produk -->
<section aria-labelledby="heading-catalog">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h2 id="heading-catalog" class="h4 fw-bold mb-1">Katalog Produk Makanan & Minuman</h2>
            <p class="small text-muted-coop mb-0">
                Menampilkan {{ $products->total() }} produk sesuai kriteria pencarian Anda. Produk yang belum memiliki ulasan ditandai secara transparan.
            </p>
        </div>
    </div>

    @if ($products->isEmpty())
        <div class="card card-coop p-5 text-center">
            <h3 class="h6 fw-bold mb-2">Produk Tidak Ditemukan</h3>
            <p class="small text-muted-coop mb-3">
                Tidak ada produk yang cocok dengan kata kunci atau filter kategori yang Anda pilih.
            </p>
            <div>
                <a href="{{ route('home') }}" class="btn btn-sm btn-coop-primary px-4">Tampilkan Semua Produk</a>
            </div>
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
                                @if ($product->is_available && $product->stock > 0 && ($product->booth->is_open ?? false))
                                    <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">
                                        Stok: {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle">
                                        Tidak Tersedia
                                    </span>
                                @endif
                            </div>

                            <h3 class="h6 fw-bold mb-1">
                                <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-reset">
                                    {{ $product->name }}
                                </a>
                            </h3>

                            <div class="small text-muted-coop mb-2">
                                Booth:
                                <a href="{{ route('booths.show', $product->booth->slug) }}" class="text-decoration-none fw-semibold">
                                    {{ $product->booth->name }}
                                </a>
                            </div>

                            <div class="fw-bold text-success mb-2">
                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                            </div>

                            <p class="small text-muted-coop mb-3 flex-grow-1">
                                {{ \Illuminate\Support\Str::limit($product->description, 70) }}
                            </p>

                            <div class="border-top pt-2 mb-3 small">
                                @if ((int) $product->ratings_count > 0)
                                    <span class="fw-semibold text-warning-emphasis">
                                        ★ {{ number_format((float) $product->ratings_avg_stars, 1, ',', '.') }}
                                    </span>
                                    <span class="text-muted-coop">({{ $product->ratings_count }} penilaian)</span>
                                @else
                                    <span class="text-muted-coop fst-italic">Belum memiliki penilaian</span>
                                @endif
                            </div>

                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-sm btn-coop-primary w-100 justify-content-center">
                                Detail Produk & Pesan
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @endif
</section>
@endsection
