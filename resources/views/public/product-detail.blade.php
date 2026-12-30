@extends('layouts.app')

@section('title', $product->name)

@push('styles')
<style>
    .pd-title,
    .pd-desc,
    .pd-break-word {
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .pd-media-frame {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--coop-border);
        background-color: var(--coop-surface);
    }

    .pd-media-frame img {
        width: 100%;
        max-height: 340px;
        object-fit: cover;
        display: block;
    }

    .pd-meta-strip {
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
        border-radius: 11px;
        padding: 0.85rem 1rem;
    }

    .pd-reviews-section {
        border-top: 1px solid var(--coop-border);
        padding-top: 1.5rem;
        margin-top: 1.5rem;
    }

    .pd-rating-summary {
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
        border-radius: 12px;
        padding: 1rem 1.1rem;
    }

    .pd-rating-score {
        font-size: 2.15rem;
        font-weight: 800;
        line-height: 1;
        color: var(--coop-text-main);
    }

    .pd-rating-stars {
        color: #D97706;
        letter-spacing: 0.06em;
        font-size: 0.95rem;
    }

    [data-bs-theme="dark"] .pd-rating-stars {
        color: #FBBF24;
    }

    .pd-bar-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.74rem;
    }

    .pd-bar-track {
        flex: 1 1 auto;
        height: 7px;
        border-radius: 999px;
        background-color: var(--coop-border);
        overflow: hidden;
    }

    .pd-bar-fill {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #D97706 0%, #F59E0B 100%);
    }

    .pd-star-filter-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
    }

    .pd-star-chip {
        border: 1px solid var(--coop-border);
        background-color: var(--coop-card-bg);
        color: var(--coop-text-muted);
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.3rem 0.7rem;
        min-height: 34px;
        border-radius: 999px;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .pd-star-chip:hover {
        border-color: var(--coop-navy);
        color: var(--coop-text-main);
    }

    .pd-star-chip.is-active {
        background-color: var(--coop-navy);
        border-color: var(--coop-navy);
        color: #FFFFFF;
    }

    .pd-reviews-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        max-height: 460px;
        overflow-y: auto;
        padding-right: 2px;
    }

    .pd-review-item {
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
        border-radius: 11px;
        padding: 0.9rem 1rem;
    }

    .pd-review-avatar {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background-color: rgba(27, 54, 93, 0.12);
        color: var(--coop-navy);
        font-weight: 800;
        font-size: 0.82rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    [data-bs-theme="dark"] .pd-review-avatar {
        background-color: rgba(147, 197, 253, 0.16);
        color: #93C5FD;
    }

    .pd-review-empty {
        background-color: var(--coop-surface);
        border: 1px dashed var(--coop-border);
        border-radius: 12px;
        padding: 1.75rem 1.25rem;
        text-align: center;
    }

    @media (min-width: 992px) {
        .pd-order-sticky {
            position: sticky;
            top: 96px;
        }
    }
</style>
@endpush

@section('content')
@php
    $totalRatings = $product->ratings->count();
    $avgRating = $totalRatings > 0 ? (float) ($product->ratings_avg_stars ?? $product->ratings->avg('stars')) : 0.0;
    $roundedStars = (int) round($avgRating);
    $starDistribution = [];
    for ($s = 5; $s >= 1; $s--) {
        $countForStar = $product->ratings->where('stars', $s)->count();
        $starDistribution[$s] = [
            'count' => $countForStar,
            'percent' => $totalRatings > 0 ? round(($countForStar / $totalRatings) * 100) : 0,
        ];
    }
@endphp

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('booths.show', $product->booth->slug) }}" class="text-decoration-none">{{ $product->booth->name }}</a></li>
        <li class="breadcrumb-item active text-truncate" style="max-width: 320px;" aria-current="page">{{ $product->name }}</li>
    </ol>
</nav>

