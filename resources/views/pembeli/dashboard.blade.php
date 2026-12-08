@extends('layouts.app')

@section('title', 'Dashboard Akun Pembeli')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <span class="badge bg-primary mb-1">Portal Akun Pembeli</span>
        <h1 class="h3 fw-bold mb-1">Halo, {{ $user->name }}</h1>
        <p class="small text-muted-coop mb-0">
            Email: {{ $user->email }} • Kontak: {{ $user->phone ?: '-' }} • Unit: {{ $user->address ?: '-' }}
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('home') }}" class="btn btn-coop-primary">
            Jelajahi Produk & Pesan Menu
        </a>
        <a href="{{ route('booths.index') }}" class="btn btn-outline-secondary">
            Lihat Daftar Booth
        </a>
    </div>
</div>

<!-- Ringkasan Status Pesanan Pembeli -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Total Riwayat Pesanan</div>
            <div class="h3 fw-bold mb-1">{{ $totalOrders }}</div>
            <div class="small text-muted-coop">Seluruh transaksi yang pernah dibuat</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Status: Pesanan Baru</div>
            <div class="h3 fw-bold text-warning-emphasis mb-1">{{ $countPesanan }}</div>
            <div class="small text-muted-coop">Menunggu diproses penjual booth</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Status: Sedang Diproses</div>
            <div class="h3 fw-bold text-info-emphasis mb-1">{{ $countDiproses }}</div>
            <div class="small text-muted-coop">Sedang disiapkan oleh booth</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Status: Siap Diambil</div>
            <div class="h3 fw-bold text-success mb-1">{{ $countSiap }}</div>
            <div class="small text-success fw-semibold">Dapat diambil & diberi rating</div>
        </div>
    </div>
</div>

<!-- Daftar 5 Pesanan Terbaru -->
<div class="card card-coop shadow-sm p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h2 class="h5 fw-bold mb-1">Pesanan Terbaru Saya</h2>
            <p class="small text-muted-coop mb-0">
                Buka detail pesanan untuk melihat perkembangan status atau memberikan rating pada pesanan yang sudah berstatus <strong>Siap</strong>.
            </p>
        </div>
        <a href="{{ route('pembeli.orders.index') }}" class="btn btn-sm btn-outline-primary">
            Buka Halaman Pesanan Saya
        </a>
    </div>

    @if ($recentOrders->isEmpty())
        <div class="p-5 rounded bg-body-tertiary border text-center">
            <h3 class="h6 fw-bold mb-1">Belum Ada Pesanan</h3>
            <p class="small text-muted-coop mb-3">
                Anda belum pernah melakukan pemesanan produk pada Booth Online UMKM.
            </p>
            <a href="{{ route('home') }}" class="btn btn-sm btn-coop-primary px-4">
                Mulai Pilih Produk Sekarang
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Booth Tujuan</th>
                        <th>Tanggal</th>
                        <th>Produk & Jumlah</th>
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
                                <div class="fw-semibold">{{ $order->booth->name ?? '-' }}</div>
                                <div class="small text-muted-coop">{{ $order->booth->location ?? '-' }}</div>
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
                                <a href="{{ route('pembeli.orders.show', $order) }}" class="btn btn-sm btn-coop-primary">
                                    Detail & Rating
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
