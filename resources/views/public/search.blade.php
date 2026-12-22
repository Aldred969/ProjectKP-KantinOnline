@extends('layouts.app')

@section('title', $activeCategory ? 'Kategori ' . $activeCategory->name : 'Pencarian Menu Kantin')

@push('styles')
<style>
    .kantin-cat-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        background-color: var(--coop-card-bg);
        color: var(--coop-text-main);
        border: 1.5px solid var(--coop-border);
        border-radius: 12px;
        padding: 0.9rem 0.65rem;
        min-height: 112px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.06);
        transition: border-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
    }

    .kantin-cat-card:hover {
        border-color: var(--coop-navy);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.1);
        color: var(--coop-text-main);
        transform: translateY(-2px);
    }

    .kantin-cat-card.is-active {
        background-color: var(--coop-amber-bg);
        border-color: var(--coop-amber);
        box-shadow: 0 6px 16px rgba(180, 83, 9, 0.14);
        color: var(--coop-text-main);
    }

    .kantin-cat-card-icon {
        width: 48px;
        height: 48px;
        margin-bottom: 0.45rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .kantin-cat-card-title {
        font-size: 0.875rem;
        font-weight: 700;
        line-height: 1.25;
        text-align: center;
    }

    .kantin-cat-card-count {
        font-size: 0.75rem;
        color: var(--coop-text-muted);
        margin-top: 2px;
    }

    .kantin-result-summary {
        background-color: var(--coop-card-bg);
        border: 1px solid var(--coop-border);
        border-radius: 8px;
        padding: 0.85rem 1rem;
    }

    .kantin-product-ribbon {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(15, 23, 42, 0.78);
        color: #FFFFFF;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.35rem 0.65rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.5rem;
    }

    .kantin-search-card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
        min-width: 0;
    }

    .kantin-search-card-info {
        flex: 1 1 0%;
        min-width: 0;
        overflow: hidden;
    }

    .kantin-search-product-title {
        font-size: 0.98rem;
        font-weight: 700;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .kantin-sidebar-filter {
        position: sticky;
        top: 112px;
    }

    @media (max-width: 991.98px) {
        .kantin-sidebar-filter {
            position: static;
        }
    }
</style>
@endpush

@section('content')
@php
    $budgetSteps = [
        0 => 'Rp 0',
        5000 => 'Rp 5.000',
        10000 => 'Rp 10.000',
        15000 => 'Rp 15.000',
        20000 => 'Rp 20.000',
        25000 => 'Rp 25.000',
        30000 => 'Rp 30.000',
        50000 => 'Rp 50.000',
    ];
    $hasAnyFilter = $search !== '' || $selectedCategory !== '' || $selectedBooth !== '' || $minPrice !== null || $maxPrice !== null || $sort !== 'popular';
@endphp

<!-- Breadcrumb Navigasi -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('home') }}" class="text-decoration-none fw-semibold">Beranda</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('products.search') }}" class="text-decoration-none">Pencarian</a>
        </li>
        <li class="breadcrumb-item active fw-semibold" id="breadcrumbCategoryLabel" aria-current="page">
            {{ $activeCategory ? $activeCategory->name : 'Semua Menu Kantin' }}
        </li>
    </ol>
</nav>

