@extends('layouts.app')

@section('title', 'Dashboard Akun Pembeli')

@push('styles')
<style>
    .buyer-page-accent {
        width: 4px;
        height: 2.5rem;
        border-radius: 4px;
        background: linear-gradient(180deg, var(--coop-navy) 0%, #D97706 100%);
        flex-shrink: 0;
        margin-top: 0.15rem;
    }

    .buyer-eyebrow {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--coop-amber);
        margin-bottom: 0.15rem;
    }

    .buyer-stat-card {
        border-radius: 12px;
        border-top: 3px solid var(--coop-border);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .buyer-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--coop-shadow-md) !important;
    }

    .buyer-stat-card.stat-total {
        border-top-color: var(--coop-navy);
    }

    .buyer-stat-card.stat-pesanan {
        border-top-color: #D97706;
    }

    .buyer-stat-card.stat-diproses {
        border-top-color: #0284C7;
    }

    .buyer-stat-card.stat-siap {
        border-top-color: var(--coop-green);
    }

    .buyer-filter-pill {
        border: 1px solid var(--coop-border);
        background-color: var(--coop-card-bg);
        color: var(--coop-text-main);
        border-radius: 10px;
        font-size: 0.84rem;
        font-weight: 600;
        padding: 0.45rem 0.9rem;
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .buyer-filter-pill:hover {
        border-color: var(--coop-navy);
    }

    .buyer-filter-pill.is-active {
        background-color: var(--coop-navy);
        border-color: var(--coop-navy);
        color: #FFFFFF;
    }

    .buyer-filter-pill.is-active .buyer-pill-badge {
        background-color: var(--coop-amber-bright);
        color: #0F172A;
    }

    .buyer-pill-badge {
        background-color: var(--coop-amber-bg);
        color: var(--coop-amber);
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        padding: 0.1rem 0.45rem;
    }

    .buyer-order-card {
        border-radius: 14px;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .buyer-order-card:hover {
        transform: translateY(-4px);
        border-color: rgba(27, 54, 93, 0.42);
        box-shadow: var(--coop-shadow-md) !important;
    }

    [data-bs-theme="dark"] .buyer-order-card:hover {
        border-color: rgba(245, 158, 11, 0.45);
    }

    .buyer-order-media {
        position: relative;
        height: 175px;
        overflow: hidden;
        background-color: var(--coop-surface);
    }

    .buyer-order-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .buyer-order-card:hover .buyer-order-media img {
        transform: scale(1.05);
    }

    .buyer-media-fallback {
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 0.35rem;
        padding: 1rem;
        text-align: center;
        color: var(--coop-text-muted);
        background: linear-gradient(135deg, #F1F5F9 0%, #E2E8F0 100%);
    }

    [data-bs-theme="dark"] .buyer-media-fallback {
        background: linear-gradient(135deg, #1E293B 0%, #111827 100%);
    }

    .buyer-order-code-pill {
        position: absolute;
        top: 0.65rem;
        left: 0.65rem;
        background-color: rgba(15, 23, 42, 0.8);
        color: #FFFFFF;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.26rem 0.6rem;
        border-radius: 7px;
        backdrop-filter: blur(4px);
    }

    .buyer-order-status-pill {
        position: absolute;
        top: 0.65rem;
        right: 0.65rem;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.26rem 0.62rem;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.2);
    }

    .buyer-order-ribbon {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(180deg, rgba(15, 23, 42, 0) 0%, rgba(15, 23, 42, 0.86) 100%);
        color: #FFFFFF;
        font-size: 0.77rem;
        font-weight: 600;
        padding: 1.25rem 0.8rem 0.5rem;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 0.5rem;
    }

    .buyer-item-list {
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
    }

    .buyer-item-row {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.45rem;
        border-radius: 9px;
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
    }

    .buyer-item-thumb {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
        border: 1px solid var(--coop-border);
    }

    .buyer-item-thumb-fallback {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: var(--coop-card-bg);
        border: 1px solid var(--coop-border);
        color: var(--coop-text-muted);
    }

    .buyer-step-bar {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.35rem;
    }

    .buyer-step-seg {
        height: 5px;
        border-radius: 4px;
        background-color: var(--coop-border);
    }

    .buyer-step-seg.is-done-amber {
        background-color: #D97706;
    }

    .buyer-step-seg.is-done-info {
        background-color: #0284C7;
    }

    .buyer-step-seg.is-done-success {
        background-color: var(--coop-green);
    }

    .buyer-empty-box {
        padding: 3.25rem 1.5rem;
        border-radius: 14px;
        background-color: var(--coop-card-bg);
        border: 1px dashed var(--coop-border);
        text-align: center;
    }
</style>
@endpush

@section('content')
<!-- Header Dashboard Pembeli -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div class="d-flex align-items-start gap-3">
        <span class="buyer-page-accent" aria-hidden="true"></span>
        <div>
            <div class="buyer-eyebrow">Portal Akun Pembeli</div>
            <h1 class="h3 fw-bold mb-0">Halo, {{ $user->name }}</h1>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('pembeli.cart.index') }}" class="btn btn-coop-amber px-3">
            Keranjang Belanja
        </a>
        <a href="{{ route('home') }}" class="btn btn-coop-primary px-3">
            Jelajahi Produk & Pesan Menu
        </a>
        <a href="{{ route('pembeli.profile.edit') }}" class="btn btn-outline-primary px-3">
            Profil & Ubah Password
        </a>
        <a href="{{ route('booths.index') }}" class="btn btn-outline-secondary px-3">
            Lihat Daftar Warung
        </a>
    </div>
</div>

<!-- Ringkasan Status Pesanan Pembeli -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop buyer-stat-card stat-total shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Total Riwayat Pesanan</div>
            <div class="h3 fw-bold tabular-nums mb-1">{{ $totalOrders }}</div>
            <div class="small text-muted-coop">Seluruh transaksi yang pernah dibuat</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop buyer-stat-card stat-pesanan shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Status: Pesanan Baru</div>
            <div class="h3 fw-bold text-warning-emphasis tabular-nums mb-1" data-live-stat="pesanan">{{ $countPesanan }}</div>
            <div class="small text-muted-coop">Menunggu diproses penjual</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop buyer-stat-card stat-diproses shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Status: Sedang Diproses</div>
            <div class="h3 fw-bold text-info-emphasis tabular-nums mb-1" data-live-stat="diproses">{{ $countDiproses }}</div>
            <div class="small text-muted-coop">Sedang disiapkan oleh Warung</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop buyer-stat-card stat-siap shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Status: Siap Diambil/Diantarkan</div>
            <div class="h3 fw-bold text-success tabular-nums mb-1" data-live-stat="siap">{{ $countSiap }}</div>
            <div class="small text-success fw-semibold">Selesai & diberi rating</div>
        </div>
    </div>
</div>

<!-- Panel Notifikasi Pesanan Interaktif Pembeli -->
@include('partials.order-notifications-panel', [
    'context' => \App\Models\OrderNotification::CONTEXT_PEMBELI,
    'notifications' => $notifications ?? collect(),
    'unreadNotificationsCount' => $unreadNotificationsCount ?? 0,
])

<!-- Bagian Pesanan Saya dalam Bentuk Kartu per Pesanan -->
<section aria-labelledby="heading-recent-orders">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div>
            <h2 id="heading-recent-orders" class="h5 fw-bold mb-1">Pesanan Terbaru Saya</h2>
            <p class="small text-muted-coop mb-0">
                Pantau perkembangan pesanan Anda atau buka detail pesanan untuk memberikan rating pada pesanan berstatus <strong>Siap</strong>.
            </p>
        </div>

        <a href="{{ route('pembeli.orders.index') }}" class="btn btn-sm btn-outline-primary px-3">
            Lihat Semua Riwayat ({{ $totalOrders }})
        </a>
    </div>

    @if ($recentOrders->isEmpty())
        <div class="buyer-empty-box shadow-sm">
            <div class="text-muted-coop mb-3" aria-hidden="true">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
            </div>
            <h3 class="h5 fw-bold mb-1">Belum Ada Pesanan</h3>
            <p class="small text-muted-coop mb-4">
                Anda belum pernah melakukan pemesanan produk pada Kantin Online UMKM.
            </p>
            <a href="{{ route('home') }}" class="btn btn-coop-primary px-4">
                Mulai Pilih Produk Sekarang
            </a>
        </div>
    @else
        <!-- Filter Status Cepat pada Kartu Pesanan -->
        @php
            $recentCountPesanan = $recentOrders->where('status', 'pesanan')->count();
            $recentCountDiproses = $recentOrders->where('status', 'diproses')->count();
            $recentCountSiap = $recentOrders->where('status', 'siap')->count();
        @endphp
        <div class="d-flex flex-wrap gap-2 mb-4" role="tablist" aria-label="Saring kartu pesanan berdasarkan status">
            <button type="button" class="buyer-filter-pill is-active" data-order-status-filter="all" role="tab" aria-selected="true">
                Semua
                <span class="buyer-pill-badge">{{ $recentOrders->count() }}</span>
            </button>
            <button type="button" class="buyer-filter-pill" data-order-status-filter="pesanan" role="tab" aria-selected="false">
                Pesanan Baru
                <span class="buyer-pill-badge">{{ $recentCountPesanan }}</span>
            </button>
            <button type="button" class="buyer-filter-pill" data-order-status-filter="diproses" role="tab" aria-selected="false">
                Diproses
                <span class="buyer-pill-badge">{{ $recentCountDiproses }}</span>
            </button>
            <button type="button" class="buyer-filter-pill" data-order-status-filter="siap" role="tab" aria-selected="false">
                Siap
                <span class="buyer-pill-badge">{{ $recentCountSiap }}</span>
            </button>
        </div>

        <!-- Grid Kartu Pesanan dengan Gambar Produk yang Dipesan -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4" id="buyerOrderGrid">
            @foreach ($recentOrders as $order)
                @php
                    $leadDetail = $order->details->first(fn ($d) => $d->product && $d->product->photoUrl()) ?? $order->details->first();
                    $leadProduct = $leadDetail?->product;
                    $leadPhotoUrl = $leadProduct?->photoUrl();
                    $extraItemsCount = max(0, $order->details->count() - 1);
                    $isDelivery = (float) ($order->delivery_fee ?? 0) > 0;
                    $ratedProductIds = $order->ratings->pluck('product_id')->all();
                    $hasUnratedProduct = $order->status === 'siap'
                        && $order->details->contains(fn ($d) => ! in_array($d->product_id, $ratedProductIds, true));
                @endphp

                <div class="col" data-buyer-order-card="{{ $order->status }}">
                    <article class="card card-coop buyer-order-card h-100 overflow-hidden">
                        <!-- Area Foto Produk Utama yang Dipesan -->
                        <a href="{{ route('pembeli.orders.show', $order) }}" class="buyer-order-media d-block text-decoration-none">
                            @if ($leadPhotoUrl)
                                <img
                                    src="{{ $leadPhotoUrl }}"
                                    alt="Foto {{ $leadProduct->name ?? 'Produk Pesanan' }}"
                                >
                            @else
                                <div class="buyer-media-fallback">
                                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <polyline points="21 15 16 10 5 21"/>
                                    </svg>
                                    <span class="small fw-medium">Foto produk belum tersedia</span>
                                </div>
                            @endif

                            <span class="buyer-order-code-pill code-order">
                                {{ $order->order_code }}
                            </span>

                            @if ($order->status === 'pesanan')
                                <span class="buyer-order-status-pill bg-warning text-dark">
                                    Pesanan Baru
                                </span>
                            @elseif ($order->status === 'diproses')
                                <span class="buyer-order-status-pill bg-info text-dark">
                                    Diproses
                                </span>
                            @else
                                <span class="buyer-order-status-pill bg-success text-white">
                                    Siap
                                </span>
                            @endif

                            <div class="buyer-order-ribbon">
                                <div class="text-truncate">
                                    <div class="fw-bold text-truncate">{{ $order->booth->name ?? 'Warung UMKM' }}</div>
                                    <div style="font-size: 0.7rem; color: rgba(248, 250, 252, 0.85);">
                                        {{ $order->booth->location ?: 'Area Koperasi UNSADA' }}
                                    </div>
                                </div>
                                @if ($extraItemsCount > 0)
                                    <span class="badge bg-dark bg-opacity-75 border border-light border-opacity-25 flex-shrink-0">
                                        +{{ $extraItemsCount }} menu lain
                                    </span>
                                @endif
                            </div>
                        </a>

                        <!-- Isi Rincian Pesanan -->
                        <div class="card-body d-flex flex-column p-3">
                            <!-- Tanggal & Metode Pengambilan -->
                            <div class="d-flex justify-content-between align-items-center gap-2 small text-muted-coop mb-3">
                                <span class="tabular-nums">
                                    {{ $order->ordered_at?->format('d M Y, H:i') ?? '-' }}
                                </span>
                                @if ($isDelivery)
                                    <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle fw-semibold">
                                        Delivery
                                    </span>
                                @else
                                    <span class="badge bg-body-tertiary text-body border fw-semibold">
                                        Ambil di Warung
                                    </span>
                                @endif
                            </div>

                            <!-- Daftar Produk yang Dipesan beserta Thumbnail Gambar -->
                            <div class="buyer-item-list mb-3 flex-grow-1">
                                @foreach ($order->details->take(3) as $detail)
                                    @php
                                        $itemProduct = $detail->product;
                                        $itemPhoto = $itemProduct?->photoUrl();
                                    @endphp
                                    <div class="buyer-item-row">
                                        @if ($itemPhoto)
                                            <img
                                                src="{{ $itemPhoto }}"
                                                alt="Foto {{ $itemProduct->name ?? 'Produk' }}"
                                                class="buyer-item-thumb"
                                            >
                                        @else
                                            <div class="buyer-item-thumb-fallback" aria-hidden="true">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                                                    <circle cx="8.5" cy="8.5" r="1.5"/>
                                                    <polyline points="21 15 16 10 5 21"/>
                                                </svg>
                                            </div>
                                        @endif

                                        <div class="flex-grow-1 min-w-0">
                                            <div class="fw-semibold small text-truncate">
                                                {{ $itemProduct->name ?? 'Produk UMKM' }}
                                            </div>
                                            <div class="text-muted-coop tabular-nums" style="font-size: 0.74rem;">
                                                {{ $detail->quantity }} x Rp {{ number_format((float) $detail->unit_price, 0, ',', '.') }}
                                            </div>
                                        </div>

                                        <div class="fw-bold small tabular-nums text-nowrap">
                                            Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                                        </div>
                                    </div>
                                @endforeach

                                @if ($order->details->count() > 3)
                                    <div class="small text-muted-coop text-center pt-1">
                                        + {{ $order->details->count() - 3 }} produk lainnya pada pesanan ini
                                    </div>
                                @endif
                            </div>

                            <!-- Indikator Progres Alur Pesanan -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small mb-1" style="font-size: 0.72rem;">
                                    <span class="{{ $order->status === 'pesanan' ? 'fw-bold text-warning-emphasis' : 'text-muted-coop' }}">1. Pesanan</span>
                                    <span class="{{ $order->status === 'diproses' ? 'fw-bold text-info-emphasis' : 'text-muted-coop' }}">2. Diproses</span>
                                    <span class="{{ $order->status === 'siap' ? 'fw-bold text-success' : 'text-muted-coop' }}">3. Siap</span>
                                </div>
                                <div class="buyer-step-bar" aria-hidden="true">
                                    <div class="buyer-step-seg {{ $order->status === 'siap' ? 'is-done-success' : ($order->status === 'diproses' ? 'is-done-info' : 'is-done-amber') }}"></div>
                                    <div class="buyer-step-seg {{ $order->status === 'siap' ? 'is-done-success' : ($order->status === 'diproses' ? 'is-done-info' : '') }}"></div>
                                    <div class="buyer-step-seg {{ $order->status === 'siap' ? 'is-done-success' : '' }}"></div>
                                </div>
                            </div>

                            <!-- Ringkasan Total & Tombol Aksi -->
                            <div class="border-top pt-3 mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <div class="text-muted-coop" style="font-size: 0.72rem;">Total Pembayaran</div>
                                        <div class="h6 fw-bold text-success tabular-nums mb-0">
                                            Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}
                                        </div>
                                    </div>

                                    @if ($order->status === 'siap')
                                        @if ($hasUnratedProduct)
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                                Belum Diulas
                                            </span>
                                        @else
                                            <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">
                                                Sudah Diulas
                                            </span>
                                        @endif
                                    @endif
                                </div>

                                <a
                                    href="{{ route('pembeli.orders.show', $order) }}"
                                    class="btn btn-sm {{ $hasUnratedProduct ? 'btn-coop-amber' : 'btn-coop-primary' }} w-100 justify-content-center"
                                >
                                    {{ $hasUnratedProduct ? 'Lihat Detail & Beri Rating' : 'Lihat Detail Pesanan' }}
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <div id="buyerOrderFilterEmpty" class="buyer-empty-box shadow-sm d-none mt-2">
            <p class="small text-muted-coop mb-0">
                Tidak ada pesanan terbaru dengan status yang dipilih.
            </p>
        </div>
    @endif
</section>
@endsection

@push('scripts')
<script>
    (function () {
        var filterButtons = Array.prototype.slice.call(document.querySelectorAll('[data-order-status-filter]'));
        var orderCards = Array.prototype.slice.call(document.querySelectorAll('[data-buyer-order-card]'));
        var emptyBox = document.getElementById('buyerOrderFilterEmpty');

        filterButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var status = btn.getAttribute('data-order-status-filter') || 'all';
                var visibleCount = 0;

                filterButtons.forEach(function (item) {
                    var isActive = item === btn;
                    item.classList.toggle('is-active', isActive);
                    item.setAttribute('aria-selected', isActive ? 'true' : 'false');
                });

                orderCards.forEach(function (card) {
                    var cardStatus = card.getAttribute('data-buyer-order-card') || '';
                    var show = status === 'all' || cardStatus === status;
                    card.classList.toggle('d-none', !show);
                    if (show) {
                        visibleCount += 1;
                    }
                });

                if (emptyBox) {
                    emptyBox.classList.toggle('d-none', visibleCount > 0);
                }
            });
        });
    })();
</script>
@endpush
