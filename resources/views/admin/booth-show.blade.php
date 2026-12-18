@extends('layouts.app')

@section('title', 'Laporan Outlet ' . $booth->name)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <span class="badge bg-warning text-dark fw-semibold mb-1">Detail Monitoring Outlet UMKM</span>
        <h1 class="h3 fw-bold mb-1">{{ $booth->name }}</h1>
        <p class="small text-muted-coop mb-0">
            Pemilik UMKM: <strong>{{ $booth->user->name ?? '-' }}</strong> ({{ $booth->user->email ?? '-' }}) •
            Lokasi: <strong>{{ $booth->location ?: 'Area Koperasi UNSADA' }}</strong> •
            Kontak: <strong>{{ $booth->phone ?: ($booth->user->phone ?? '-') }}</strong>
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.booths.print', $booth) }}" target="_blank" class="btn btn-coop-amber">
            Cetak Rekapitulasi Warung
        </a>
        <a href="{{ route('admin.booths.edit', $booth) }}" class="btn btn-coop-primary">
            Edit Profil Warung
        </a>
        <a href="{{ route('booths.show', $booth->slug) }}" class="btn btn-outline-primary">
            Lihat Halaman Publik Warung
        </a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            Kembali ke Monitoring Koperasi
        </a>
    </div>
</div>