<div class="row g-4 align-items-start">
    <!-- Kolom Kiri: Sidebar Filter Interaktif (Seperti Referensi) -->
    <aside class="col-lg-3" aria-label="Filter Pencarian Produk">
        <div class="card card-coop shadow-sm p-3 kantin-sidebar-filter">
            <h1 class="h6 fw-bold pb-2 mb-3 border-bottom">Filter Menu Kantin</h1>

            <form id="interactiveSearchForm" action="{{ route('products.search') }}" method="GET" novalidate>
                <div class="mb-3">
                    <label for="search_q" class="form-label small fw-bold mb-1">Kata Kunci Menu / Warung</label>
                    <input
                        type="search"
                        id="search_q"
                        name="q"
                        value="{{ $search }}"
                        class="form-control form-control-sm"
                        placeholder="Ketik nama menu atau warung..."
                        autocomplete="off"
                    >
                </div>

                <div class="mb-3">
                    <label for="search_category" class="form-label small fw-bold mb-1">Menu (Kategori)</label>
                    <select id="search_category" name="category" class="form-select form-select-sm">
                        <option value="">Semua Menu</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ $selectedCategory === $cat->slug ? 'selected' : '' }}>
                                {{ $cat->name }} ({{ $cat->products_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="search_booth" class="form-label small fw-bold mb-1">Pilih Warung Kantin</label>
                    <select id="search_booth" name="booth" class="form-select form-select-sm">
                        <option value="">Semua Warung ({{ $booths->count() }})</option>
                        @foreach ($booths as $b)
                            <option value="{{ $b->slug }}" {{ $selectedBooth === $b->slug ? 'selected' : '' }}>
                                {{ $b->name }}{{ $b->location ? ' (' . $b->location . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <span class="form-label small fw-bold d-block mb-1">Budget (Rentang Harga)</span>
                    <div class="d-flex align-items-center gap-2">
                        <select id="search_min_price" name="min_price" class="form-select form-select-sm" aria-label="Harga Minimum">
                            <option value="">Min</option>
                            @foreach ($budgetSteps as $amount => $label)
                                <option value="{{ $amount }}" {{ $minPrice !== null && $minPrice === $amount ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <span class="small text-muted-coop">s/d</span>
                        <select id="search_max_price" name="max_price" class="form-select form-select-sm" aria-label="Harga Maksimum">
                            <option value="">Max</option>
                            @foreach ($budgetSteps as $amount => $label)
                                @if ($amount > 0)
                                    <option value="{{ $amount }}" {{ $maxPrice !== null && $maxPrice === $amount ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="search_sort" class="form-label small fw-bold mb-1">Cari Berdasarkan</label>
                    <select id="search_sort" name="sort" class="form-select form-select-sm">
                        <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Popularitas & Rating</option>
                        <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Menu Terbaru</option>
                        <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-coop-amber justify-content-center fw-bold">
                        CARI
                    </button>
                    <button
                        type="button"
                        id="resetFilterBtn"
                        class="btn btn-sm btn-outline-secondary justify-content-center {{ $hasAnyFilter ? '' : 'd-none' }}"
                    >
                        Reset Semua Filter
                    </button>
                </div>
            </form>
        </div>
    </aside>

    <!-- Kolom Kanan: Kartu Kategori Terpisah + Hasil Pencarian Interaktif -->
    <section class="col-lg-9" aria-label="Hasil Pencarian Produk Kantin">
        <!-- Placeholder Card Terpisah untuk Kategori Produk -->
        <div class="mb-4" id="categoryCardsStrip">
            @include('public.partials.category-cards', [
                'categories' => $categories,
                'selectedCategory' => $selectedCategory,
                'interactiveMode' => true,
            ])
        </div>

        <!-- Status Loading saat Filter Interaktif Berjalan -->
        <div id="searchLoadingState" class="alert alert-info border-0 py-2 px-3 small d-none align-items-center gap-2 mb-3" role="status" aria-live="polite">
            <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
            <span>Sedang memuat daftar menu kantin...</span>
        </div>

        <!-- Status Error jika Gagal Memuat -->
        <div id="searchErrorState" class="alert alert-danger border-0 py-2 px-3 small d-none align-items-center justify-content-between gap-2 mb-3" role="alert">
            <span>Gagal memuat hasil pencarian. Periksa koneksi Anda lalu coba lagi.</span>
            <button type="button" id="retrySearchBtn" class="btn btn-sm btn-outline-danger py-0 px-2" style="min-height: 30px;">
                Coba Lagi
            </button>
        </div>

        <!-- Daftar Produk Hasil Pencarian -->
        <div id="searchResultsContainer">
            @include('public.partials.search-results')
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('interactiveSearchForm');
        var qInput = document.getElementById('search_q');
        var categorySelect = document.getElementById('search_category');
        var boothSelect = document.getElementById('search_booth');
        var minPriceSelect = document.getElementById('search_min_price');
        var maxPriceSelect = document.getElementById('search_max_price');
        var sortSelect = document.getElementById('search_sort');
        var resetBtn = document.getElementById('resetFilterBtn');
        var resultsContainer = document.getElementById('searchResultsContainer');
        var loadingState = document.getElementById('searchLoadingState');
        var errorState = document.getElementById('searchErrorState');
        var retryBtn = document.getElementById('retrySearchBtn');
        var breadcrumbLabel = document.getElementById('breadcrumbCategoryLabel');
        var categoryCards = document.querySelectorAll('[data-category-card="true"]');

        if (!form || !resultsContainer) return;

        var searchEndpoint = @json(route('products.search'));
        var categoryBaseUrl = @json(url('/kategori'));
        var debounceTimer = null;
        var activeController = null;
        var lastPage = 1;

        function buildQueryParams(page) {
            var params = new URLSearchParams();
            var qVal = qInput ? qInput.value.trim() : '';
            var catVal = categorySelect ? categorySelect.value : '';
            var boothVal = boothSelect ? boothSelect.value : '';
            var minVal = minPriceSelect ? minPriceSelect.value : '';
            var maxVal = maxPriceSelect ? maxPriceSelect.value : '';
            var sortVal = sortSelect ? sortSelect.value : 'popular';

            if (qVal !== '') params.set('q', qVal);
            if (catVal !== '') params.set('category', catVal);
            if (boothVal !== '') params.set('booth', boothVal);
            if (minVal !== '') params.set('min_price', minVal);
            if (maxVal !== '') params.set('max_price', maxVal);
            if (sortVal !== '' && sortVal !== 'popular') params.set('sort', sortVal);
            if (page && page > 1) params.set('page', String(page));

            return params;
        }

        function updateResetVisibility() {
            if (!resetBtn) return;
            var hasFilter =
                (qInput && qInput.value.trim() !== '') ||
                (categorySelect && categorySelect.value !== '') ||
                (boothSelect && boothSelect.value !== '') ||
                (minPriceSelect && minPriceSelect.value !== '') ||
                (maxPriceSelect && maxPriceSelect.value !== '') ||
                (sortSelect && sortSelect.value !== 'popular');

            resetBtn.classList.toggle('d-none', !hasFilter);
        }

        function syncCategoryCards(activeSlug) {
            categoryCards.forEach(function (card) {
                var slug = card.getAttribute('data-category-slug') || '';
                var isActive = slug === activeSlug;
                card.classList.toggle('is-active', isActive);
                card.setAttribute('aria-current', isActive ? 'page' : 'false');
            });
        }

        function updateBrowserUrl(params) {
            var catVal = params.get('category') || '';
            var cleanParams = new URLSearchParams(params.toString());
            cleanParams.delete('partial');

            var targetUrl;
            if (catVal !== '') {
                cleanParams.delete('category');
                var queryStr = cleanParams.toString();
                targetUrl = categoryBaseUrl + '/' + encodeURIComponent(catVal) + (queryStr ? '?' + queryStr : '');
            } else {
                var queryStrAll = cleanParams.toString();
                targetUrl = searchEndpoint + (queryStrAll ? '?' + queryStrAll : '');
            }

            if (window.history && window.history.replaceState) {
                window.history.replaceState({}, '', targetUrl);
            }
        }

        function setLoading(isLoading) {
            if (loadingState) {
                loadingState.classList.toggle('d-none', !isLoading);
                loadingState.classList.toggle('d-flex', isLoading);
            }
            resultsContainer.style.opacity = isLoading ? '0.6' : '1';
        }

        function setError(hasError) {
            if (errorState) {
                errorState.classList.toggle('d-none', !hasError);
                errorState.classList.toggle('d-flex', hasError);
            }
        }

        function fetchResults(page) {
            lastPage = page || 1;
            var params = buildQueryParams(lastPage);
            updateResetVisibility();
            syncCategoryCards(categorySelect ? categorySelect.value : '');
            updateBrowserUrl(params);

            var fetchParams = new URLSearchParams(params.toString());
            fetchParams.set('partial', '1');

            if (activeController) {
                activeController.abort();
            }
            activeController = new AbortController();

            setError(false);
            setLoading(true);

            fetch(searchEndpoint + '?' + fetchParams.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                signal: activeController.signal
            })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('HTTP ' + response.status);
                    }
                    return response.json();
                })
                .then(function (data) {
                    resultsContainer.innerHTML = data.html;
                    if (breadcrumbLabel && data.category_name) {
                        breadcrumbLabel.textContent = data.category_name;
                    }
                    syncCategoryCards(data.category_slug || '');
                    bindDynamicResultLinks();
                })
                .catch(function (err) {
                    if (err && err.name === 'AbortError') return;
                    setError(true);
                })
                .finally(function () {
                    setLoading(false);
                });
        }

        function resetAllFilters() {
            if (qInput) qInput.value = '';
            if (categorySelect) categorySelect.value = '';
            if (boothSelect) boothSelect.value = '';
            if (minPriceSelect) minPriceSelect.value = '';
            if (maxPriceSelect) maxPriceSelect.value = '';
            if (sortSelect) sortSelect.value = 'popular';
            fetchResults(1);
        }

        function bindDynamicResultLinks() {
            var paginationLinks = resultsContainer.querySelectorAll('#searchPaginationWrapper a.page-link');
            paginationLinks.forEach(function (link) {
                link.addEventListener('click', function (event) {
                    event.preventDefault();
                    var urlObj = new URL(link.href, window.location.origin);
                    var nextPage = parseInt(urlObj.searchParams.get('page') || '1', 10);
                    fetchResults(isNaN(nextPage) ? 1 : nextPage);
                    resultsContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            });

            var inlineResetLinks = resultsContainer.querySelectorAll('[data-reset-search="true"]');
            inlineResetLinks.forEach(function (btn) {
                btn.addEventListener('click', function (event) {
                    event.preventDefault();
                    resetAllFilters();
                });
            });
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            fetchResults(1);
        });

        if (qInput) {
            qInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    fetchResults(1);
                }, 300);
            });
        }

        [categorySelect, boothSelect, minPriceSelect, maxPriceSelect, sortSelect].forEach(function (selectEl) {
            if (selectEl) {
                selectEl.addEventListener('change', function () {
                    fetchResults(1);
                });
            }
        });

        categoryCards.forEach(function (card) {
            card.addEventListener('click', function (event) {
                event.preventDefault();
                var slug = card.getAttribute('data-category-slug') || '';
                if (categorySelect) {
                    categorySelect.value = slug;
                }
                fetchResults(1);
            });
        });

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                resetAllFilters();
            });
        }

        if (retryBtn) {
            retryBtn.addEventListener('click', function () {
                fetchResults(lastPage);
            });
        }

        bindDynamicResultLinks();
    })();
</script>
@endpush
