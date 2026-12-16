@extends('layouts.app')

@section('title', 'Pesanan Masuk Warung')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h1 class="h4 fw-bold mb-1">Pesanan Masuk: {{ $booth->name }}</h1>
        <p class="small text-muted-coop mb-0">
            Pantau dan perbarui status pengerjaan pesanan secara berurutan: <strong>Pesanan -> Diproses -> Siap</strong>.
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('penjual.orders.index') }}" class="btn btn-sm {{ $statusFilter === '' ? 'btn-coop-primary' : 'btn-outline-secondary' }}">
            Semua Status
        </a>
        <a href="{{ route('penjual.orders.index', ['status' => 'pesanan']) }}" class="btn btn-sm {{ $statusFilter === 'pesanan' ? 'btn-warning text-dark fw-bold' : 'btn-outline-secondary' }}">
            Pesanan Baru
        </a>
        <a href="{{ route('penjual.orders.index', ['status' => 'diproses']) }}" class="btn btn-sm {{ $statusFilter === 'diproses' ? 'btn-info text-dark fw-bold' : 'btn-outline-secondary' }}">
            Sedang Diproses
        </a>
        <a href="{{ route('penjual.orders.index', ['status' => 'siap']) }}" class="btn btn-sm {{ $statusFilter === 'siap' ? 'btn-success fw-bold' : 'btn-outline-secondary' }}">
            Siap Diambil
        </a>
    </div>
</div>

<div class="card card-coop shadow-sm p-4">
    @if ($orders->isEmpty())
        <div class="p-5 rounded bg-body-tertiary border text-center">
            <h2 class="h6 fw-bold mb-1">Tidak Ada Data Pesanan</h2>
            <p class="small text-muted-coop mb-0">
                Belum ada pesanan masuk pada filter status yang dipilih.
            </p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Nama Pembeli</th>
                        <th>Waktu Pemesanan</th>
                        <th>Daftar Produk & Jumlah</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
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
                                        <span class="text-muted-coop">({{ $detail->quantity }} x Rp {{ number_format((float) $detail->unit_price, 0, ',', '.') }})</span>
                                    </div>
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
                                    Buka Detail
                                </a>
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