<!-- Statistik Khusus Outlet Ini -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Total Pesanan Outlet</div>
            <div class="h3 fw-bold mb-1">{{ $totalOrders }} Transaksi</div>
            <div class="small text-muted-coop">
                {{ $countPesanan }} Baru • {{ $countDiproses }} Diproses • {{ $countSiap }} Siap
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Penjualan Online (Dari Web)</div>
            <div class="h4 fw-bold text-success mb-1">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
            <div class="small text-muted-coop">Selesai (Siap): Rp {{ number_format($completedSales, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Penjualan Offline (Manual)</div>
            <div class="h4 fw-bold text-primary-emphasis mb-1">Rp {{ number_format($offlineTotalSales, 0, ',', '.') }}</div>
            <div class="small text-muted-coop">{{ $offlineSalesCount }} catatan • {{ $offlineSalesQty }} porsi terjual</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Status & Info Pembayaran</div>
            <div class="mb-1">
                @if ($booth->is_open)
                    <span class="badge bg-success">Warung Sedang Buka</span>
                @else
                    <span class="badge bg-secondary">Warung Sedang Tutup</span>
                @endif
            </div>
            <div class="small text-muted-coop">{{ $booth->payment_info ?: 'Tunai di Warung' }}</div>
        </div>
    </div>
</div>

<!-- Tabel Performa Penjualan per Produk pada Booth Ini -->
<div class="card card-coop shadow-sm p-4 mb-4">
    <h2 class="h5 fw-bold mb-1">Kinerja Penjualan & Rating Produk di {{ $booth->name }}</h2>
    <p class="small text-muted-coop mb-3">
        Daftar produk yang dijual pada outlet ini beserta jumlah porsi terjual, akumulasi pendapatan produk, dan rata-rata penilaian pembeli.
    </p>

    @if ($productsReport->isEmpty())
        <div class="p-4 rounded bg-body-tertiary border text-center">
            <p class="mb-0 text-muted-coop">Outlet ini belum memiliki data produk.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-center">Sisa Stok</th>
                        <th class="text-center">Terjual Online</th>
                        <th class="text-center">Terjual Offline</th>
                        <th>Rating Pembeli</th>
                        <th class="text-end">Omzet Online / Offline</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($productsReport as $prod)
                        <tr>
                            <td class="fw-semibold">
                                @if (! $prod->trashed())
                                    <a href="{{ route('products.show', $prod->slug) }}" class="text-decoration-none">
                                        {{ $prod->name }}
                                    </a>
                                @else
                                    <span>{{ $prod->name }}</span>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle ms-1">Dihapus</span>
                                @endif
                            </td>
                            <td class="small">{{ $prod->category->name ?? '-' }}</td>
                            <td class="text-end">Rp {{ number_format((float) $prod->price, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $prod->stock }}</td>
                            <td class="text-center fw-bold text-success">{{ (int) ($prod->total_qty_sold ?? 0) }} porsi</td>
                            <td class="text-center fw-bold text-primary-emphasis">{{ (int) ($prod->offline_qty_sold ?? 0) }} porsi</td>
                            <td class="small">
                                @if ((int) $prod->ratings_count > 0)
                                    <span class="fw-semibold text-warning-emphasis">
                                        ★ {{ number_format((float) $prod->ratings_avg_stars, 2, ',', '.') }}
                                    </span>
                                    <span class="text-muted-coop">({{ $prod->ratings_count }} ulasan)</span>
                                @else
                                    <span class="text-muted-coop fst-italic">Belum dinilai</span>
                                @endif
                            </td>
                            <td class="text-end small">
                                <div class="fw-bold text-success">
                                    Online: Rp {{ number_format((float) ($prod->total_product_revenue ?? 0), 0, ',', '.') }}
                                </div>
                                <div class="fw-semibold text-primary-emphasis">
                                    Offline: Rp {{ number_format((float) ($prod->offline_product_revenue ?? 0), 0, ',', '.') }}
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Riwayat Pesanan Online pada Booth Ini -->
<div class="card card-coop shadow-sm p-4 mb-4">
    <h2 class="h5 fw-bold mb-1">Riwayat Transaksi Pesanan Online (Web) pada {{ $booth->name }}</h2>
    <p class="small text-muted-coop mb-3">
        Transaksi yang dipesan langsung oleh pembeli melalui website.
    </p>

    @if ($boothOrders->isEmpty())
        <div class="p-4 rounded bg-body-tertiary border text-center">
            <p class="mb-0 text-muted-coop">Belum ada transaksi pesanan pada outlet ini.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Nama Pembeli</th>
                        <th>Waktu Pesan</th>
                        <th>Rincian Item</th>
                        <th>Metode Bayar</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($boothOrders as $order)
                        <tr>
                            <td class="fw-bold code-order">{{ $order->order_code }}</td>
                            <td>
                                <div class="fw-semibold">{{ $order->user->name ?? '-' }}</div>
                                <div class="small text-muted-coop">{{ $order->user->phone ?? '-' }}</div>
                            </td>
                            <td class="small">{{ $order->ordered_at?->format('d M Y, H:i') }}</td>
                            <td class="small">
                                @foreach ($order->details as $detail)
                                    <div>
                                        {{ $detail->product->name ?? 'Produk' }}
                                        ({{ $detail->quantity }} x Rp {{ number_format((float) $detail->unit_price, 0, ',', '.') }})
                                    </div>
                                @endforeach
                            </td>
                            <td class="small">{{ $order->paymentMethodLabel() }}</td>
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
            {{ $boothOrders->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

<!-- Riwayat Pencatatan Penjualan Offline pada Booth Ini (Terpisah dari Online) -->
<div class="card card-coop shadow-sm p-4">
    <h2 class="h5 fw-bold mb-1">Riwayat Pencatatan Penjualan Offline (Manual) pada {{ $booth->name }}</h2>
    <p class="small text-muted-coop mb-3">
        Transaksi penjualan langsung di lokasi warung yang dicatat manual oleh penjual (terpisah dari pesanan online web).
    </p>

    @if ($boothOfflineSales->isEmpty())
        <div class="p-4 rounded bg-body-tertiary border text-center">
            <p class="mb-0 text-muted-coop">Belum ada catatan penjualan offline pada outlet ini.</p>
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
                        <th>Pembeli / Catatan</th>
                        <th class="text-end">Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($boothOfflineSales as $sale)
                        <tr>
                            <td class="fw-bold code-order small">{{ $sale->sale_code }}</td>
                            <td class="small">{{ $sale->sold_at?->format('d M Y, H:i') }}</td>
                            <td>
                                <div class="fw-semibold">{{ $sale->product_name }}</div>
                                <div class="small text-muted-coop">@ Rp {{ number_format((float) $sale->unit_price, 0, ',', '.') }}</div>
                            </td>
                            <td class="text-center fw-bold">{{ $sale->quantity }} porsi</td>
                            <td class="small">
                                <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle">
                                    {{ $sale->paymentMethodLabel() }}
                                </span>
                            </td>
                            <td class="small">
                                <div>{{ $sale->customer_name ?: 'Pembeli Umum' }}</div>
                                @if ($sale->notes)
                                    <div class="text-muted-coop">{{ $sale->notes }}</div>
                                @endif
                            </td>
                            <td class="text-end fw-bold text-primary-emphasis">
                                Rp {{ number_format((float) $sale->total_price, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $boothOfflineSales->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