<div class="row g-4 align-items-start mb-4">
    <!-- Kolom Kiri: Detail Produk, Deskripsi, serta Rating & Ulasan Terintegrasi -->
    <div class="col-lg-7">
        <div class="card card-coop shadow-sm p-4">
            <div class="pd-media-frame mb-3">
                @if ($product->photoUrl())
                    <img
                        src="{{ $product->photoUrl() }}"
                        alt="Foto {{ $product->name }}"
                    >
                @else
                    <div class="d-flex flex-column justify-content-center align-items-center bg-body-secondary text-muted-coop p-5" style="height: 260px;">
                        <span class="fw-semibold">Foto produk belum diunggah</span>
                        <span class="small mt-1">{{ $product->name }} ({{ $product->category->name ?? 'Menu UMKM' }})</span>
                    </div>
                @endif
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle">
                    Kategori: {{ $product->category->name ?? 'Umum' }}
                </span>
                @if ($product->canBeOrdered())
                    <span class="badge bg-success">Tersedia (Stok: {{ $product->stock }} porsi)</span>
                @else
                    <span class="badge bg-danger">Stok Habis / Warung Tutup</span>
                @endif
            </div>

            <h1 class="h3 fw-bold pd-title mb-2">{{ $product->name }}</h1>

            <div class="h4 fw-bold text-success tabular-nums mb-3">
                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
            </div>

            <div class="pd-meta-strip mb-3 small">
                <div class="row gy-2">
                    <div class="col-sm-6">
                        <div class="text-muted-coop">Penilaian Pembeli</div>
                        @if ($totalRatings > 0)
                            <div class="fw-bold text-warning-emphasis tabular-nums">
                                &#9733; {{ number_format($avgRating, 2, ',', '.') }} dari 5,00
                                <span class="text-muted-coop fw-normal">({{ $totalRatings }} ulasan)</span>
                            </div>
                        @else
                            <div class="fst-italic text-muted-coop">Produk ini belum memiliki penilaian</div>
                        @endif
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted-coop">Dijual oleh Warung</div>
                        <div class="fw-semibold">
                            <a href="{{ route('booths.show', $product->booth->slug) }}" class="text-decoration-none">
                                {{ $product->booth->name }}
                            </a>
                            <span class="text-muted-coop fw-normal">({{ $product->booth->location ?: 'Area Koperasi' }})</span>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="h6 fw-bold mb-2">Deskripsi Produk</h2>
                <p class="text-muted-coop pd-desc mb-0" style="white-space: pre-line; line-height: 1.55;">{{ $product->description }}</p>
            </div>

            <!-- Bagian Rating & Ulasan Pembeli Terintegrasi (Mengisi Bagian Bawah Card Produk) -->
            <section class="pd-reviews-section" aria-labelledby="heading-reviews" id="productReviewsBlock">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h2 id="heading-reviews" class="h6 fw-bold mb-0">
                            Ulasan & Rating Pembeli ({{ $totalRatings }})
                        </h2>
                        <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle" style="font-size: 0.68rem;">
                            Pembeli Terverifikasi
                        </span>
                    </div>
                    <span class="small text-muted-coop">Dari pesanan berstatus Siap</span>
                </div>

                @if ($product->ratings->isEmpty())
                    <div class="pd-review-empty">
                        <div class="text-muted-coop mb-2" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                            </svg>
                        </div>
                        <div class="fw-semibold small mb-1">Belum Ada Penilaian</div>
                        <p class="small text-muted-coop mb-0">
                            Jadilah pembeli pertama yang memberikan ulasan setelah pesanan Anda selesai berstatus <strong>Siap</strong>.
                        </p>
                    </div>
                @else
                    <!-- Ringkasan Skor & Distribusi Bintang 5 ke 1 -->
                    <div class="pd-rating-summary mb-3">
                        <div class="row g-3 align-items-center">
                            <div class="col-sm-4 text-center text-sm-start border-sm-end">
                                <div class="pd-rating-score tabular-nums mb-1">
                                    {{ number_format($avgRating, 1, ',', '.') }}
                                </div>
                                <div class="pd-rating-stars mb-1" aria-label="Rata-rata {{ number_format($avgRating, 1, ',', '.') }} dari 5 bintang">
                                    {{ str_repeat('★', $roundedStars) }}{{ str_repeat('☆', max(0, 5 - $roundedStars)) }}
                                </div>
                                <div class="small text-muted-coop tabular-nums">
                                    dari 5,0 &middot; {{ $totalRatings }} ulasan
                                </div>
                            </div>

                            <div class="col-sm-8">
                                <div class="d-flex flex-column gap-1">
                                    @foreach ($starDistribution as $starNum => $info)
                                        <div class="pd-bar-row tabular-nums">
                                            <span class="fw-semibold text-nowrap" style="width: 34px;">{{ $starNum }} &#9733;</span>
                                            <div class="pd-bar-track" aria-hidden="true">
                                                <div class="pd-bar-fill" style="width: {{ $info['percent'] }}%;"></div>
                                            </div>
                                            <span class="text-muted-coop text-end" style="width: 24px;">{{ $info['count'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Bintang Interaktif -->
                    @if ($totalRatings > 1)
                        <div class="pd-star-filter-strip mb-3" role="tablist" aria-label="Saring ulasan berdasarkan bintang">
                            <button type="button" class="pd-star-chip is-active" data-review-star="all" aria-selected="true">
                                Semua ({{ $totalRatings }})
                            </button>
                            @foreach ($starDistribution as $starNum => $info)
                                @if ($info['count'] > 0)
                                    <button type="button" class="pd-star-chip" data-review-star="{{ $starNum }}" aria-selected="false">
                                        {{ $starNum }} &#9733; ({{ $info['count'] }})
                                    </button>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    <!-- Daftar Kartu Ulasan -->
                    <div class="pd-reviews-list" data-reviews-list>
                        @foreach ($product->ratings as $rating)
                            @php
                                $reviewerName = $rating->user->name ?? 'Pembeli';
                                $reviewerInitial = strtoupper(mb_substr($reviewerName, 0, 1));
                            @endphp
                            <article class="pd-review-item" data-review-item-star="{{ (int) $rating->stars }}">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <div class="d-flex align-items-center gap-2 min-w-0">
                                        <span class="pd-review-avatar" aria-hidden="true">{{ $reviewerInitial }}</span>
                                        <div class="min-w-0">
                                            <div class="fw-bold small text-truncate">{{ $reviewerName }}</div>
                                            <div class="text-muted-coop tabular-nums" style="font-size: 0.72rem;">
                                                Ditulis pada {{ $rating->created_at?->format('d M Y, H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle tabular-nums flex-shrink-0">
                                        {{ str_repeat('★', (int) $rating->stars) }}{{ str_repeat('☆', 5 - (int) $rating->stars) }}
                                        ({{ $rating->stars }}/5)
                                    </span>
                                </div>
                                <p class="small mb-0 pd-break-word {{ $rating->comment ? 'text-body' : 'text-muted-coop fst-italic' }}" style="line-height: 1.5;">
                                    {{ $rating->comment ?: 'Pembeli memberikan rating bintang tanpa komentar tertulis.' }}
                                </p>
                            </article>
                        @endforeach
                    </div>

                    <div class="pd-review-empty d-none mt-2" data-reviews-filter-empty>
                        <div class="small text-muted-coop">Belum ada ulasan dengan pilihan bintang ini.</div>
                    </div>
                @endif
            </section>
        </div>
    </div>

    <!-- Kolom Kanan: Panel Pemesanan Produk -->
    <div class="col-lg-5">
        <div class="card card-coop shadow-sm p-4 pd-order-sticky">
            <h2 class="h5 fw-bold mb-2">Formulir Pemesanan Produk</h2>
            <p class="small text-muted-coop mb-3">
                Satu pesanan berlaku untuk satu warung (<strong>{{ $product->booth->name }}</strong>). Sebelum pesanan disimpan, sistem akan menampilkan halaman <strong>Ringkasan Pesanan</strong> untuk Anda periksa.
            </p>

            @guest
                <div class="alert alert-info border-0 small mb-3">
                    Anda harus masuk menggunakan akun <strong>Pembeli</strong> untuk memesan produk ini.
                </div>
                <div class="d-grid gap-2">
                    <a href="{{ route('login') }}" class="btn btn-coop-primary justify-content-center">
                        Masuk untuk Memesan Produk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-secondary justify-content-center">
                        Daftar Akun Pembeli Baru
                    </a>
                </div>
            @else
                @if (! auth()->user()->isPembeli())
                    <div class="alert alert-warning border-0 small mb-0">
                        Anda sedang masuk sebagai <strong>{{ strtoupper(auth()->user()->role) }}</strong>. Fitur pemesanan produk hanya dapat dilakukan menggunakan akun <strong>Pembeli</strong>.
                    </div>
                @elseif (! $product->canBeOrdered())
                    <div class="alert alert-danger border-0 small mb-0">
                        Maaf, produk ini sedang tidak dapat dipesan karena stok habis atau warung sedang tutup.
                    </div>
                @else
                    @php
                        $boothDeliveryFee = $product->booth->deliveryFeeAmount();
                    @endphp

                    <!-- Langkah Utama: Tambahkan Produk ke Keranjang Belanja Terlebih Dahulu -->
                    <div class="p-3 rounded border bg-body-tertiary mb-3">
                        <div class="fw-bold small mb-2">Langkah 1: Tambahkan ke Keranjang Belanja</div>
                        <form action="{{ route('pembeli.cart.add') }}" method="POST" class="row g-2 align-items-end">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div class="col-5">
                                <label for="cart_qty_main" class="form-label small text-muted-coop mb-1">Jumlah Porsi</label>
                                <input
                                    type="number"
                                    id="cart_qty_main"
                                    name="quantity"
                                    value="1"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    class="form-control tabular-nums"
                                    required
                                >
                            </div>
                            <div class="col-7 d-grid">
                                <button type="submit" name="redirect_to" value="cart" class="btn btn-coop-primary justify-content-center">
                                    + Tambah ke Keranjang
                                </button>
                            </div>
                        </form>
                        <div class="small text-muted-coop mt-2">
                            Anda dapat memilah beberapa menu terlebih dahulu di <a href="{{ route('pembeli.cart.index') }}" class="fw-semibold text-decoration-none">Keranjang Belanja</a> sebelum memproses pembayaran.
                        </div>
                    </div>

                    <details class="border rounded p-3">
                        <summary class="fw-semibold small" style="cursor: pointer;">
                            Atau Pesan Langsung Sekarang (Checkout Cepat)
                        </summary>

                        <form action="{{ route('pembeli.orders.preview') }}" method="POST" class="mt-3">
                            @csrf
                            <input type="hidden" name="booth_id" value="{{ $product->booth_id }}">

                            <div class="mb-3 p-3 rounded border bg-body-tertiary">
                                <label for="qty_main" class="form-label fw-semibold pd-break-word mb-1">
                                    Jumlah Porsi "{{ $product->name }}"
                                </label>
                                <div class="small text-muted-coop mb-2">
                                    Harga Satuan: Rp {{ number_format((float) $product->price, 0, ',', '.') }} (Maksimal {{ $product->stock }} porsi)
                                </div>
                                <input
                                    type="number"
                                    id="qty_main"
                                    name="items[{{ $product->id }}]"
                                    value="{{ old('items.' . $product->id, 1) }}"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    class="form-control"
                                    required
                                >
                            </div>

                            @if ($otherBoothProducts->isNotEmpty())
                                <div class="mb-3">
                                    <div class="fw-semibold small mb-2">
                                        Tambah Menu Lain dari {{ $product->booth->name }} (Opsional):
                                    </div>
                                    <div class="border rounded p-2 bg-body-tertiary" style="max-height: 220px; overflow-y: auto;">
                                        @foreach ($otherBoothProducts as $other)
                                            <div class="d-flex justify-content-between align-items-center gap-2 py-2 border-bottom last-border-0">
                                                <div class="small min-w-0">
                                                    <div class="fw-semibold pd-break-word">{{ $other->name }}</div>
                                                    <div class="text-muted-coop">
                                                        Rp {{ number_format((float) $other->price, 0, ',', '.') }} &middot; Stok {{ $other->stock }}
                                                    </div>
                                                </div>
                                                <div style="width: 82px; flex-shrink: 0;">
                                                    <input
                                                        type="number"
                                                        name="items[{{ $other->id }}]"
                                                        value="{{ old('items.' . $other->id, 0) }}"
                                                        min="0"
                                                        max="{{ $other->stock }}"
                                                        class="form-control form-control-sm text-center"
                                                        aria-label="Jumlah {{ $other->name }}"
                                                    >
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="mb-3">
                                @include('partials.payment-method-selector', [
                                    'idPrefix' => 'directPay_' . $product->id,
                                    'name' => 'payment_method',
                                    'deliveryName' => 'delivery_method',
                                    'booth' => $product->booth,
                                    'selected' => old('payment_method', \App\Models\Order::PAYMENT_TRANSFER),
                                    'selectedDelivery' => old('delivery_method', \App\Models\Order::DELIVERY_PICKUP),
                                    'layout' => 'stack',
                                ])
                                <div class="form-text small mt-2">
                                    Info Warung: {{ $product->booth->payment_info ?: 'Silakan pilih metode pembayaran yang tersedia.' }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="notes" class="form-label fw-semibold small">Catatan Pesanan / Lokasi Pengantaran (Opsional)</label>
                                <textarea
                                    id="notes"
                                    name="notes"
                                    rows="2"
                                    class="form-control"
                                    placeholder="Contoh: Sambal dipisah, atau cantumkan gedung/ruangan jika memilih Delivery..."
                                >{{ old('notes') }}</textarea>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-coop-amber justify-content-center">
                                    Lanjut ke Pembayaran Langsung
                                </button>
                            </div>
                        </form>
                    </details>
                @endif
            @endguest
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var block = document.getElementById('productReviewsBlock');
        if (!block) return;

        var chips = Array.prototype.slice.call(block.querySelectorAll('[data-review-star]'));
        var items = Array.prototype.slice.call(block.querySelectorAll('[data-review-item-star]'));
        var emptyNotice = block.querySelector('[data-reviews-filter-empty]');

        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                var target = chip.getAttribute('data-review-star') || 'all';
                var shown = 0;

                chips.forEach(function (c) {
                    var active = c === chip;
                    c.classList.toggle('is-active', active);
                    c.setAttribute('aria-selected', active ? 'true' : 'false');
                });

                items.forEach(function (item) {
                    var match = target === 'all' || item.getAttribute('data-review-item-star') === target;
                    item.classList.toggle('d-none', !match);
                    if (match) shown += 1;
                });

                if (emptyNotice) {
                    emptyNotice.classList.toggle('d-none', shown > 0);
                }
            });
        });
    })();
</script>
@endpush
