@extends('layouts.app')

@section('title', 'Monitoring Koperasi UMKM')

@push('styles')
<style>
    .admin-kpi-card {
        background-color: var(--coop-card-bg);
        border: 1px solid var(--coop-border);
        border-radius: 14px;
        padding: 1.05rem 1.15rem;
        height: 100%;
        box-shadow: var(--coop-shadow-sm);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .admin-kpi-card::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
    }

    .admin-kpi-card.accent-navy::before { background-color: var(--coop-navy); }
    .admin-kpi-card.accent-amber::before { background-color: #D97706; }
    .admin-kpi-card.accent-green::before { background-color: #157347; }
    .admin-kpi-card.accent-slate::before { background-color: #0284C7; }

    .admin-kpi-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.55rem;
    }

    .admin-kpi-label {
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--coop-text-muted);
    }

    .admin-kpi-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .admin-kpi-icon.is-navy {
        background-color: rgba(27, 54, 93, 0.1);
        color: var(--coop-navy);
    }

    [data-bs-theme="dark"] .admin-kpi-icon.is-navy {
        background-color: rgba(147, 197, 253, 0.14);
        color: #93C5FD;
    }

    .admin-kpi-icon.is-amber {
        background-color: rgba(217, 119, 6, 0.14);
        color: #B45309;
    }

    [data-bs-theme="dark"] .admin-kpi-icon.is-amber {
        color: #FBBF24;
    }

    .admin-kpi-icon.is-green {
        background-color: rgba(21, 115, 71, 0.13);
        color: #157347;
    }

    [data-bs-theme="dark"] .admin-kpi-icon.is-green {
        color: #4ADE80;
    }

    .admin-kpi-icon.is-sky {
        background-color: rgba(2, 132, 199, 0.13);
        color: #0369A1;
    }

    [data-bs-theme="dark"] .admin-kpi-icon.is-sky {
        color: #38BDF8;
    }

    .admin-kpi-value {
        font-size: 1.35rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 0.35rem;
        color: var(--coop-text-main);
    }

    .admin-kpi-meta {
        font-size: 0.76rem;
        color: var(--coop-text-muted);
    }

    .admin-filter-bar {
        background-color: var(--coop-card-bg);
        border: 1px solid var(--coop-border);
        border-radius: 14px;
        padding: 0.9rem 1.1rem;
        box-shadow: var(--coop-shadow-sm);
    }

    .admin-filter-bar .form-label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--coop-text-muted);
        margin-bottom: 0.3rem;
    }

    .admin-filter-bar .form-select,
    .admin-filter-bar .form-control {
        min-height: 38px;
        font-size: 0.84rem;
        border-radius: 8px;
    }

    .admin-data-card {
        background-color: var(--coop-card-bg);
        border: 1px solid var(--coop-border);
        border-radius: 14px;
        box-shadow: var(--coop-shadow-sm);
        overflow: hidden;
    }

    .admin-tabs-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.75rem 1.15rem;
        border-bottom: 1px solid var(--coop-border);
        background-color: var(--coop-surface);
    }

    .admin-nav-pills {
        display: inline-flex;
        gap: 0.35rem;
        background-color: var(--coop-card-bg);
        border: 1px solid var(--coop-border);
        border-radius: 10px;
        padding: 0.25rem;
    }

    .admin-nav-pills .nav-link {
        border: 0;
        border-radius: 7px;
        padding: 0.45rem 0.9rem;
        font-size: 0.84rem;
        font-weight: 600;
        color: var(--coop-text-muted);
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .admin-nav-pills .nav-link:hover {
        color: var(--coop-text-main);
    }

    .admin-nav-pills .nav-link.active {
        background-color: var(--coop-navy);
        color: #FFFFFF;
    }

    .admin-tab-count {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.1rem 0.45rem;
        border-radius: 999px;
        background-color: rgba(148, 163, 184, 0.2);
    }

    .admin-nav-pills .nav-link.active .admin-tab-count {
        background-color: rgba(255, 255, 255, 0.22);
        color: #FFFFFF;
    }

    .admin-table {
        margin-bottom: 0;
    }

    .admin-table thead th {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--coop-text-muted);
        background-color: var(--coop-surface);
        border-bottom: 1px solid var(--coop-border);
        padding: 0.75rem 0.9rem;
        white-space: nowrap;
    }

    .admin-table tbody td {
        padding: 0.85rem 0.9rem;
        border-color: var(--coop-border);
        vertical-align: middle;
    }

    .admin-status-dot {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.12rem 0.45rem;
        border-radius: 999px;
    }

    .admin-status-dot.is-open {
        background-color: rgba(21, 115, 71, 0.14);
        color: #157347;
    }

    [data-bs-theme="dark"] .admin-status-dot.is-open {
        color: #4ADE80;
    }

    .admin-status-dot.is-closed {
        background-color: rgba(100, 116, 139, 0.16);
        color: var(--coop-text-muted);
    }

    .admin-order-pills {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 0.25rem;
        justify-content: center;
    }

    .admin-mini-pill {
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.15rem 0.45rem;
        border-radius: 6px;
        white-space: nowrap;
    }

    .admin-active-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
        background-color: var(--coop-amber-bg);
        color: var(--coop-text-main);
        border: 1px solid rgba(180, 83, 9, 0.25);
    }

    .admin-action-btn {
        min-height: 32px;
        padding: 0.25rem 0.6rem;
        font-size: 0.76rem;
        font-weight: 600;
        border-radius: 7px;
    }
