<!-- Kotak Ringkasan Kategori & Jumlah Produk Ditemukan -->
<div class="kantin-result-summary text-center mb-4">
    <div class="fw-bold">{{ $activeCategory ? $activeCategory->name : 'Semua Menu Kantin' }}</div>
    <div class="small text-muted-coop">
        {{ $products->total() }} produk ditemukan
        @if ($search !== '')
            untuk kata kunci <strong>"{{ $search }}"</strong>
        @endif
    </div>
</div>

@if ($products->isEmpty())
    <div class="card card-coop p-5 text-center shadow-sm">
        <h2 class="h6 fw-bold mb-2">Produk Tidak Ditemukan</h2>
        <p class="small text-muted-coop mb-3">
            Belum ada produk kantin yang cocok dengan kombinasi kategori, rentang harga, atau kata kunci yang dipilih.
        </p>
        <div>
            <a href="{{ route('products.search') }}" class="btn btn-sm btn-coop-primary px-4" data-reset-search="true">
                Tampilkan Semua Menu Kantin
            </a>
        </div>
    </div>
@else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-3">
        @foreach ($products as $product)
            <div class="col">
                <article class="card card-coop kantin-product-card h-100 shadow-sm overflow-hidden">
                    <a href="{{ route('products.show', $product->slug) }}" class="position-relative d-block text-decoration-none">
                        @if ($product->photoUrl())
                            <img
                                src="{{ $product->photoUrl() }}"
                                alt="Foto {{ $product->name }}"
                                class="card-img-top object-fit-cover"
                                style="height: 185px;"
                            >
                        @else
                            <div class="d-flex flex-column justify-content-center align-items-center bg-body-secondary text-muted-coop border-bottom px-3 text-center" style="height: 185px;">
                                <span class="small fw-semibold">[FOTO PRODUK BELUM DIUNGGAH]</span>
                                <span class="small">{{ $product->category->name ?? 'Menu Kantin' }}</span>
                            </div>
                        @endif

                        <!-- Pita Informasi Warung & Stok di Bagian Bawah Foto -->
                        <div class="kantin-product-ribbon">
                            <span class="text-truncate">{{ $product->booth->name ?? 'Warung UMKM' }}</span>
                            @if ($product->is_available && $product->stock > 0 && ($product->booth->is_open ?? false))
                                <span class="ms-2 flex-shrink-0">Stok: {{ $product->stock }}</span>
                            @else
                                <span class="ms-2 flex-shrink-0 text-warning">Habis / Tutup</span>
                            @endif
                        </div>
                    </a>

                    <div class="card-body d-flex flex-column p-3">
                        <div class="kantin-search-card-head mb-3">
                            <div class="kantin-search-card-info min-w-0">
                                <div class="small text-muted-coop mb-1 text-truncate">{{ $product->category->name ?? 'Umum' }}</div>
                                <h3 class="kantin-search-product-title mb-0" title="{{ $product->name }}">
                                    <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-reset">
                                        {{ $product->name }}
                                    </a>
                                </h3>
                            </div>
                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-sm btn-coop-amber px-3 flex-shrink-0 text-nowrap" style="min-height: 44px;">
                                LIHAT
                            </a>
                        </div>

                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center gap-2 small">
                            <div class="min-w-0 text-truncate">
                                @if ((int) $product->ratings_count > 0)
                                    <span class="fw-bold text-warning-emphasis">
                                        ★ {{ number_format((float) $product->ratings_avg_stars, 1, ',', '.') }}
                                    </span>
                                    <span class="text-muted-coop">({{ $product->ratings_count }})</span>
                                @else
                                    <span class="text-muted-coop fst-italic">Belum dinilai</span>
                                @endif
                            </div>
                            <div class="fw-bold text-success fs-6 text-nowrap flex-shrink-0 tabular-nums">
                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>

    @if ($products->hasPages())
        <div class="mt-4" id="searchPaginationWrapper">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endif
