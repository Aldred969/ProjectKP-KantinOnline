@extends('layouts.app')

@section('title', 'Detail Pesanan Masuk ' . $order->order_code)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <span class="badge bg-secondary mb-1">Pesanan Masuk Warung {{ $booth->name }}</span>
        <h1 class="h4 fw-bold mb-0 code-order">{{ $order->order_code }}</h1>
    </div>
    <a href="{{ route('penjual.orders.index') }}" class="btn btn-outline-secondary">
        Kembali ke Daftar Pesanan Masuk
    </a>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Rincian Produk yang Dipesan -->
    <div class="col-lg-8">
        <div class="card card-coop shadow-sm p-4 mb-4">
            <h2 class="h5 fw-bold mb-3">Rincian Item Pesanan</h2>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Harga Satuan (Snapshot)</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->details as $detail)
                            <tr>
                                <td class="fw-semibold">{{ $detail->product->name ?? 'Produk Terhapus' }}</td>
                                <td class="text-center">{{ $detail->quantity }}</td>
                                <td class="text-end">Rp {{ number_format((float) $detail->unit_price, 0, ',', '.') }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end small text-muted-coop pt-3">Subtotal Harga Produk:</td>
                            <td class="text-end fw-semibold pt-3">
                                Rp {{ number_format($order->productsSubtotal(), 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end small text-muted-coop">
                                Biaya Pengantaran ({{ $order->isDelivery() ? 'Delivery / Diantarkan' : 'Ambil di Warung' }}):
                            </td>
                            <td class="text-end fw-semibold">
                                Rp {{ number_format((float) $order->delivery_fee, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th colspan="3" class="text-end h6 fw-bold pt-2">Total Harga Pesanan:</th>
                            <th class="text-end h5 fw-bold text-success pt-2">
                                Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        @if ($order->ratings->isNotEmpty())
            <div class="card card-coop shadow-sm p-4">
                <h2 class="h6 fw-bold mb-3">Penilaian Pembeli untuk Pesanan Ini</h2>
                @foreach ($order->ratings as $rating)
                    <div class="p-3 rounded border bg-body-tertiary mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold small">{{ $rating->product->name ?? 'Produk' }}</span>
                            <span class="badge bg-warning text-dark">★ {{ $rating->stars }} / 5</span>
                        </div>
                        <p class="small mb-0 text-muted-coop">
                            {{ $rating->comment ?: 'Pembeli memberikan rating bintang tanpa komentar.' }}
                        </p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Kolom Kanan: Identitas Pembeli & Pembaruan Status Berurutan -->
    <div class="col-lg-4">
        <div class="card card-coop shadow-sm p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">Informasi Pembeli & Transaksi</h2>
            <div class="small mb-2">
                <div class="text-muted-coop">Nama Pembeli</div>
                <div class="fw-semibold">{{ $order->user->name ?? '-' }}</div>
            </div>
            <div class="small mb-2">
                <div class="text-muted-coop">Kontak / WhatsApp Pembeli</div>
                <div class="fw-semibold">{{ $order->user->phone ?? '-' }}</div>
            </div>
            <div class="small mb-2">
                <div class="text-muted-coop">Unit / Alamat Pembeli</div>
                <div class="fw-semibold">{{ $order->user->address ?? '-' }}</div>
            </div>
            <div class="small mb-2">
                <div class="text-muted-coop">Waktu Pemesanan</div>
                <div class="fw-semibold">{{ $order->ordered_at?->format('d M Y, H:i') }} WIB</div>
            </div>
            <div class="small mb-2">
                <div class="text-muted-coop">Metode Pembayaran</div>
                <div class="fw-semibold">{{ $order->paymentMethodLabel() }}</div>
            </div>
            <div class="small mb-2">
                <div class="text-muted-coop">Metode Pengambilan</div>
                <div class="fw-semibold">{{ $order->deliveryMethodLabel() }}</div>
            </div>
            <div class="small">
                <div class="text-muted-coop">Catatan Pembeli</div>
                <div class="fw-semibold">{{ $order->notes ?: 'Tidak ada catatan khusus.' }}</div>
            </div>
        </div>

        <!-- Lampiran Verifikasi Pembeli (Bukti Pembayaran ATAU Foto Bukti Diri / Selfie) -->
        <div class="card card-coop shadow-sm p-4 mb-4">
            <h2 class="h6 fw-bold mb-2">{{ $order->proofTitleLabel() }}</h2>
            @if ($order->paymentProofUrl())
                @if ($order->usesIdentityProof())
                    <div class="alert alert-warning border-0 py-2 px-3 small mb-2">
                        <strong>Verifikasi Bayar Tunai + Delivery:</strong> Gunakan foto selfie ini untuk mengenali penerima dan tagih pembayaran tunai saat pengantaran.
                    </div>
                @endif
                <div class="text-center p-2 rounded border bg-body-tertiary mb-2">
                    <img
                        src="{{ $order->paymentProofUrl() }}"
                        alt="{{ $order->proofTitleLabel() }} {{ $order->order_code }}"
                        class="img-fluid rounded border"
                        style="max-height: 260px; object-fit: contain;"
                    >
                </div>
                <div class="d-grid">
                    <a href="{{ $order->paymentProofUrl() }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary justify-content-center">
                        Buka {{ $order->usesIdentityProof() ? 'Foto Bukti Diri' : 'Bukti Pembayaran' }} Ukuran Penuh
                    </a>
                </div>
            @elseif ($order->isCashPayment() && ! $order->isDelivery())
                <div class="p-3 rounded border bg-success-subtle text-success-emphasis small">
                    <strong>Bayar Tunai (Ambil di Tempat):</strong> Pembeli akan membayar tunai langsung di kasir warung saat mengambil pesanan ini.
                </div>
            @else
                <div class="p-3 rounded border bg-body-tertiary text-center small text-muted-coop">
                    Tidak ada lampiran bukti pada transaksi ini.
                </div>
            @endif
        </div>

        <div class="card card-coop shadow-sm p-4">
            <h2 class="h6 fw-bold mb-2">Kelola Status Pesanan</h2>
            <p class="small text-muted-coop mb-3">
                Alur status wajib berurutan: <strong>Pesanan -> Diproses -> Siap</strong>.
            </p>

            <div class="p-3 rounded border bg-body-tertiary mb-3">
                <div class="small text-muted-coop mb-1">Status Pesanan Saat Ini:</div>
                @if ($order->status === 'pesanan')
                    <span class="badge bg-warning text-dark fs-6">1. Pesanan (Baru Masuk)</span>
                @elseif ($order->status === 'diproses')
                    <span class="badge bg-info text-dark fs-6">2. Sedang Diproses</span>
                @else
                    <span class="badge bg-success fs-6">3. Siap Diambil (Selesai)</span>
                @endif
            </div>

            @php
                $nextStatus = $order->nextAllowedStatus();
            @endphp

            @if ($nextStatus === 'diproses')
                <form action="{{ route('penjual.orders.update-status', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="diproses">
                    <div class="d-grid">
                        <button type="submit" class="btn btn-info text-dark fw-bold justify-content-center">
                            Proses Pesanan Ini Sekarang (-> Diproses)
                        </button>
                    </div>
                </form>
            @elseif ($nextStatus === 'siap')
                <form action="{{ route('penjual.orders.update-status', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="siap">
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success fw-bold justify-content-center">
                            Tandai Pesanan Siap Diambil (-> Siap)
                        </button>
                    </div>
                </form>
            @else
                <div class="alert alert-success border-0 small mb-0">
                    Pesanan ini telah mencapai tahap akhir (<strong>Siap</strong>). Pembeli kini dapat mengambil pesanan dan memberikan rating produk.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