</style>
@endpush

@section('content')
@php
    $hasActiveFilter = $selectedBoothId > 0 || $startDate !== '' || $endDate !== '' || $statusFilter !== '' || $salesType !== 'all';
    $activeTab = request()->filled('page') ? 'transactions' : 'booths';
    $printQuery = request()->query();
@endphp

<!-- Header Ringkas Monitoring Koperasi -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Monitoring Koperasi</h1>
        <div class="d-flex flex-wrap align-items-center gap-2 small text-muted-coop">
            <span>Total Gabungan: <strong class="text-body tabular-nums">Rp {{ number_format($totalCombinedOmzet, 0, ',', '.') }}</strong></span>
            @if ($hasActiveFilter)
                <span class="admin-active-chip">
                    Filter aktif
                    @if ($selectedBooth)
                        &middot; {{ $selectedBooth->name }}
                    @endif
                    @if ($startDate !== '' || $endDate !== '')
                        &middot; {{ $startDate ?: '...' }} s.d. {{ $endDate ?: '...' }}
                    @endif
                    @if ($salesType !== 'all')
                        &middot; {{ ucfirst($salesType) }}
                    @endif
                    @if ($statusFilter !== '')
                        &middot; {{ ucfirst($statusFilter) }}
                    @endif
                </span>
            @endif
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.reports.print', $printQuery) }}" target="_blank" class="btn btn-coop-amber">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="6 9 6 2 18 2 18 9"/>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                <rect x="6" y="14" width="12" height="8"/>
            </svg>
            <span>Cetak Laporan</span>
        </a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-coop-primary">
            + Tambah User
        </a>
    </div>
</div>

