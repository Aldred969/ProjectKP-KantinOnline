@extends('layouts.app')

@section('title', 'Dashboard Penjual UMKM')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <span class="badge bg-success mb-1">Portal Penjual UMKM</span>
        <h1 class="h3 fw-bold mb-1">{{ $booth->name }}</h1>
        <p class="small text-muted-coop mb-0">
            Lokasi: {{ $booth->location ?: 'Area Koperasi UNSADA' }} •
            Status Warung:
            @if ($booth->is_open)
                <strong class="text-success">Sedang Buka</strong>
            @else
                <strong class="text-danger">Sedang Tutup</strong>
            @endif
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('penjual.offline-sales.index') }}" class="btn btn-coop-amber">
            + Catat Penjualan Offline
        </a>
        <a href="{{ route('penjual.booth.edit') }}" class="btn btn-outline-primary">
            Profil Warung
        </a>
        <a href="{{ route('penjual.account.edit') }}" class="btn btn-outline-secondary">
            Akun & Keamanan
        </a>
        <a href="{{ route('penjual.products.create') }}" class="btn btn-coop-primary">
            + Tambah Produk
        </a>
    </div>
</div>

<!-- Ringkasan Statistik Operasional Warung (Online & Offline Dipisah Jelas) -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Total Produk Milik Warung</div>
            <div class="h3 fw-bold mb-1">{{ $totalProducts }} Menu</div>
            <div class="small text-success fw-semibold">{{ $activeProducts }} menu aktif & tersedia</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Status Pesanan Online (Web)</div>
            <div class="h3 fw-bold text-warning-emphasis mb-1" data-live-stat="pesanan" data-live-suffix=" Baru">{{ $countPesananBaru }} Baru</div>
            <div class="small text-muted-coop">
                <span data-live-stat="diproses">{{ $countDiproses }}</span> diproses •
                <span data-live-stat="siap">{{ $countSiap }}</span> siap diambil
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Penjualan Online (Dari Web)</div>
            <div class="h4 fw-bold text-success mb-1">Rp {{ number_format($totalRevenueOnline, 0, ',', '.') }}</div>
            <div class="small text-muted-coop">Terpisah dari catatan manual offline</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Penjualan Offline (Input Manual)</div>
            <div class="h4 fw-bold text-primary-emphasis mb-1">Rp {{ number_format($totalRevenueOffline, 0, ',', '.') }}</div>
            <div class="small text-muted-coop">{{ $offlineSalesCount }} catatan • {{ $offlineSalesQty }} porsi terjual</div>
        </div>
    </div>
</div>

<!-- Panel Notifikasi Pesanan Masuk & Perubahan Status Penjual -->
@include('partials.order-notifications-panel', [
    'context' => \App\Models\OrderNotification::CONTEXT_PENJUAL,
    'notifications' => $notifications ?? collect(),
    'unreadNotificationsCount' => $unreadNotificationsCount ?? 0,
])

<!-- Bagian 1: Daftar 5 Pesanan Masuk Online Terbaru -->
<div class="card card-coop shadow-sm p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h2 class="h5 fw-bold mb-1">Pesanan Masuk Online Terbaru (Web)</h2>
            <p class="small text-muted-coop mb-0">
                Pesanan dari pembeli melalui website. Perbarui status secara berurutan: <strong>Pesanan -> Diproses -> Siap</strong>.
            </p>
        </div>
        <a href="{{ route('penjual.orders.index') }}" class="btn btn-sm btn-outline-primary">
            Lihat Semua Pesanan Online
        </a>
    </div>

    @if ($recentOrders->isEmpty())
        <div class="p-4 rounded bg-body-tertiary border text-center">
            <p class="mb-0 text-muted-coop">Belum ada pesanan online yang masuk ke warung Anda.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Nama Pembeli</th>
                        <th>Tanggal</th>
                        <th>Ringkasan Item</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentOrders as $order)
                        <tr>
                            <td class="fw-bold code-order">{{ $order->order_code }}</td>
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
                            <td class="text-end">
                                <a href="{{ route('penjual.orders.show', $order) }}" class="btn btn-sm btn-coop-primary">
                                    Detail & Ubah Status
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Bagian 2: Daftar 5 Catatan Penjualan Offline Terbaru (Terpisah dari Online) -->
<div class="card card-coop shadow-sm p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h2 class="h5 fw-bold mb-1">Catatan Penjualan Offline Terbaru (Manual)</h2>
            <p class="small text-muted-coop mb-0">
                Catatan transaksi pembelian langsung di warung yang Anda input secara manual (terpisah dari pesanan web).
            </p>
        </div>
        <a href="{{ route('penjual.offline-sales.index') }}" class="btn btn-sm btn-coop-amber">
            Kelola & Input Penjualan Offline
        </a>
    </div>

    @if ($recentOfflineSales->isEmpty())
        <div class="p-4 rounded bg-body-tertiary border text-center">
            <p class="small text-muted-coop mb-2">Belum ada catatan penjualan offline pada warung Anda.</p>
            <a href="{{ route('penjual.offline-sales.index') }}" class="btn btn-sm btn-outline-primary">
                Catat Penjualan Offline Pertama
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Catatan</th>
                        <th>Waktu Terjual</th>
                        <th>Produk Terjual</th>
                        <th class="text-center">Jumlah</th>
                        <th>Pembayaran</th>
                        <th class="text-end">Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentOfflineSales as $sale)
                        <tr>
                            <td class="fw-bold code-order small">{{ $sale->sale_code }}</td>
                            <td class="small">{{ $sale->sold_at?->format('d M Y, H:i') }}</td>
                            <td>
                                <div class="fw-semibold">{{ $sale->product_name }}</div>
                                @if ($sale->customer_name)
                                    <div class="small text-muted-coop">Pembeli: {{ $sale->customer_name }}</div>
                                @endif
                            </td>
                            <td class="text-center fw-bold">{{ $sale->quantity }} porsi</td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle">
                                    {{ $sale->paymentMethodLabel() }}
                                </span>
                            </td>
                            <td class="text-end fw-bold text-primary-emphasis">
                                Rp {{ number_format((float) $sale->total_price, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
