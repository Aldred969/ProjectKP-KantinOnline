@extends('layouts.app')

@section('title', 'Beranda Katalog & Produk Unggulan')

@push('styles')
<style>
    /* ============================================================
       1. HERO FULL-WIDTH (SIAP DIPASANGI GAMBAR BACKGROUND)
       ============================================================ */
    .kantin-hero-search {
        /* Placeholder Full-Width untuk Background Gambar Kantin.
           Cara termudah menambahkan gambar background:
           1) Simpan gambar ke folder public/images/ dengan nama:
              hero-kantin.jpg (atau .jpeg, .png, .webp) -> otomatis tampil full-width.
           2) Atau atur manual lewat CSS dengan mengisi --hero-bg-image: url('/images/nama-file.jpg');
        */
        position: relative;
        width: 100%;
        background-color: #EBF1F8;
        background-image:
            radial-gradient(rgba(27, 54, 93, 0.065) 1px, transparent 1px),
            linear-gradient(180deg, #F1F5FA 0%, #E3ECF5 100%);
        background-size: 22px 22px, 100% 100%;
        border-bottom: 1px solid var(--coop-border);
        overflow: hidden;
    }

    [data-bs-theme="dark"] .kantin-hero-search {
        background-color: #132136;
        background-image:
            radial-gradient(rgba(248, 250, 252, 0.055) 1px, transparent 1px),
            linear-gradient(180deg, #16263F 0%, #0E192B 100%);
        background-size: 22px 22px, 100% 100%;
    }

    .kantin-hero-search.has-bg-image {
        background-image:
            linear-gradient(rgba(15, 23, 42, 0.48), rgba(15, 23, 42, 0.58)),
            var(--hero-bg-image);
        background-size: cover;
        background-position: center center;
        background-repeat: no-repeat;
    }

    .kantin-hero-inner {
        min-height: 360px;
        display: flex;
        align-items: center;
        padding: 3.25rem 0 3rem;
    }

    .kantin-hero-strip {
        height: 4px;
        width: 100%;
        background: linear-gradient(90deg, var(--coop-navy) 0%, #D97706 100%);
    }

    .kantin-hero-search.has-bg-image .kantin-hero-filter-label {
        color: #F8FAFC !important;
        text-shadow: 0 1px 2px rgba(15, 23, 42, 0.65);
    }

    .kantin-hero-search.has-bg-image .kantin-hero-reset-btn {
        background-color: rgba(255, 255, 255, 0.94);
        color: #0F172A;
        border-color: rgba(255, 255, 255, 0.94);
    }

    .kantin-search-shell {
        max-width: 860px;
        margin: 0 auto;
    }

    /* Kartu Kategori pada Hero */
    .kantin-cat-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        background-color: var(--coop-card-bg);
        color: var(--coop-text-main);
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 14px;
        padding: 1.05rem 0.75rem;
        min-height: 124px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.08);
        transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }

    [data-bs-theme="dark"] .kantin-cat-card {
        border-color: var(--coop-border);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.32);
    }

    .kantin-cat-card:hover {
        border-color: var(--coop-navy);
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.14);
        color: var(--coop-text-main);
        transform: translateY(-3px);
    }

    .kantin-cat-card.is-active {
        background-color: var(--coop-amber-bg);
        border-color: var(--coop-amber);
        box-shadow: 0 8px 20px rgba(180, 83, 9, 0.18);
        color: var(--coop-text-main);
    }

    .kantin-cat-card-icon {
        width: 56px;
        height: 56px;
        margin-bottom: 0.55rem;
        border-radius: 14px;
        background-color: #F4F7FB;
        border: 1px solid #E6EDF5;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.18s ease, background-color 0.18s ease;
    }

    [data-bs-theme="dark"] .kantin-cat-card-icon {
        background-color: rgba(255, 255, 255, 0.06);
        border-color: rgba(255, 255, 255, 0.1);
    }

    .kantin-cat-card:hover .kantin-cat-card-icon {
        transform: scale(1.05);
    }

    .kantin-cat-card-title {
        font-size: 0.9rem;
        font-weight: 700;
        line-height: 1.25;
        letter-spacing: -0.01em;
        text-align: center;
    }

    .kantin-cat-card-count {
        font-size: 0.75rem;
        font-weight: 500;
        font-variant-numeric: tabular-nums;
        color: var(--coop-text-muted);
        margin-top: 0.2rem;
    }

    /* Bar Pencarian Horizontal */
    .kantin-search-frame {
        background-color: rgba(17, 35, 62, 0.9);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 14px;
        padding: 0.7rem;
        margin-top: 1.25rem;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.22);
    }

    .kantin-search-input-wrap {
        position: relative;
    }

    .kantin-search-input-icon {
        position: absolute;
        left: 0.9rem;
        top: 50%;
        transform: translateY(-50%);
        color: #64748B;
        pointer-events: none;
        display: inline-flex;
        align-items: center;
    }

    .kantin-search-input-wrap .form-control {
        padding-left: 2.5rem;
    }

    .kantin-search-frame .form-control,
    .kantin-search-frame .form-select {
        background-color: #FFFFFF;
        color: #0F172A;
        border: 1px solid #CBD5E1;
        border-radius: 9px;
        min-height: 46px;
        font-size: 0.925rem;
        font-weight: 500;
    }

    .kantin-search-frame .form-control::placeholder {
        color: #64748B;
        font-weight: 400;
    }

    .kantin-search-submit {
        min-height: 46px;
        min-width: 54px;
        border-radius: 9px;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(180, 83, 9, 0.35);
    }

    /* ============================================================
       2. SECTION HEADER & HIERARKI KONTEN
       ============================================================ */
    .kantin-section-block {
        margin-bottom: 3.5rem;
    }

    .kantin-section-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-end;
        gap: 0.85rem;
        margin-bottom: 1.35rem;
    }

    .kantin-section-title-group {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }

    .kantin-section-accent {
        width: 4px;
        height: 2.25rem;
        border-radius: 4px;
        background: linear-gradient(180deg, var(--coop-navy) 0%, #D97706 100%);
        flex-shrink: 0;
        margin-top: 0.2rem;
    }

    .kantin-section-eyebrow {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--coop-amber);
        margin-bottom: 0.15rem;
    }

    .kantin-section-title {
        font-size: 1.35rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin-bottom: 0;
        line-height: 1.25;
    }

    .kantin-section-link {
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    /* ============================================================
       3. KARTU PRODUK, RAK KATEGORI & INTERAKSI
       ============================================================ */
    .kantin-catalog-tab {
        border: 1px solid var(--coop-border);
        background-color: var(--coop-card-bg);
        color: var(--coop-text-main);
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.875rem;
        padding: 0.5rem 1rem;
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        box-shadow: var(--coop-shadow-sm);
        transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease, box-shadow 0.16s ease;
    }

    .kantin-catalog-tab:hover {
        border-color: var(--coop-navy);
    }

    .kantin-catalog-tab.is-active {
        background-color: var(--coop-navy);
        border-color: var(--coop-navy);
        color: #FFFFFF;
        box-shadow: 0 6px 16px rgba(27, 54, 93, 0.2);
    }

    .kantin-catalog-tab.is-active .kantin-tab-badge {
        background-color: var(--coop-amber-bright);
        color: #0F172A;
    }

    .kantin-tab-badge {
        background-color: var(--coop-amber-bg);
        color: var(--coop-amber);
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        padding: 0.14rem 0.48rem;
        margin-left: 0.45rem;
    }

    .kantin-catalog-shelf {
        background-color: var(--coop-card-bg);
        border: 1px solid var(--coop-border);
        border-radius: 14px;
        padding: 1.4rem;
        box-shadow: var(--coop-shadow-sm);
    }

    .kantin-shelf-header {
        border-bottom: 1px solid var(--coop-border);
        padding-bottom: 0.95rem;
        margin-bottom: 1.15rem;
    }

    .kantin-shelf-icon {
        width: 44px;
        height: 44px;
        border-radius: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background-color: #F4F7FB;
        border: 1px solid var(--coop-border);
    }

    [data-bs-theme="dark"] .kantin-shelf-icon {
        background-color: rgba(255, 255, 255, 0.05);
    }

    .kantin-interactive-card {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .kantin-interactive-card:hover {
        transform: translateY(-4px);
        border-color: rgba(27, 54, 93, 0.45);
        box-shadow: var(--coop-shadow-md) !important;
    }

    [data-bs-theme="dark"] .kantin-interactive-card:hover {
        border-color: rgba(245, 158, 11, 0.45);
    }

    .kantin-card-media {
        position: relative;
        overflow: hidden;
        height: 168px;
        background-color: var(--coop-surface);
    }

    .kantin-media-preview-trigger {
        display: block;
        width: 100%;
        padding: 0;
        border: 0;
        text-align: left;
        cursor: pointer;
        appearance: none;
    }

    .kantin-media-preview-trigger:focus-visible {
        outline: 3px solid #D97706;
        outline-offset: -3px;
    }

    .kantin-card-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease, filter 0.25s ease;
    }

    .kantin-interactive-card:hover .kantin-card-media img,
    .kantin-media-preview-trigger:focus-visible img {
        transform: scale(1.06);
    }

    .kantin-media-preview-overlay {
        position: absolute;
        inset: 0;
        background-color: rgba(15, 23, 42, 0.38);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.22s ease;
        pointer-events: none;
        z-index: 2;
    }

    .kantin-media-preview-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background-color: rgba(255, 255, 255, 0.96);
        color: #0F172A;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 0.42rem 0.85rem;
        border-radius: 999px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.28);
        transform: translateY(6px) scale(0.96);
        transition: transform 0.22s ease;
    }

    .kantin-media-preview-trigger:hover .kantin-media-preview-overlay,
    .kantin-media-preview-trigger:focus-visible .kantin-media-preview-overlay {
        opacity: 1;
    }

    .kantin-media-preview-trigger:hover .kantin-media-preview-pill,
    .kantin-media-preview-trigger:focus-visible .kantin-media-preview-pill {
        transform: translateY(0) scale(1);
    }

    .kantin-media-preview-hint {
        position: absolute;
        top: 0.6rem;
        right: 0.6rem;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background-color: rgba(15, 23, 42, 0.62);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(4px);
        transition: opacity 0.2s ease, transform 0.2s ease;
        z-index: 2;
        pointer-events: none;
    }

    .kantin-media-preview-trigger:hover .kantin-media-preview-hint,
    .kantin-media-preview-trigger:focus-visible .kantin-media-preview-hint {
        opacity: 0;
        transform: scale(0.9);
    }

    .kantin-media-fallback {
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

    [data-bs-theme="dark"] .kantin-media-fallback {
        background: linear-gradient(135deg, #1E293B 0%, #111827 100%);
    }

    .kantin-card-media-ribbon {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(180deg, rgba(15, 23, 42, 0) 0%, rgba(15, 23, 42, 0.84) 100%);
        color: #FFFFFF;
        font-size: 0.76rem;
        font-weight: 600;
        padding: 1.15rem 0.75rem 0.45rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.5rem;
    }

    .kantin-status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }

    .kantin-status-dot.is-open {
        background-color: #22C55E;
        box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.28);
    }

    .kantin-status-dot.is-closed {
        background-color: #F59E0B;
    }

    .kantin-rank-pill {
        position: absolute;
        top: 0.65rem;
        left: 0.65rem;
        background-color: rgba(254, 243, 199, 0.96);
        color: #92400E;
        border: 1px solid rgba(217, 119, 6, 0.45);
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.25rem 0.55rem;
        border-radius: 7px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.18);
    }

    .kantin-booth-status-pill {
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

    .kantin-product-title {
        font-size: 0.96rem;
        font-weight: 700;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        overflow-wrap: anywhere;
    }

    .kantin-product-desc {
        font-size: 0.82rem;
        line-height: 1.45;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .kantin-price {
        font-size: 1.02rem;
        font-weight: 800;
        letter-spacing: -0.01em;
        font-variant-numeric: tabular-nums;
        color: var(--coop-green);
    }

    .kantin-booth-meta-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.5rem;
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
        border-radius: 9px;
        padding: 0.6rem 0.75rem;
    }

    .kantin-empty-state {
        padding: 2rem 1.25rem;
        border-radius: 10px;
        background-color: var(--coop-surface);
        border: 1px dashed var(--coop-border);
        text-align: center;
    }

    .kantin-qv-meta-box {
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
        border-radius: 9px;
        padding: 0.6rem 0.75rem;
    }

    @media (max-width: 575.98px) {
        .kantin-hero-inner {
            min-height: auto;
            padding: 1.75rem 0 1.5rem;
        }

        .kantin-catalog-shelf {
            padding: 1rem;
        }
    }
</style>
@endpush

@section('hero')
@php
    $hasActiveFilter = $search !== '' || $selectedCategory !== '' || $selectedBooth !== '' || ($selectedBudget ?? '') !== '';
@endphp

<!-- Bagian 1: Hero Full-Width Pencarian & Kategori Kantin (Siap Ditambahkan Gambar Background) -->
<section
    class="kantin-hero-search {{ ! empty($heroBgUrl) ? 'has-bg-image' : '' }}"
    @if (! empty($heroBgUrl))
        style="--hero-bg-image: url('{{ $heroBgUrl }}');"
    @endif
    aria-label="Pencarian dan Kategori Kantin"
>
    <div class="kantin-hero-inner">
        <div class="container">
            <div class="kantin-search-shell">
                <!-- Placeholder Card Terpisah untuk Masing-Masing Kategori Produk -->
                @include('public.partials.category-cards', [
                    'categories' => $categories,
                    'selectedCategory' => $selectedCategory,
                    'interactiveMode' => false,
                ])

                <!-- Bar Pencarian Horizontal Menuju Halaman Pencarian & Kategori Interaktif -->
                <form action="{{ route('products.search') }}" method="GET" class="kantin-search-frame" role="search" aria-label="Pencarian Menu Kantin">
                    @if ($selectedCategory !== '')
                        <input type="hidden" name="category" value="{{ $selectedCategory }}">
                    @endif

                    <div class="row g-2 align-items-center">
                        <div class="col-12 col-md-5">
                            <label for="q" class="visually-hidden">Cari menu makanan, minuman, atau warung</label>
                            <div class="kantin-search-input-wrap">
                                <span class="kantin-search-input-icon" aria-hidden="true">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="7"/>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                    </svg>
                                </span>
                                <input
                                    type="search"
                                    id="q"
                                    name="q"
                                    value="{{ $search }}"
                                    class="form-control"
                                    placeholder="Cari menu atau nama warung kantin..."
                                >
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <label for="budget" class="visually-hidden">Rentang Harga</label>
                            <select id="budget" name="budget" class="form-select">
                                <option value="" {{ ($selectedBudget ?? '') === '' ? 'selected' : '' }}>Semua Harga</option>
                                <option value="under_15k" {{ ($selectedBudget ?? '') === 'under_15k' ? 'selected' : '' }}>≤ Rp 15.000</option>
                                <option value="15k_25k" {{ ($selectedBudget ?? '') === '15k_25k' ? 'selected' : '' }}>Rp 15.000 - Rp 25.000</option>
                                <option value="above_25k" {{ ($selectedBudget ?? '') === 'above_25k' ? 'selected' : '' }}>> Rp 25.000</option>
                            </select>
                        </div>

                        <div class="col-6 col-md-3">
                            <label for="booth" class="visually-hidden">Pilih Warung Kantin</label>
                            <select id="booth" name="booth" class="form-select">
                                <option value="">Semua Warung ({{ $booths->count() }})</option>
                                @foreach ($booths as $b)
                                    <option value="{{ $b->slug }}" {{ $selectedBooth === $b->slug ? 'selected' : '' }}>
                                        {{ $b->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-1 d-grid">
                            <button type="submit" class="btn btn-coop-amber kantin-search-submit" aria-label="Cari produk kantin">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="11" cy="11" r="7"/>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                </svg>
                                <span class="d-md-none ms-2">Cari Menu</span>
                            </button>
                        </div>
                    </div>
                </form>

                @if ($hasActiveFilter)
                    <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-3 small">
                        <span class="text-muted-coop kantin-hero-filter-label fw-medium">Filter aktif:</span>
                        @if ($selectedCategory !== '')
                            <span class="badge bg-primary">
                                Kategori: {{ optional($categories->firstWhere('slug', $selectedCategory))->name ?? $selectedCategory }}
                            </span>
                        @endif
                        @if ($search !== '')
                            <span class="badge bg-secondary">Kata kunci: "{{ $search }}"</span>
                        @endif
                        @if (($selectedBudget ?? '') !== '')
                            <span class="badge bg-success">
                                Harga:
                                @if ($selectedBudget === 'under_15k')
                                    ≤ Rp 15.000
                                @elseif ($selectedBudget === '15k_25k')
                                    Rp 15.000 - Rp 25.000
                                @else
                                    > Rp 25.000
                                @endif
                            </span>
                        @endif
                        @if ($selectedBooth !== '')
                            <span class="badge bg-dark">
                                Warung: {{ optional($booths->firstWhere('slug', $selectedBooth))->name ?? $selectedBooth }}
                            </span>
                        @endif
                        <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary kantin-hero-reset-btn py-0 px-2" style="min-height: 30px;">
                            Reset Pencarian
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="kantin-hero-strip" aria-hidden="true"></div>
</section>
@endsection

@section('content')
<!-- Bagian 2: Produk Unggulan (Berdasarkan Skor Berbobot / Weighted Rating) -->
<section class="kantin-section-block pt-2" aria-labelledby="heading-featured">
    <div class="kantin-section-header">
        <div class="kantin-section-title-group">
            <span class="kantin-section-accent" aria-hidden="true"></span>
            <div>
                <div class="kantin-section-eyebrow">Rekomendasi Teratas</div>
                <h2 id="heading-featured" class="kantin-section-title">Produk Unggulan UMKM</h2>
            </div>
        </div>

        <a href="{{ route('products.search', ['sort' => 'popular']) }}" class="btn btn-sm btn-outline-primary px-3 kantin-section-link">
            Lihat Menu Terpopuler
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="9 18 15 12 9 6"/>
            </svg>
        </a>
    </div>

    @if ($featuredProducts->isEmpty())
        <div class="card card-coop p-4 text-center">
            <p class="mb-0 text-muted-coop small">
                Belum ada produk yang memenuhi syarat minimum penilaian untuk ditampilkan sebagai Produk Unggulan.
            </p>
        </div>
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-5 g-3">
            @foreach ($featuredProducts as $index => $featured)
                @php
                    $isFeaturedOrderable = $featured->is_available && $featured->stock > 0 && ($featured->booth->is_open ?? false);
                    $featuredRatingText = (int) $featured->ratings_count > 0
                        ? '★ ' . number_format((float) $featured->ratings_avg_stars, 1, ',', '.') . ' (' . $featured->ratings_count . ' ulasan)'
                        : 'Belum memiliki penilaian';
                @endphp
                <div class="col">
                    <article class="card card-coop kantin-interactive-card h-100 overflow-hidden">
                        <button
                            type="button"
                            class="kantin-card-media kantin-media-preview-trigger"
                            data-bs-toggle="modal"
                            data-bs-target="#quickViewProductModal"
                            data-product-id="{{ $featured->id }}"
                            data-orderable="{{ $isFeaturedOrderable ? '1' : '0' }}"
                            data-name="{{ $featured->name }}"
                            data-category="{{ $featured->category->name ?? 'Menu UMKM' }}"
                            data-booth="{{ $featured->booth->name ?? 'Warung UMKM' }}"
                            data-booth-location="{{ $featured->booth->location ?: 'Area Koperasi UNSADA' }}"
                            data-price="Rp {{ number_format((float) $featured->price, 0, ',', '.') }}"
                            data-stock="{{ $isFeaturedOrderable ? 'Tersedia (' . $featured->stock . ' porsi)' : 'Stok Habis / Warung Tutup' }}"
                            data-rating="{{ $featuredRatingText }}"
                            data-description="{{ $featured->description }}"
                            data-photo="{{ $featured->photoUrl() ?? '' }}"
                            data-url="{{ route('products.show', $featured->slug) }}"
                            aria-label="Pratinjau cepat {{ $featured->name }}"
                        >
                            @if ($featured->photoUrl())
                                <img
                                    src="{{ $featured->photoUrl() }}"
                                    alt="Foto {{ $featured->name }}"
                                >
                            @else
                                <div class="kantin-media-fallback">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <polyline points="21 15 16 10 5 21"/>
                                    </svg>
                                    <span class="small fw-medium">Foto belum tersedia</span>
                                </div>
                            @endif

                            <span class="kantin-rank-pill tabular-nums" style="z-index: 3;">
                                #{{ $index + 1 }} Unggulan
                            </span>

                            <span class="kantin-media-preview-hint" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </span>

                            <div class="kantin-media-preview-overlay" aria-hidden="true">
                                <span class="kantin-media-preview-pill">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <span>Lihat Pratinjau</span>
                                </span>
                            </div>

                            <div class="kantin-card-media-ribbon" style="z-index: 3;">
                                <span class="text-truncate">{{ $featured->booth->name }}</span>
                                <span class="tabular-nums flex-shrink-0">Stok {{ $featured->stock }}</span>
                            </div>
                        </button>

                        <div class="card-body d-flex flex-column p-3">
                            <div class="small text-muted-coop mb-1 text-truncate">
                                {{ $featured->category->name ?? 'Menu UMKM' }}
                            </div>

                            <h3 class="kantin-product-title mb-1">
                                <a href="{{ route('products.show', $featured->slug) }}" class="text-decoration-none text-reset">
                                    {{ $featured->name }}
                                </a>
                            </h3>

                            <div class="kantin-price mb-2">
                                Rp {{ number_format((float) $featured->price, 0, ',', '.') }}
                            </div>

                            <p class="kantin-product-desc text-muted-coop mb-3 flex-grow-1">
                                {{ \Illuminate\Support\Str::limit($featured->description, 75) }}
                            </p>

                            <div class="p-2 rounded bg-body-tertiary border small mb-3 tabular-nums">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-warning-emphasis">
                                        ★ {{ number_format((float) $featured->ratings_avg_stars, 1, ',', '.') }}
                                    </span>
                                    <span class="text-muted-coop">
                                        {{ $featured->ratings_count }} ulasan
                                    </span>
                                </div>
                                <div class="text-muted-coop mt-1" style="font-size: 0.74rem;">
                                    Skor terbobot: <strong>{{ number_format($featured->weighted_score, 2, ',', '.') }}</strong>
                                </div>
                            </div>

                            <a href="{{ route('products.show', $featured->slug) }}" class="btn btn-sm btn-coop-primary w-100 justify-content-center">
                                Lihat Detail & Pesan
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif
</section>

<!-- Bagian 3: Katalog Produk Terpisah per Kategori & Interaktif -->
<section class="kantin-section-block" aria-labelledby="heading-catalog">
    <div class="kantin-section-header">
        <div class="kantin-section-title-group">
            <span class="kantin-section-accent" aria-hidden="true"></span>
            <div>
                <div class="kantin-section-eyebrow">Pilihan Menu Kantin</div>
                <h2 id="heading-catalog" class="kantin-section-title">Katalog Produk</h2>
            </div>
        </div>

        <a href="{{ route('products.search') }}" class="btn btn-sm btn-outline-primary px-3 kantin-section-link">
            Cari & Filter Lengkap
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="9 18 15 12 9 6"/>
            </svg>
        </a>
    </div>

    <!-- Tab Interaktif Pemilih Rak Kategori -->
    <div class="d-flex flex-wrap gap-2 mb-4" role="tablist" aria-label="Saring rak kategori produk">
        <button
            type="button"
            class="kantin-catalog-tab {{ $selectedCategory === '' ? 'is-active' : '' }}"
            data-shelf-tab="all"
            role="tab"
            aria-selected="{{ $selectedCategory === '' ? 'true' : 'false' }}"
        >
            Semua Kategori
            <span class="kantin-tab-badge" data-tab-count="all" data-initial-count="{{ $totalCatalogProducts }}">{{ $totalCatalogProducts }}</span>
        </button>

        @foreach ($catalogShelves as $shelf)
            @php
                $shelfCat = $shelf['category'];
                $isTabActive = $selectedCategory === $shelfCat->slug;
            @endphp
            <button
                type="button"
                class="kantin-catalog-tab {{ $isTabActive ? 'is-active' : '' }}"
                data-shelf-tab="{{ $shelfCat->slug }}"
                role="tab"
                aria-selected="{{ $isTabActive ? 'true' : 'false' }}"
            >
                {{ $shelfCat->name }}
                <span class="kantin-tab-badge" data-tab-count="{{ $shelfCat->slug }}" data-initial-count="{{ $shelf['total'] }}">{{ $shelf['total'] }}</span>
            </button>
        @endforeach
    </div>

    <!-- Rak / Container Terpisah untuk Setiap Kategori (Makanan Berat, Makanan Ringan, Minuman) -->
    <div class="d-flex flex-column gap-4" id="catalogShelvesWrapper">
        @foreach ($catalogShelves as $shelf)
            @php
                $shelfCat = $shelf['category'];
                $shelfProducts = $shelf['products'];
                $hideShelfInitially = $selectedCategory !== '' && $selectedCategory !== $shelfCat->slug;
            @endphp
            <div
                class="kantin-catalog-shelf {{ $hideShelfInitially ? 'd-none' : '' }}"
                data-category-shelf="{{ $shelfCat->slug }}"
            >
                <div class="kantin-shelf-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="kantin-shelf-icon" aria-hidden="true">
                            @if ($shelfCat->slug === 'makanan-berat')
                                <svg width="26" height="26" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14 34C14 23 22 17 32 17C42 17 50 23 50 34H14Z" fill="#FEF3C7" stroke="#1B365D" stroke-width="3"/>
                                    <path d="M10 34H54C53 45 44 52 32 52C20 52 11 45 10 34Z" fill="#1B365D"/>
                                    <rect x="22" y="51" width="20" height="4" rx="2" fill="#D97706"/>
                                </svg>
                            @elseif ($shelfCat->slug === 'makanan-ringan')
                                <svg width="26" height="26" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="12" y="28" width="40" height="16" rx="8" fill="#F59E0B" stroke="#1B365D" stroke-width="3"/>
                                    <path d="M20 28C20 20 25 16 32 16C39 16 44 20 44 28H20Z" fill="#FEF3C7" stroke="#1B365D" stroke-width="3"/>
                                    <path d="M10 46H54C52 50 44 52 32 52C20 52 12 50 10 46Z" fill="#1B365D"/>
                                </svg>
                            @else
                                <svg width="26" height="26" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M36 10L44 10L38 24" stroke="#157347" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M19 22H45L41 53C40.7 54.8 39.2 56 37.4 56H26.6C24.8 56 23.3 54.8 23 53L19 22Z" fill="#FEF3C7" stroke="#1B365D" stroke-width="3"/>
                                    <path d="M21 31H43L40.5 51.5C40.3 53 39 54 37.5 54H26.5C25 54 23.7 53 23.5 51.5L21 31Z" fill="#D97706"/>
                                </svg>
                            @endif
                        </span>
                        <div>
                            <h3 class="h5 fw-bold mb-1 d-flex align-items-center flex-wrap gap-2">
                                <span>{{ $shelfCat->name }}</span>
                                <span
                                    class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle fw-semibold tabular-nums"
                                    style="font-size: 0.72rem;"
                                    data-shelf-count="{{ $shelfCat->slug }}"
                                    data-initial-count="{{ $shelf['total'] }}"
                                >
                                    {{ $shelf['total'] }} menu
                                </span>
                            </h3>
                            <div class="small text-muted-coop">
                                {{ $shelfCat->description ?: 'Pilihan produk kategori ' . $shelfCat->name . ' di kantin kampus.' }}
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('categories.show', $shelfCat->slug) }}" class="btn btn-sm btn-outline-primary px-3 kantin-section-link">
                        Jelajahi {{ $shelfCat->name }}
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </a>
                </div>

                @if ($shelfProducts->isEmpty())
                    <div class="kantin-empty-state">
                        <div class="text-muted-coop mb-2" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <line x1="9" y1="12" x2="15" y2="12"/>
                            </svg>
                        </div>
                        <p class="small text-muted-coop mb-0">
                            Belum ada produk yang tersedia pada kategori <strong>{{ $shelfCat->name }}</strong> saat ini.
                        </p>
                    </div>
                @else
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3" data-shelf-grid="{{ $shelfCat->slug }}">
                        @foreach ($shelfProducts->take(8) as $orderIdx => $product)
                            @php
                                $isProductOrderable = $product->is_available && $product->stock > 0 && ($product->booth->is_open ?? false);
                                $ratingAvg = (int) $product->ratings_count > 0 ? (float) $product->ratings_avg_stars : 0;
                                $ratingText = (int) $product->ratings_count > 0
                                    ? '★ ' . number_format($ratingAvg, 1, ',', '.') . ' (' . $product->ratings_count . ' penilaian)'
                                    : 'Belum memiliki penilaian';
                            @endphp
                            <div
                                class="col"
                                data-product-col="true"
                                data-order="{{ $orderIdx }}"
                                data-price="{{ (float) $product->price }}"
                                data-rating="{{ $ratingAvg }}"
                            >
                                <article class="card card-coop kantin-interactive-card h-100 overflow-hidden">
                                    <button
                                        type="button"
                                        class="kantin-card-media kantin-media-preview-trigger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#quickViewProductModal"
                                        data-product-id="{{ $product->id }}"
                                        data-orderable="{{ $isProductOrderable ? '1' : '0' }}"
                                        data-name="{{ $product->name }}"
                                        data-category="{{ $shelfCat->name }}"
                                        data-booth="{{ $product->booth->name ?? 'Warung UMKM' }}"
                                        data-booth-location="{{ $product->booth->location ?: 'Area Koperasi UNSADA' }}"
                                        data-price="Rp {{ number_format((float) $product->price, 0, ',', '.') }}"
                                        data-stock="{{ $isProductOrderable ? 'Tersedia (' . $product->stock . ' porsi)' : 'Stok Habis / Warung Tutup' }}"
                                        data-rating="{{ $ratingText }}"
                                        data-description="{{ $product->description }}"
                                        data-photo="{{ $product->photoUrl() ?? '' }}"
                                        data-url="{{ route('products.show', $product->slug) }}"
                                        aria-label="Pratinjau cepat {{ $product->name }}"
                                    >
                                        @if ($product->photoUrl())
                                            <img
                                                src="{{ $product->photoUrl() }}"
                                                alt="Foto {{ $product->name }}"
                                            >
                                        @else
                                            <div class="kantin-media-fallback">
                                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                                                    <circle cx="8.5" cy="8.5" r="1.5"/>
                                                    <polyline points="21 15 16 10 5 21"/>
                                                </svg>
                                                <span class="small fw-medium">Foto belum tersedia</span>
                                            </div>
                                        @endif

                                        <span class="kantin-media-preview-hint" aria-hidden="true">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                        </span>

                                        <div class="kantin-media-preview-overlay" aria-hidden="true">
                                            <span class="kantin-media-preview-pill">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                                    <circle cx="12" cy="12" r="3"/>
                                                </svg>
                                                <span>Lihat Pratinjau</span>
                                            </span>
                                        </div>

                                        <div class="kantin-card-media-ribbon" style="z-index: 3;">
                                            <span class="text-truncate">{{ $product->booth->name ?? 'Warung UMKM' }}</span>
                                            @if ($isProductOrderable)
                                                <span class="d-inline-flex align-items-center gap-1 flex-shrink-0 tabular-nums">
                                                    <span class="kantin-status-dot is-open" aria-hidden="true"></span>
                                                    Stok {{ $product->stock }}
                                                </span>
                                            @else
                                                <span class="d-inline-flex align-items-center gap-1 flex-shrink-0 text-warning">
                                                    <span class="kantin-status-dot is-closed" aria-hidden="true"></span>
                                                    Habis / Tutup
                                                </span>
                                            @endif
                                        </div>
                                    </button>

                                    <div class="card-body d-flex flex-column p-3">
                                        <h4 class="kantin-product-title mb-1">
                                            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-reset">
                                                {{ $product->name }}
                                            </a>
                                        </h4>

                                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                            <span class="kantin-price">
                                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                            </span>
                                            @if ($isProductOrderable)
                                                <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle fw-semibold" style="font-size: 0.7rem;">
                                                    Tersedia
                                                </span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle fw-semibold" style="font-size: 0.7rem;">
                                                    Tidak Tersedia
                                                </span>
                                            @endif
                                        </div>

                                        <p class="kantin-product-desc text-muted-coop mb-3 flex-grow-1">
                                            {{ \Illuminate\Support\Str::limit($product->description, 75) }}
                                        </p>

                                        <div class="border-top pt-2 mb-3 small tabular-nums">
                                            @if ((int) $product->ratings_count > 0)
                                                <span class="fw-bold text-warning-emphasis">
                                                    ★ {{ number_format($ratingAvg, 1, ',', '.') }}
                                                </span>
                                                <span class="text-muted-coop">({{ $product->ratings_count }} penilaian)</span>
                                            @else
                                                <span class="text-muted-coop fst-italic">Belum memiliki penilaian</span>
                                            @endif
                                        </div>

                                        <div class="d-flex gap-2">
                                            @if (auth()->check() && auth()->user()->isPembeli() && $isProductOrderable)
                                                <form action="{{ route('pembeli.cart.add') }}" method="POST" class="d-inline m-0">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="btn btn-sm btn-coop-amber px-2" title="Tambah 1 porsi ke Keranjang" aria-label="Tambah {{ $product->name }} ke keranjang">
                                                        + Keranjang
                                                    </button>
                                                </form>
                                            @endif
                                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-sm btn-coop-primary flex-grow-1 justify-content-center">
                                                Detail & Pesan
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>

                    @if ($shelf['total'] > 8)
                        <div class="text-center mt-4">
                            <a href="{{ route('categories.show', $shelfCat->slug) }}" class="btn btn-sm btn-outline-primary px-4">
                                Lihat Semua {{ $shelf['total'] }} Menu {{ $shelfCat->name }}
                            </a>
                        </div>
                    @endif
                @endif
            </div>
        @endforeach
    </div>
</section>

<!-- Modal Pratinjau Cepat Produk (Dapat Ditutup dengan Tombol Tutup atau Escape) -->
<div class="modal fade" id="quickViewProductModal" tabindex="-1" aria-labelledby="quickViewProductTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content card-coop overflow-hidden" style="border-radius: 14px;">
            <div class="modal-header border-bottom py-3 px-4">
                <div>
                    <span id="qvCategory" class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle mb-1">Kategori</span>
                    <h2 class="modal-title h5 fw-bold mb-0" id="quickViewProductTitle">Pratinjau Produk</h2>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup pratinjau produk"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4 align-items-start">
                    <div class="col-md-5">
                        <img
                            id="qvPhoto"
                            src=""
                            alt="Foto produk"
                            class="img-fluid rounded-3 border w-100 object-fit-cover d-none"
                            style="height: 240px;"
                        >
                        <div
                            id="qvPhotoPlaceholder"
                            class="kantin-media-fallback rounded-3 border"
                            style="height: 240px;"
                        >
                            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="3"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <polyline points="21 15 16 10 5 21"/>
                            </svg>
                            <span class="small fw-medium">Foto produk belum tersedia</span>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="h4 fw-bold text-success tabular-nums mb-3" id="qvPrice">Rp 0</div>

                        <div class="row g-2 mb-3 small">
                            <div class="col-6">
                                <div class="kantin-qv-meta-box h-100">
                                    <div class="text-muted-coop" style="font-size: 0.72rem;">Warung Penjual</div>
                                    <div class="fw-bold text-truncate" id="qvBooth">-</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="kantin-qv-meta-box h-100">
                                    <div class="text-muted-coop" style="font-size: 0.72rem;">Lokasi</div>
                                    <div class="fw-bold text-truncate" id="qvBoothLocation">-</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="kantin-qv-meta-box h-100">
                                    <div class="text-muted-coop" style="font-size: 0.72rem;">Ketersediaan</div>
                                    <div class="fw-bold" id="qvStock">-</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="kantin-qv-meta-box h-100">
                                    <div class="text-muted-coop" style="font-size: 0.72rem;">Penilaian</div>
                                    <div class="fw-bold text-warning-emphasis" id="qvRating">-</div>
                                </div>
                            </div>
                        </div>

                        <div class="kantin-qv-meta-box small">
                            <div class="fw-bold mb-1">Deskripsi Produk</div>
                            <p id="qvDescription" class="mb-0 text-muted-coop" style="white-space: pre-line; line-height: 1.5;"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top py-3 px-4 flex-wrap gap-2">
                <button type="button" class="btn btn-outline-secondary px-3" data-bs-dismiss="modal">Tutup</button>
                @if (auth()->check() && auth()->user()->isPembeli())
                    <form id="qvCartForm" action="{{ route('pembeli.cart.add') }}" method="POST" class="d-inline m-0 d-none">
                        @csrf
                        <input type="hidden" name="product_id" id="qvProductId" value="">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-coop-primary px-3">
                            + Tambah ke Keranjang
                        </button>
                    </form>
                @endif
                <a id="qvDetailLink" href="#" class="btn btn-coop-amber px-4">
                    Buka Halaman & Pesan Produk
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Bagian 4: Daftar Ringkas Warung UMKM -->
<section aria-labelledby="heading-booths">
    <div class="kantin-section-header">
        <div class="kantin-section-title-group">
            <span class="kantin-section-accent" aria-hidden="true"></span>
            <div>
                <div class="kantin-section-eyebrow">Mitra Outlet Kampus</div>
                <h2 id="heading-booths" class="kantin-section-title">Daftar Warung Penjual UMKM</h2>
                <p class="small text-muted-coop mb-0 mt-1">
                    Pilih warung untuk melihat profil penjual, lokasi blok koperasi, dan seluruh menu yang dijual pada outlet tersebut.
                </p>
            </div>
        </div>
        <a href="{{ route('booths.index') }}" class="btn btn-sm btn-outline-primary px-3 kantin-section-link">
            Buka Halaman Seluruh Warung
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="9 18 15 12 9 6"/>
            </svg>
        </a>
    </div>

    @if ($booths->isEmpty())
        <div class="card card-coop p-4 text-center">
            <p class="mb-0 text-muted-coop small">Belum ada warung UMKM yang terdaftar.</p>
        </div>
    @else
        <div class="row g-3">
            @foreach ($booths as $boothItem)
                <div class="col-md-6 col-lg-4">
                    <article class="card card-coop kantin-interactive-card h-100 overflow-hidden">
                        <a href="{{ route('booths.show', $boothItem->slug) }}" class="kantin-card-media d-block text-decoration-none">
                            @if ($boothItem->photoUrl())
                                <img
                                    src="{{ $boothItem->photoUrl() }}"
                                    alt="Foto Warung {{ $boothItem->name }}"
                                >
                            @else
                                <div class="kantin-media-fallback">
                                    <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 9l2-5h14l2 5"/>
                                        <path d="M3 9v10a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V9"/>
                                        <path d="M9 20v-6h6v6"/>
                                    </svg>
                                    <span class="small fw-medium">Foto warung belum tersedia</span>
                                </div>
                            @endif

                            @if ($boothItem->is_open)
                                <span class="kantin-booth-status-pill bg-success text-white">
                                    <span class="kantin-status-dot is-open" aria-hidden="true"></span>
                                    Buka
                                </span>
                            @else
                                <span class="kantin-booth-status-pill bg-secondary text-white">
                                    <span class="kantin-status-dot is-closed" aria-hidden="true"></span>
                                    Tutup
                                </span>
                            @endif
                        </a>

                        <div class="card-body d-flex flex-column p-3">
                            <div class="mb-2">
                                <h3 class="h6 fw-bold mb-1">
                                    <a href="{{ route('booths.show', $boothItem->slug) }}" class="text-decoration-none text-reset">
                                        {{ $boothItem->name }}
                                    </a>
                                </h3>
                                <div class="small text-muted-coop">
                                    Penjual: <span class="fw-medium">{{ $boothItem->user->name ?? '-' }}</span>
                                </div>
                            </div>

                            <p class="kantin-product-desc text-muted-coop mb-3 flex-grow-1">
                                {{ \Illuminate\Support\Str::limit($boothItem->description, 95) }}
                            </p>

                            <div class="kantin-booth-meta-grid small mb-3">
                                <div class="text-truncate">
                                    <div class="text-muted-coop" style="font-size: 0.7rem;">Lokasi</div>
                                    <div class="fw-semibold text-truncate" title="{{ $boothItem->location ?: 'Area Koperasi' }}">
                                        {{ $boothItem->location ?: 'Area Koperasi' }}
                                    </div>
                                </div>
                                <div class="border-start ps-2">
                                    <div class="text-muted-coop" style="font-size: 0.7rem;">Koleksi Menu</div>
                                    <div class="fw-semibold tabular-nums">{{ $boothItem->products_count }} produk</div>
                                </div>
                            </div>

                            <a href="{{ route('booths.show', $boothItem->slug) }}" class="btn btn-sm btn-outline-primary w-100 justify-content-center gap-1">
                                Kunjungi Warung {{ $boothItem->name }}
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="9 18 15 12 9 6"/>
                                </svg>
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection

@push('scripts')
<script>
    (function () {
        var tabButtons = Array.prototype.slice.call(document.querySelectorAll('[data-shelf-tab]'));
        var shelves = Array.prototype.slice.call(document.querySelectorAll('[data-category-shelf]'));
        var quickViewModal = document.getElementById('quickViewProductModal');

        // 1. Interaksi Tab Pemilih Rak Kategori (Klik & Navigasi Keyboard)
        function activateShelfTab(targetSlug) {
            tabButtons.forEach(function (btn) {
                var isActive = btn.getAttribute('data-shelf-tab') === targetSlug;
                btn.classList.toggle('is-active', isActive);
                btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });

            shelves.forEach(function (shelf) {
                var shelfSlug = shelf.getAttribute('data-category-shelf');
                var shouldShow = targetSlug === 'all' || shelfSlug === targetSlug;
                shelf.classList.toggle('d-none', !shouldShow);
            });
        }

        tabButtons.forEach(function (btn, idx) {
            btn.addEventListener('click', function () {
                activateShelfTab(btn.getAttribute('data-shelf-tab') || 'all');
            });

            btn.addEventListener('keydown', function (event) {
                var nextIdx = null;
                if (event.key === 'ArrowRight') {
                    nextIdx = (idx + 1) % tabButtons.length;
                } else if (event.key === 'ArrowLeft') {
                    nextIdx = (idx - 1 + tabButtons.length) % tabButtons.length;
                } else if (event.key === 'Home') {
                    nextIdx = 0;
                } else if (event.key === 'End') {
                    nextIdx = tabButtons.length - 1;
                }

                if (nextIdx !== null) {
                    event.preventDefault();
                    tabButtons[nextIdx].focus();
                    activateShelfTab(tabButtons[nextIdx].getAttribute('data-shelf-tab') || 'all');
                }
            });
        });

        // 2. Modal Pratinjau Cepat Produk (Quick View)
        if (quickViewModal) {
            var qvCategory = document.getElementById('qvCategory');
            var qvTitle = document.getElementById('quickViewProductTitle');
            var qvPrice = document.getElementById('qvPrice');
            var qvBooth = document.getElementById('qvBooth');
            var qvBoothLocation = document.getElementById('qvBoothLocation');
            var qvStock = document.getElementById('qvStock');
            var qvRating = document.getElementById('qvRating');
            var qvDescription = document.getElementById('qvDescription');
            var qvDetailLink = document.getElementById('qvDetailLink');
            var qvPhoto = document.getElementById('qvPhoto');
            var qvPhotoPlaceholder = document.getElementById('qvPhotoPlaceholder');
            var qvCartForm = document.getElementById('qvCartForm');
            var qvProductId = document.getElementById('qvProductId');

            quickViewModal.addEventListener('show.bs.modal', function (event) {
                var trigger = event.relatedTarget;
                if (!trigger) {
                    return;
                }

                var productId = trigger.getAttribute('data-product-id') || '';
                var isOrderable = trigger.getAttribute('data-orderable') === '1';
                var name = trigger.getAttribute('data-name') || 'Produk UMKM';
                var category = trigger.getAttribute('data-category') || 'Kategori';
                var booth = trigger.getAttribute('data-booth') || 'Warung UMKM';
                var boothLocation = trigger.getAttribute('data-booth-location') || 'Area Koperasi UNSADA';
                var price = trigger.getAttribute('data-price') || 'Rp 0';
                var stock = trigger.getAttribute('data-stock') || '-';
                var rating = trigger.getAttribute('data-rating') || 'Belum memiliki penilaian';
                var description = trigger.getAttribute('data-description') || 'Belum ada deskripsi tambahan.';
                var photoUrl = trigger.getAttribute('data-photo') || '';
                var detailUrl = trigger.getAttribute('data-url') || '#';

                if (qvCategory) qvCategory.textContent = category;
                if (qvTitle) qvTitle.textContent = name;
                if (qvPrice) qvPrice.textContent = price;
                if (qvBooth) qvBooth.textContent = booth;
                if (qvBoothLocation) qvBoothLocation.textContent = boothLocation;
                if (qvStock) qvStock.textContent = stock;
                if (qvRating) qvRating.textContent = rating;
                if (qvDescription) qvDescription.textContent = description;
                if (qvDetailLink) qvDetailLink.setAttribute('href', detailUrl);

                if (qvCartForm && qvProductId) {
                    if (isOrderable && productId !== '') {
                        qvProductId.value = productId;
                        qvCartForm.classList.remove('d-none');
                    } else {
                        qvProductId.value = '';
                        qvCartForm.classList.add('d-none');
                    }
                }

                if (qvPhoto && qvPhotoPlaceholder) {
                    if (photoUrl !== '') {
                        qvPhoto.setAttribute('src', photoUrl);
                        qvPhoto.setAttribute('alt', 'Foto ' + name);
                        qvPhoto.classList.remove('d-none');
                        qvPhotoPlaceholder.classList.add('d-none');
                    } else {
                        qvPhoto.setAttribute('src', '');
                        qvPhoto.classList.add('d-none');
                        qvPhotoPlaceholder.classList.remove('d-none');
                    }
                }
            });
        }
    })();
</script>
@endpush
