@extends('layouts.app')

@section('title', 'Kelola Produk Warung')

@push('styles')
<style>
    .seller-page-accent {
        width: 4px;
        height: 2.5rem;
        border-radius: 4px;
        background: linear-gradient(180deg, var(--coop-navy) 0%, #D97706 100%);
        flex-shrink: 0;
        margin-top: 0.15rem;
    }

    .seller-eyebrow {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--coop-amber);
        margin-bottom: 0.15rem;
    }

    .seller-stat-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .seller-stat-chip {
        background-color: var(--coop-card-bg);
        border: 1px solid var(--coop-border);
        border-radius: 10px;
        padding: 0.65rem 1rem;
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        box-shadow: var(--coop-shadow-sm);
    }

    .seller-stat-value {
        font-size: 1.05rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        line-height: 1.1;
    }

    .seller-filter-pill {
        border: 1px solid var(--coop-border);
        background-color: var(--coop-card-bg);
        color: var(--coop-text-main);
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        padding: 0.45rem 0.9rem;
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .seller-filter-pill:hover {
        border-color: var(--coop-navy);
    }

    .seller-filter-pill.is-active {
        background-color: var(--coop-navy);
        border-color: var(--coop-navy);
        color: #FFFFFF;
    }

    .seller-filter-pill.is-active .seller-pill-count {
        background-color: var(--coop-amber-bright);
        color: #0F172A;
    }

    .seller-pill-count {
        background-color: var(--coop-amber-bg);
        color: var(--coop-amber);
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        padding: 0.1rem 0.45rem;
    }

    .seller-product-card {
        border-radius: 14px;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .seller-product-card:hover {
        transform: translateY(-4px);
        border-color: rgba(27, 54, 93, 0.42);
        box-shadow: var(--coop-shadow-md) !important;
    }

    [data-bs-theme="dark"] .seller-product-card:hover {
        border-color: rgba(245, 158, 11, 0.45);
    }

    .seller-card-media {
        position: relative;
        height: 185px;
        overflow: hidden;
        background-color: var(--coop-surface);
    }

    .seller-card-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .seller-product-card:hover .seller-card-media img {
        transform: scale(1.05);
    }

    .seller-media-fallback {
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 0.4rem;
        padding: 1rem;
        text-align: center;
        color: var(--coop-text-muted);
        background: linear-gradient(135deg, #F1F5F9 0%, #E2E8F0 100%);
    }

    [data-bs-theme="dark"] .seller-media-fallback {
        background: linear-gradient(135deg, #1E293B 0%, #111827 100%);
    }

    .seller-cat-badge {
        position: absolute;
        top: 0.65rem;
        left: 0.65rem;
        background-color: rgba(15, 23, 42, 0.78);
        color: #FFFFFF;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.25rem 0.6rem;
        border-radius: 7px;
        backdrop-filter: blur(4px);
    }

    .seller-status-badge {
        position: absolute;
        top: 0.65rem;
        right: 0.65rem;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.25rem 0.6rem;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.18);
    }

    .seller-status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
    }

    .seller-card-ribbon {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(180deg, rgba(15, 23, 42, 0) 0%, rgba(15, 23, 42, 0.82) 100%);
        color: #FFFFFF;
        font-size: 0.76rem;
        font-weight: 600;
        padding: 1.15rem 0.75rem 0.45rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .seller-product-title {
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .seller-product-desc {
        font-size: 0.82rem;
        line-height: 1.45;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .seller-product-price {
        font-size: 1.08rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        color: var(--coop-green);
    }

    .seller-meta-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8rem;
        padding-top: 0.65rem;
        margin-bottom: 0.85rem;
        border-top: 1px solid var(--coop-border);
    }

    .seller-empty-box {
        padding: 3.5rem 1.5rem;
        border-radius: 14px;
        background-color: var(--coop-card-bg);
        border: 1px dashed var(--coop-border);
        text-align: center;
    }
</style>
@endpush

@section('content')
@php
    $availableCount = $products->filter(fn ($item) => $item->is_available && $item->stock > 0)->count();
    $unavailableCount = $products->count() - $availableCount;
    $usedCategories = $products
        ->pluck('category')
        ->filter()
        ->unique('id')
        ->sortBy('name')
        ->values();
@endphp

<!-- Header Halaman -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div class="d-flex align-items-start gap-3">
        <span class="seller-page-accent" aria-hidden="true"></span>
        <div>
            <div class="seller-eyebrow">Manajemen Menu Warung</div>
            <h1 class="h4 fw-bold mb-1">Daftar Produk: {{ $booth->name }}</h1>
            <p class="small text-muted-coop mb-0">
                Kelola menu makanan dan minuman, harga, stok, foto, serta status ketersediaan produk milik warung Anda.
            </p>
        </div>
    </div>

    <a href="{{ route('penjual.products.create') }}" class="btn btn-coop-primary px-3 gap-2">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="12" y1="5" x2="12" y2="19"/>
            <line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Tambah Produk Baru
    </a>
</div>

@if ($products->isEmpty())
    <div class="seller-empty-box shadow-sm">
        <div class="text-muted-coop mb-3" aria-hidden="true">
            <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                <line x1="3" y1="6" x2="21" y2="6"/>
                <path d="M16 10a4 4 0 0 1-8 0"/>
            </svg>
        </div>
        <h2 class="h5 fw-bold mb-1">Belum Ada Produk di Warung Anda</h2>
        <p class="small text-muted-coop mb-4">
            Tambahkan menu makanan atau minuman pertama agar pembeli dapat melihat dan memesan dari warung Anda.
        </p>
        <a href="{{ route('penjual.products.create') }}" class="btn btn-coop-primary px-4">
            + Tambah Produk Pertama
        </a>
    </div>
@else
    <!-- Ringkasan Inventaris & Filter Kategori Cepat -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="seller-stat-strip mb-0">
            <div class="seller-stat-chip">
                <span class="small text-muted-coop">Total Menu</span>
                <span class="seller-stat-value">{{ $products->count() }}</span>
            </div>
            <div class="seller-stat-chip">
                <span class="small text-muted-coop">Tersedia</span>
                <span class="seller-stat-value text-success">{{ $availableCount }}</span>
            </div>
            @if ($unavailableCount > 0)
                <div class="seller-stat-chip">
                    <span class="small text-muted-coop">Habis / Nonaktif</span>
                    <span class="seller-stat-value text-secondary">{{ $unavailableCount }}</span>
                </div>
            @endif
        </div>

        @if ($usedCategories->count() > 1)
            <div class="d-flex flex-wrap gap-2" role="tablist" aria-label="Saring produk warung berdasarkan kategori">
                <button
                    type="button"
                    class="seller-filter-pill is-active"
                    data-seller-cat-filter="all"
                    role="tab"
                    aria-selected="true"
                >
                    Semua
                    <span class="seller-pill-count">{{ $products->count() }}</span>
                </button>
                @foreach ($usedCategories as $cat)
                    @php
                        $catCount = $products->where('category_id', $cat->id)->count();
                    @endphp
                    <button
                        type="button"
                        class="seller-filter-pill"
                        data-seller-cat-filter="{{ $cat->slug }}"
                        role="tab"
                        aria-selected="false"
                    >
                        {{ $cat->name }}
                        <span class="seller-pill-count">{{ $catCount }}</span>
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Grid Kartu Produk Penjual -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4" id="sellerProductGrid">
        @foreach ($products as $product)
            @php
                $isActiveProduct = $product->is_available && $product->stock > 0;
                $categorySlug = $product->category->slug ?? 'lainnya';
                $categoryName = $product->category->name ?? 'Menu UMKM';
            @endphp
            <div class="col" data-seller-product-card="{{ $categorySlug }}">
                <article class="card card-coop seller-product-card h-100 overflow-hidden">
                    <!-- Area Foto Produk -->
                    <div class="seller-card-media">
                        @if ($product->photoUrl())
                            <img
                                src="{{ $product->photoUrl() }}"
                                alt="Foto {{ $product->name }}"
                            >
                        @else
                            <div class="seller-media-fallback">
                                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                                    <circle cx="8.5" cy="8.5" r="1.5"/>
                                    <polyline points="21 15 16 10 5 21"/>
                                </svg>
                                <span class="small fw-medium">Foto belum diunggah</span>
                            </div>
                        @endif

                        <span class="seller-cat-badge">{{ $categoryName }}</span>

                        @if ($isActiveProduct)
                            <span class="seller-status-badge bg-success text-white">
                                <span class="seller-status-dot bg-white" aria-hidden="true"></span>
                                Tersedia
                            </span>
                        @else
                            <span class="seller-status-badge bg-secondary text-white">
                                <span class="seller-status-dot bg-warning" aria-hidden="true"></span>
                                Nonaktif / Habis
                            </span>
                        @endif

                        <div class="seller-card-ribbon">
                            <span>Stok Tersisa</span>
                            <span class="tabular-nums {{ $product->stock <= 5 ? 'text-warning' : '' }}">
                                {{ $product->stock }} porsi
                            </span>
                        </div>
                    </div>

                    <!-- Isi Informasi Produk -->
                    <div class="card-body d-flex flex-column p-3">
                        <h2 class="seller-product-title mb-1">
                            {{ $product->name }}
                        </h2>

                        <div class="seller-product-price mb-2">
                            Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                        </div>

                        <p class="seller-product-desc text-muted-coop mb-3 flex-grow-1">
                            {{ \Illuminate\Support\Str::limit($product->description, 85) }}
                        </p>

                        <div class="seller-meta-row tabular-nums">
                            <div>
                                @if ((int) $product->ratings_count > 0)
                                    <span class="fw-bold text-warning-emphasis">
                                        ★ {{ number_format((float) $product->ratings_avg_stars, 1, ',', '.') }}
                                    </span>
                                    <span class="text-muted-coop">({{ $product->ratings_count }} ulasan)</span>
                                @else
                                    <span class="text-muted-coop fst-italic">Belum dinilai</span>
                                @endif
                            </div>
                            <span class="text-muted-coop fw-medium">
                                Stok: <strong class="text-body">{{ $product->stock }}</strong>
                            </span>
                        </div>

                        <!-- Pilihan Tombol Aksi per Card: Edit & Hapus -->
                        <div class="d-flex gap-2 mt-auto">
                            <a
                                href="{{ route('penjual.products.edit', $product) }}"
                                class="btn btn-sm btn-outline-primary flex-grow-1 justify-content-center gap-1 fw-semibold"
                            >
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                                Edit
                            </a>

                            <form
                                action="{{ route('penjual.products.destroy', $product) }}"
                                method="POST"
                                class="flex-grow-1 seller-delete-form"
                                data-product-name="{{ $product->name }}"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="btn btn-sm btn-outline-danger w-100 justify-content-center gap-1 fw-semibold"
                                >
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                        <path d="M10 11v6"/>
                                        <path d="M14 11v6"/>
                                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>

    <!-- Modal Konfirmasi Hapus Produk -->
    <div class="modal fade" id="confirmDeleteProductModal" tabindex="-1" aria-labelledby="confirmDeleteProductTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content card-coop" style="border-radius: 14px;">
                <div class="modal-header border-bottom">
                    <h2 class="modal-title h6 fw-bold mb-0 text-danger" id="confirmDeleteProductTitle">
                        Konfirmasi Hapus Produk
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog konfirmasi"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">
                        Apakah Anda yakin ingin menghapus produk <strong id="deleteModalProductName">ini</strong> dari daftar menu warung?
                    </p>
                    <p class="small text-muted-coop mb-0">
                        Produk akan dihapus dari katalog pembeli. Riwayat pesanan lama yang pernah memakai produk ini tetap tersimpan aman.
                    </p>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="button" id="confirmDeleteProductSubmit" class="btn btn-sm btn-danger px-3 fw-semibold">
                        Ya, Hapus Produk
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    (function () {
        // 1. Filter Kategori Cepat pada Daftar Kartu Produk Penjual
        var filterButtons = Array.prototype.slice.call(document.querySelectorAll('[data-seller-cat-filter]'));
        var productCards = Array.prototype.slice.call(document.querySelectorAll('[data-seller-product-card]'));

        filterButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var selectedCat = btn.getAttribute('data-seller-cat-filter') || 'all';

                filterButtons.forEach(function (item) {
                    var isActive = item === btn;
                    item.classList.toggle('is-active', isActive);
                    item.setAttribute('aria-selected', isActive ? 'true' : 'false');
                });

                productCards.forEach(function (card) {
                    var cardCat = card.getAttribute('data-seller-product-card') || '';
                    card.classList.toggle('d-none', selectedCat !== 'all' && cardCat !== selectedCat);
                });
            });
        });

        // 2. Konfirmasi Hapus Produk Menggunakan Modal Bootstrap 5
        var deleteModalEl = document.getElementById('confirmDeleteProductModal');
        var deleteNameEl = document.getElementById('deleteModalProductName');
        var confirmBtn = document.getElementById('confirmDeleteProductSubmit');
        var deleteForms = Array.prototype.slice.call(document.querySelectorAll('.seller-delete-form'));
        var pendingForm = null;

        if (deleteModalEl && confirmBtn && typeof bootstrap !== 'undefined') {
            var deleteModal = new bootstrap.Modal(deleteModalEl);

            deleteForms.forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (form.getAttribute('data-confirmed') === 'true') {
                        return;
                    }
                    event.preventDefault();
                    pendingForm = form;
                    if (deleteNameEl) {
                        deleteNameEl.textContent = '"' + (form.getAttribute('data-product-name') || 'produk ini') + '"';
                    }
                    deleteModal.show();
                });
            });

            confirmBtn.addEventListener('click', function () {
                if (pendingForm) {
                    pendingForm.setAttribute('data-confirmed', 'true');
                    pendingForm.submit();
                }
            });

            deleteModalEl.addEventListener('hidden.bs.modal', function () {
                pendingForm = null;
            });
        }
    })();
</script>
@endpush
