@extends('layouts.app')

@section('title', 'Dashboard Kepala Koperasi UMKM')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <span class="badge bg-warning text-dark fw-semibold mb-1">Portal Kepala Koperasi UMKM (Admin)</span>
        <h1 class="h3 fw-bold mb-1">Monitoring Penjualan Outlet & Warung UMKM</h1>
        <p class="small text-muted-coop mb-0">
            Pantau rekapitulasi omzet penjualan, jumlah transaksi, status pesanan, dan penilaian produk dari seluruh outlet UMKM secara terpusat.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.reports.print', request()->query()) }}" target="_blank" class="btn btn-coop-amber">
            Cetak Rekapitulasi
        </a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary">
            Kelola User
        </a>
        <a href="{{ route('admin.profile.edit') }}" class="btn btn-outline-secondary">
            Profil Admin
        </a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-coop-primary">
            + Buat Akun User
        </a>
    </div>
</div>

<!-- Panel Filter Rekapitulasi & Cetak Laporan Penjualan -->
<div class="card card-coop shadow-sm p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="h6 fw-bold mb-0">Filter Rekapitulasi Penjualan Tiap Warung</h2>
            <p class="small text-muted-coop mb-0">
                Saring laporan penjualan berdasarkan warung, rentang tanggal, status pesanan, atau jenis transaksi (Online/Offline), lalu cetak laporan sesuai filter.
            </p>
        </div>
        <a href="{{ route('admin.reports.print', request()->query()) }}" target="_blank" class="btn btn-sm btn-coop-amber px-3">
            Cetak Hasil Filter (PDF / Print)
        </a>
    </div>

    <form action="{{ route('admin.dashboard') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label for="filter_booth_id" class="form-label small fw-semibold mb-1">Pilih Warung</label>
            <select id="filter_booth_id" name="booth_id" class="form-select form-select-sm">
                <option value="0">Semua Warung ({{ $allBooths->count() }})</option>
                @foreach ($allBooths as $b)
                    <option value="{{ $b->id }}" {{ (int) $selectedBoothId === (int) $b->id ? 'selected' : '' }}>
                        {{ $b->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label for="filter_start_date" class="form-label small fw-semibold mb-1">Dari Tanggal</label>
            <input
                type="date"
                id="filter_start_date"
                name="start_date"
                value="{{ $startDate }}"
                class="form-control form-control-sm"
            >
        </div>

        <div class="col-6 col-md-2">
            <label for="filter_end_date" class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
            <input
                type="date"
                id="filter_end_date"
                name="end_date"
                value="{{ $endDate }}"
                class="form-control form-control-sm"
            >
        </div>

        <div class="col-6 col-md-2">
            <label for="filter_sales_type" class="form-label small fw-semibold mb-1">Jenis Penjualan</label>
            <select id="filter_sales_type" name="sales_type" class="form-select form-select-sm">
                <option value="all" {{ $salesType === 'all' ? 'selected' : '' }}>Online & Offline</option>
                <option value="online" {{ $salesType === 'online' ? 'selected' : '' }}>Online (Web)</option>
                <option value="offline" {{ $salesType === 'offline' ? 'selected' : '' }}>Offline (Manual)</option>
            </select>
        </div>

        <div class="col-6 col-md-1">
            <label for="filter_status" class="form-label small fw-semibold mb-1">Status</label>
            <select id="filter_status" name="status" class="form-select form-select-sm">
                <option value="">Semua</option>
                <option value="pesanan" {{ $statusFilter === 'pesanan' ? 'selected' : '' }}>Pesanan</option>
                <option value="diproses" {{ $statusFilter === 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="siap" {{ $statusFilter === 'siap' ? 'selected' : '' }}>Siap</option>
            </select>
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-coop-primary flex-grow-1 justify-content-center">
                Filter
            </button>
            @if ($selectedBoothId > 0 || $startDate !== '' || $endDate !== '' || $statusFilter !== '' || $salesType !== 'all')
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Kartu Ringkasan Eksekutif Koperasi -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Total Outlet / Warung UMKM</div>
            <div class="h3 fw-bold mb-1">{{ $totalBooths }} Outlet</div>
            <div class="small text-success fw-semibold">{{ $openBooths }} outlet buka • {{ $totalProducts }} total produk</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Total Transaksi Seluruh Warung</div>
            <div class="h3 fw-bold mb-1">{{ $totalOrders }} Pesanan</div>
            <div class="small text-muted-coop">
                {{ $countPesanan }} Pesanan • {{ $countDiproses }} Diproses • {{ $countSiap }} Siap
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Penjualan Online (Dari Web)</div>
            <div class="h4 fw-bold text-success mb-1">Rp {{ number_format($totalOmzetAll, 0, ',', '.') }}</div>
            <div class="small text-muted-coop">Selesai (Siap): Rp {{ number_format($totalOmzetCompleted, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Penjualan Offline (Manual Warung)</div>
            <div class="h4 fw-bold text-primary-emphasis mb-1">Rp {{ number_format($totalOfflineOmzet, 0, ',', '.') }}</div>
            <div class="small text-muted-coop">{{ $totalOfflineCount }} catatan penjualan langsung</div>
        </div>
    </div>
</div>

<!-- Tabel Rekapitulasi Penjualan Tiap Outlet / Warung -->
<div class="card card-coop shadow-sm p-4 mb-4">
    <div class="mb-3">
        <h2 class="h5 fw-bold mb-1">Rekapitulasi Penjualan per Outlet / Warung UMKM</h2>
        <p class="small text-muted-coop mb-0">
            Perbandingan kinerja transaksi, status pesanan, rata-rata rating pembeli, dan total penjualan masing-masing warung.
        </p>
    </div>

    @if ($boothsReport->isEmpty())
        <div class="p-4 rounded bg-body-tertiary border text-center">
            <p class="mb-0 text-muted-coop">Belum ada outlet/warung yang terdaftar di dalam sistem.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Warung & Lokasi</th>
                        <th>Penjual UMKM</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Menu</th>
                        <th class="text-center">Rincian Pesanan Online (Baru / Proses / Siap)</th>
                        <th>Rating Outlet</th>
                        <th class="text-end">Penjualan Online</th>
                        <th class="text-end">Penjualan Offline</th>
                        <th class="text-end">Total Gabungan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($boothsReport as $booth)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $booth->name }}</div>
                                <div class="small text-muted-coop">{{ $booth->location ?: 'Area Koperasi' }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $booth->user->name ?? '-' }}</div>
                                <div class="small text-muted-coop">{{ $booth->phone ?: ($booth->user->phone ?? '-') }}</div>
                            </td>
                            <td class="text-center">
                                @if ($booth->is_open)
                                    <span class="badge bg-success">Buka</span>
                                @else
                                    <span class="badge bg-secondary">Tutup</span>
                                @endif
                            </td>
                            <td class="text-center fw-semibold">{{ $booth->products_count }}</td>
                            <td class="text-center small">
                                <span class="badge bg-warning text-dark">{{ $booth->pesanan_orders_count }} Baru</span>
                                <span class="badge bg-info text-dark">{{ $booth->diproses_orders_count }} Proses</span>
                                <span class="badge bg-success">{{ $booth->siap_orders_count }} Siap</span>
                            </td>
                            <td class="small">
                                @if ($booth->avg_rating !== null && $booth->rating_count > 0)
                                    <span class="fw-bold text-warning-emphasis">
                                        ★ {{ number_format($booth->avg_rating, 2, ',', '.') }}
                                    </span>
                                    <span class="text-muted-coop">({{ $booth->rating_count }} ulasan)</span>
                                @else
                                    <span class="text-muted-coop fst-italic">Belum ada ulasan</span>
                                @endif
                            </td>
                            <td class="text-end tabular-nums">
                                <div class="fw-bold text-success">
                                    Rp {{ number_format((float) $booth->filtered_online_sum, 0, ',', '.') }}
                                </div>
                                <div class="small text-muted-coop">
                                    Selesai: Rp {{ number_format((float) ($booth->completed_sales_sum ?? 0), 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="text-end tabular-nums">
                                <div class="fw-bold text-primary-emphasis">
                                    Rp {{ number_format((float) $booth->filtered_offline_sum, 0, ',', '.') }}
                                </div>
                                <div class="small text-muted-coop">
                                    {{ $salesType === 'online' ? 0 : $booth->offline_sales_count }} catatan manual
                                </div>
                            </td>
                            <td class="text-end tabular-nums">
                                <div class="fw-bold">
                                    Rp {{ number_format((float) $booth->combined_sales_sum, 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.booths.print', array_merge(['booth' => $booth], array_filter(['start_date' => $startDate, 'end_date' => $endDate, 'status' => $statusFilter, 'sales_type' => $salesType !== 'all' ? $salesType : null]))) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak Laporan Warung">
                                        Cetak
                                    </a>
                                    <a href="{{ route('admin.booths.edit', $booth) }}" class="btn btn-sm btn-outline-primary">
                                        Edit Warung
                                    </a>
                                    <a href="{{ route('admin.booths.show', $booth) }}" class="btn btn-sm btn-coop-primary">
                                        Rincian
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

<!-- Daftar Seluruh Transaksi Pesanan Lintas Booth -->
<div class="card card-coop shadow-sm p-4">
    <div class="row g-3 align-items-end justify-content-between mb-3">
        <div class="col-lg-5">
            <h2 class="h5 fw-bold mb-1">Daftar Transaksi Pesanan Seluruh Outlet</h2>
            <p class="small text-muted-coop mb-0">
                Saring transaksi berdasarkan outlet warung atau status pengerjaan pesanan.
            </p>
        </div>

        <div class="col-lg-7">
            <form action="{{ route('admin.dashboard') }}" method="GET" class="row g-2 justify-content-lg-end">
                @if ($startDate !== '')
                    <input type="hidden" name="start_date" value="{{ $startDate }}">
                @endif
                @if ($endDate !== '')
                    <input type="hidden" name="end_date" value="{{ $endDate }}">
                @endif
                @if ($salesType !== 'all')
                    <input type="hidden" name="sales_type" value="{{ $salesType }}">
                @endif
                <div class="col-sm-5">
                    <label for="booth_id" class="visually-hidden">Pilih Outlet Warung</label>
                    <select id="booth_id" name="booth_id" class="form-select form-select-sm">
                        <option value="0">Semua Outlet Warung</option>
                        @foreach ($allBooths as $b)
                            <option value="{{ $b->id }}" {{ $selectedBoothId === $b->id ? 'selected' : '' }}>
                                {{ $b->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-4">
                    <label for="status" class="visually-hidden">Pilih Status Pesanan</label>
                    <select id="status" name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="pesanan" {{ $statusFilter === 'pesanan' ? 'selected' : '' }}>Pesanan</option>
                        <option value="diproses" {{ $statusFilter === 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="siap" {{ $statusFilter === 'siap' ? 'selected' : '' }}>Siap</option>
                    </select>
                </div>
                <div class="col-sm-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-coop-primary flex-grow-1 justify-content-center">
                        Filter
                    </button>
                    @if ($selectedBoothId > 0 || $statusFilter !== '')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if ($orders->isEmpty())
        <div class="p-4 rounded bg-body-tertiary border text-center">
            <p class="mb-0 text-muted-coop">Tidak ada transaksi pesanan yang sesuai dengan kriteria filter.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Outlet / Warung</th>
                        <th>Pembeli</th>
                        <th>Waktu</th>
                        <th>Rincian Item</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td class="fw-bold code-order">{{ $order->order_code }}</td>
                            <td>
                                <a href="{{ route('admin.booths.show', $order->booth) }}" class="fw-semibold text-decoration-none">
                                    {{ $order->booth->name ?? '-' }}
                                </a>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $order->user->name ?? '-' }}</div>
                                <div class="small text-muted-coop">{{ $order->user->phone ?? '-' }}</div>
                            </td>
                            <td class="small">{{ $order->ordered_at?->format('d M Y, H:i') }}</td>
                            <td class="small">
                                @foreach ($order->details as $detail)
                                    <div>{{ $detail->product->name ?? 'Produk' }} (x{{ $detail->quantity }})</div>
                                @endforeach
                            </td>
                            <td class="fw-bold text-success">
                                Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}
                            </td>
                            <td>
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

        <div class="mt-4">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