<!-- 4 Kartu KPI Ringkas -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="admin-kpi-card accent-navy">
            <div class="admin-kpi-top">
                <span class="admin-kpi-label">Warung UMKM</span>
                <span class="admin-kpi-icon is-navy" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                </span>
            </div>
            <div class="admin-kpi-value tabular-nums">{{ $totalBooths }} Warung</div>
            <div class="admin-kpi-meta">
                <span class="text-success fw-semibold">{{ $openBooths }} buka</span> &middot; {{ $totalProducts }} menu
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="admin-kpi-card accent-amber">
            <div class="admin-kpi-top">
                <span class="admin-kpi-label">Pesanan Online</span>
                <span class="admin-kpi-icon is-amber" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                </span>
            </div>
            <div class="admin-kpi-value tabular-nums">{{ $totalOrders }} Pesanan</div>
            <div class="admin-kpi-meta tabular-nums">
                {{ $countPesanan }} Baru &middot; {{ $countDiproses }} Proses &middot; {{ $countSiap }} Siap
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="admin-kpi-card accent-green">
            <div class="admin-kpi-top">
                <span class="admin-kpi-label">Omzet Online</span>
                <span class="admin-kpi-icon is-green" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23"/>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                </span>
            </div>
            <div class="admin-kpi-value text-success tabular-nums">Rp {{ number_format($totalOmzetAll, 0, ',', '.') }}</div>
            <div class="admin-kpi-meta tabular-nums">
                Siap: Rp {{ number_format($totalOmzetCompleted, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="admin-kpi-card accent-slate">
            <div class="admin-kpi-top">
                <span class="admin-kpi-label">Omzet Offline</span>
                <span class="admin-kpi-icon is-sky" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="6" width="20" height="12" rx="2"/>
                        <circle cx="12" cy="12" r="2.5"/>
                    </svg>
                </span>
            </div>
            <div class="admin-kpi-value text-primary-emphasis tabular-nums">Rp {{ number_format($totalOfflineOmzet, 0, ',', '.') }}</div>
            <div class="admin-kpi-meta tabular-nums">
                {{ $totalOfflineCount }} catatan manual
            </div>
        </div>
    </div>
</div>

<!-- Bar Filter Terpadu (Satu Filter untuk Rekap Warung, Transaksi & Cetak) -->
<div class="admin-filter-bar mb-4">
    <form action="{{ route('admin.dashboard') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label for="filter_booth_id" class="form-label">Warung</label>
            <select id="filter_booth_id" name="booth_id" class="form-select">
                <option value="0">Semua Warung ({{ $allBooths->count() }})</option>
                @foreach ($allBooths as $b)
                    <option value="{{ $b->id }}" {{ (int) $selectedBoothId === (int) $b->id ? 'selected' : '' }}>
                        {{ $b->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label for="filter_start_date" class="form-label">Dari Tanggal</label>
            <input
                type="date"
                id="filter_start_date"
                name="start_date"
                value="{{ $startDate }}"
                class="form-control"
            >
        </div>

        <div class="col-6 col-md-2">
            <label for="filter_end_date" class="form-label">Sampai Tanggal</label>
            <input
                type="date"
                id="filter_end_date"
                name="end_date"
                value="{{ $endDate }}"
                class="form-control"
            >
        </div>

        <div class="col-6 col-md-2">
            <label for="filter_sales_type" class="form-label">Jenis</label>
            <select id="filter_sales_type" name="sales_type" class="form-select">
                <option value="all" {{ $salesType === 'all' ? 'selected' : '' }}>Online & Offline</option>
                <option value="online" {{ $salesType === 'online' ? 'selected' : '' }}>Online</option>
                <option value="offline" {{ $salesType === 'offline' ? 'selected' : '' }}>Offline</option>
            </select>
        </div>

        <div class="col-6 col-md-1">
            <label for="filter_status" class="form-label">Status</label>
            <select id="filter_status" name="status" class="form-select">
                <option value="">Semua</option>
                <option value="pesanan" {{ $statusFilter === 'pesanan' ? 'selected' : '' }}>Pesanan</option>
                <option value="diproses" {{ $statusFilter === 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="siap" {{ $statusFilter === 'siap' ? 'selected' : '' }}>Siap</option>
            </select>
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-coop-primary flex-grow-1 justify-content-center" style="min-height: 38px; padding: 0.35rem 0.75rem; font-size: 0.84rem;">
                Terapkan
            </button>
            @if ($hasActiveFilter)
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary justify-content-center" style="min-height: 38px; padding: 0.35rem 0.65rem; font-size: 0.84rem;">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Panel Data Terstruktur dengan Tab (Rekap per Warung & Riwayat Transaksi) -->
<div class="admin-data-card">
    <div class="admin-tabs-header">
        <ul class="nav admin-nav-pills" id="adminMonitoringTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link {{ $activeTab === 'booths' ? 'active' : '' }}"
                    id="tab-booths-btn"
                    data-bs-toggle="tab"
                    data-bs-target="#tab-booths-pane"
                    type="button"
                    role="tab"
                    aria-controls="tab-booths-pane"
                    aria-selected="{{ $activeTab === 'booths' ? 'true' : 'false' }}"
                >
                    <span>Rekap per Warung</span>
                    <span class="admin-tab-count tabular-nums">{{ $boothsReport->count() }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link {{ $activeTab === 'transactions' ? 'active' : '' }}"
                    id="tab-transactions-btn"
                    data-bs-toggle="tab"
                    data-bs-target="#tab-transactions-pane"
                    type="button"
                    role="tab"
                    aria-controls="tab-transactions-pane"
                    aria-selected="{{ $activeTab === 'transactions' ? 'true' : 'false' }}"
                >
                    <span>Riwayat Transaksi</span>
                    <span class="admin-tab-count tabular-nums">{{ $orders->total() }}</span>
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content" id="adminMonitoringTabContent">
        <!-- Tab 1: Rekapitulasi per Warung -->
        <div
            class="tab-pane fade {{ $activeTab === 'booths' ? 'show active' : '' }}"
            id="tab-booths-pane"
            role="tabpanel"
            aria-labelledby="tab-booths-btn"
            tabindex="0"
        >
            @if ($boothsReport->isEmpty())
                <div class="p-5 text-center text-muted-coop">
                    Belum ada warung yang sesuai dengan filter.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table admin-table">
                        <thead>
                            <tr>
                                <th>Warung</th>
                                <th>Penjual</th>
                                <th class="text-center">Pesanan</th>
                                <th>Rating</th>
                                <th class="text-end">Online</th>
                                <th class="text-end">Offline</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($boothsReport as $booth)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <a href="{{ route('admin.booths.show', $booth) }}" class="fw-bold text-decoration-none text-body">
                                                {{ $booth->name }}
                                            </a>
                                            <span class="admin-status-dot {{ $booth->is_open ? 'is-open' : 'is-closed' }}">
                                                {{ $booth->is_open ? 'Buka' : 'Tutup' }}
                                            </span>
                                        </div>
                                        <div class="small text-muted-coop mt-1">
                                            {{ $booth->location ?: 'Area Koperasi' }} &middot; {{ $booth->products_count }} menu
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold small">{{ $booth->user->name ?? '-' }}</div>
                                        <div class="small text-muted-coop">{{ $booth->phone ?: ($booth->user->phone ?? '-') }}</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="admin-order-pills tabular-nums">
                                            <span class="admin-mini-pill bg-warning-subtle text-warning-emphasis" title="Pesanan Baru">{{ $booth->pesanan_orders_count }} Baru</span>
                                            <span class="admin-mini-pill bg-info-subtle text-info-emphasis" title="Sedang Diproses">{{ $booth->diproses_orders_count }} Proses</span>
                                            <span class="admin-mini-pill bg-success-subtle text-success-emphasis" title="Siap Diambil">{{ $booth->siap_orders_count }} Siap</span>
                                        </div>
                                    </td>
                                    <td class="small text-nowrap">
                                        @if ($booth->avg_rating !== null && $booth->rating_count > 0)
                                            <span class="fw-bold text-warning-emphasis tabular-nums">&#9733; {{ number_format($booth->avg_rating, 1, ',', '.') }}</span>
                                            <span class="text-muted-coop">({{ $booth->rating_count }})</span>
                                        @else
                                            <span class="text-muted-coop">-</span>
                                        @endif
                                    </td>
                                    <td class="text-end tabular-nums text-nowrap">
                                        <div class="fw-bold text-success">
                                            Rp {{ number_format((float) $booth->filtered_online_sum, 0, ',', '.') }}
                                        </div>
                                        <div class="small text-muted-coop">
                                            Siap: Rp {{ number_format((float) ($booth->completed_sales_sum ?? 0), 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td class="text-end tabular-nums text-nowrap">
                                        <div class="fw-bold text-primary-emphasis">
                                            Rp {{ number_format((float) $booth->filtered_offline_sum, 0, ',', '.') }}
                                        </div>
                                        <div class="small text-muted-coop">
                                            {{ $salesType === 'online' ? 0 : $booth->offline_sales_count }} manual
                                        </div>
                                    </td>
                                    <td class="text-end tabular-nums text-nowrap">
                                        <div class="fw-bold">
                                            Rp {{ number_format((float) $booth->combined_sales_sum, 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.booths.show', $booth) }}" class="btn btn-coop-primary admin-action-btn">
                                                Rincian
                                            </a>
                                            <a href="{{ route('admin.booths.edit', $booth) }}" class="btn btn-outline-primary admin-action-btn">
                                                Edit
                                            </a>
                                            <a
                                                href="{{ route('admin.booths.print', array_merge(['booth' => $booth], array_filter(['start_date' => $startDate, 'end_date' => $endDate, 'status' => $statusFilter, 'sales_type' => $salesType !== 'all' ? $salesType : null]))) }}"
                                                target="_blank"
                                                class="btn btn-outline-secondary admin-action-btn"
                                                title="Cetak Laporan {{ $booth->name }}"
                                            >
                                                Cetak
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Tab 2: Riwayat Transaksi Pesanan Online -->
        <div
            class="tab-pane fade {{ $activeTab === 'transactions' ? 'show active' : '' }}"
            id="tab-transactions-pane"
            role="tabpanel"
            aria-labelledby="tab-transactions-btn"
            tabindex="0"
        >
            @if ($orders->isEmpty())
                <div class="p-5 text-center text-muted-coop">
                    Tidak ada transaksi pesanan yang sesuai dengan filter.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table admin-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Warung</th>
                                <th>Pembeli</th>
                                <th>Waktu</th>
                                <th>Menu</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td class="fw-bold code-order text-nowrap">{{ $order->order_code }}</td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('admin.booths.show', $order->booth) }}" class="fw-semibold text-decoration-none">
                                            {{ $order->booth->name ?? '-' }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold small">{{ $order->user->name ?? '-' }}</div>
                                        <div class="small text-muted-coop">{{ $order->user->phone ?? '-' }}</div>
                                    </td>
                                    <td class="small text-muted-coop text-nowrap tabular-nums">
                                        {{ $order->ordered_at?->format('d M Y, H:i') }}
                                    </td>
                                    <td class="small">
                                        @foreach ($order->details as $detail)
                                            <div>{{ $detail->product->name ?? 'Produk' }} <span class="text-muted-coop">(x{{ $detail->quantity }})</span></div>
                                        @endforeach
                                    </td>
                                    <td class="text-end fw-bold text-success text-nowrap tabular-nums">
                                        Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        @if ($order->status === 'pesanan')
                                            <span class="badge bg-warning text-dark">Pesanan</span>
                                        @elseif ($order->status === 'diproses')
                                            <span class="badge bg-info text-dark">Diproses</span>
                                        @else
                                            <span class="badge bg-success">Siap</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($orders->hasPages())
                    <div class="p-3 border-top">
                        {{ $orders->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
