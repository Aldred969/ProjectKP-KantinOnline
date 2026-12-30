@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_code)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <span class="badge bg-primary mb-1">Detail Transaksi Pembeli</span>
        <h1 class="h4 fw-bold mb-0 code-order">{{ $order->order_code }}</h1>
    </div>
    <a href="{{ route('pembeli.orders.index') }}" class="btn btn-outline-secondary">
        Kembali ke Pesanan Saya
    </a>
</div>

<!-- Indikator Tahapan Status Pesanan -->
<div class="card card-coop shadow-sm p-4 mb-4">
    <h2 class="h6 fw-bold mb-3">Perkembangan Status Pesanan</h2>
    <div class="row g-3 text-center">
        <div class="col-md-4">
            <div class="p-3 rounded border {{ $order->status === 'pesanan' ? 'bg-warning-subtle border-warning fw-bold' : 'bg-body-tertiary' }}">
                <div class="small text-muted-coop">Tahap 1</div>
                <div>1. Pesanan Diterima</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 rounded border {{ $order->status === 'diproses' ? 'bg-info-subtle border-info fw-bold' : 'bg-body-tertiary' }}">
                <div class="small text-muted-coop">Tahap 2</div>
                <div>2. Sedang Diproses Penjual</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 rounded border {{ $order->status === 'siap' ? 'bg-success-subtle border-success fw-bold text-success-emphasis' : 'bg-body-tertiary' }}">
                <div class="small text-muted-coop">Tahap 3</div>
                <div>3. Siap Diambil & Beri Rating</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Daftar Item Produk & Fitur Rating per Produk -->
    <div class="col-lg-8">
        <div class="card card-coop shadow-sm p-4 mb-4">
            <h2 class="h5 fw-bold mb-3">Rincian Produk & Snapshot Harga Transaksi</h2>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Harga Satuan Saat Beli</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->details as $detail)
                            <tr>
                                <td>
                                    @if ($detail->product && ! $detail->product->trashed())
                                        <a href="{{ route('products.show', $detail->product->slug) }}" class="fw-semibold text-decoration-none">
                                            {{ $detail->product->name }}
                                        </a>
                                    @elseif ($detail->product)
                                        <span class="fw-semibold">{{ $detail->product->name }}</span>
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle ms-1">Menu Diarsipkan</span>
                                    @else
                                        <span class="fw-semibold">Produk</span>
                                    @endif
                                </td>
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
                            <th colspan="3" class="text-end h6 fw-bold pt-2">Total Harga Transaksi:</th>
                            <th class="text-end h5 fw-bold text-success pt-2">
                                Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Bagian Rating & Ulasan Produk -->
        <div class="card card-coop shadow-sm p-4">
            <h2 class="h5 fw-bold mb-1">Rating dan Ulasan Produk</h2>
            <p class="small text-muted-coop mb-3">
                Anda dapat memberikan rating skala 1 sampai 5 bintang beserta komentar untuk setiap produk setelah pesanan berstatus <strong>Siap</strong>.
            </p>

            @if (! $order->isCompletedForRating())
                <div class="alert alert-secondary border-0 small mb-0">
                    Fitur penilaian belum terbuka karena status pesanan saat ini masih <strong>{{ $order->statusLabel() }}</strong>. Silakan tunggu hingga penjual mengubah status pesanan menjadi <strong>Siap</strong>.
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach ($order->details as $detail)
                        @php
                            $product = $detail->product;
                            $existingRating = $product ? $ratingsByProduct->get($product->id) : null;
                        @endphp

                        @if ($product)
                            <div class="p-3 rounded border bg-body-tertiary">
                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                                    <h3 class="h6 fw-bold mb-0">{{ $product->name }}</h3>
                                    @if ($existingRating)
                                        <span class="badge bg-success">Sudah Dinilai (★ {{ $existingRating->stars }} / 5)</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum Dinilai</span>
                                    @endif
                                </div>

                                @if ($existingRating)
                                    <div class="small text-warning-emphasis fw-semibold mb-1">
                                        Penilaian Anda: {{ str_repeat('★', (int) $existingRating->stars) }}{{ str_repeat('☆', 5 - (int) $existingRating->stars) }} ({{ $existingRating->stars }} Bintang)
                                    </div>
                                    <p class="small text-muted-coop mb-0">
                                        Ulasan: "{{ $existingRating->comment ?: 'Tanpa komentar tertulis.' }}"
                                    </p>
                                @else
                                    <form action="{{ route('pembeli.ratings.store', ['order' => $order->id, 'product' => $product->id]) }}" method="POST" class="mt-2">
                                        @csrf
                                        <div class="row g-2 align-items-end">
                                            <div class="col-md-4">
                                                <label for="stars_{{ $product->id }}" class="form-label small fw-semibold mb-1">Pilih Bintang (1 - 5)</label>
                                                <select id="stars_{{ $product->id }}" name="stars" class="form-select form-select-sm" required>
                                                    <option value="5">★★★★★ (5 - Sangat Puas)</option>
                                                    <option value="4">★★★★☆ (4 - Puas)</option>
                                                    <option value="3">★★★☆☆ (3 - Cukup)</option>
                                                    <option value="2">★★☆☆☆ (2 - Kurang)</option>
                                                    <option value="1">★☆☆☆☆ (1 - Tidak Puas)</option>
                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <label for="comment_{{ $product->id }}" class="form-label small fw-semibold mb-1">Komentar Singkat (Opsional)</label>
                                                <input
                                                    type="text"
                                                    id="comment_{{ $product->id }}"
                                                    name="comment"
                                                    class="form-control form-control-sm"
                                                    placeholder="Tulis kesan rasa, porsi, atau pelayanan..."
                                                    maxlength="1000"
                                                >
                                            </div>
                                            <div class="col-md-3 d-grid">
                                                <button type="submit" class="btn btn-sm btn-coop-primary justify-content-center">
                                                    Kirim Rating
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Kolom Kanan: Informasi Warung & Pembayaran Manual -->
    <div class="col-lg-4">
        <div class="card card-coop shadow-sm p-4">
            <h2 class="h6 fw-bold mb-3">Informasi Warung & Pengambilan</h2>
            <div class="small mb-2">
                <div class="text-muted-coop">Nama Warung UMKM</div>
                <div class="fw-bold">{{ $order->booth->name ?? '-' }}</div>
            </div>
            <div class="small mb-2">
                <div class="text-muted-coop">Lokasi Pengambilan</div>
                <div class="fw-semibold">{{ $order->booth->location ?: 'Area Koperasi UNSADA' }}</div>
            </div>
            <div class="small mb-2">
                <div class="text-muted-coop">Kontak Penjual</div>
                <div class="fw-semibold">{{ $order->booth->phone ?: ($order->booth->user->phone ?? '-') }}</div>
            </div>
            <div class="small mb-2">
                <div class="text-muted-coop">Tanggal & Waktu Pesan</div>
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
            @if ($order->booth->bank_account)
                <div class="small mb-2">
                    <div class="text-muted-coop">Nomor Rekening Warung</div>
                    <div class="fw-bold code-order">{{ $order->booth->bank_account }}</div>
                </div>
            @endif
            <div class="small mb-2">
                <div class="text-muted-coop">Instruksi Pembayaran Warung</div>
                <div class="fw-semibold">{{ $order->booth->payment_info ?: 'Bayar tunai saat mengambil pesanan di warung.' }}</div>
            </div>
            <div class="small mb-3">
                <div class="text-muted-coop">Catatan Pesanan Anda</div>
                <div class="fw-semibold">{{ $order->notes ?: 'Tidak ada catatan.' }}</div>
            </div>

            <div class="border-top pt-3">
                <div class="small fw-bold mb-2">{{ $order->proofTitleLabel() }}:</div>
                @if ($order->paymentProofUrl())
                    @if ($order->usesIdentityProof())
                        <div class="alert alert-warning border-0 py-2 px-3 small mb-2">
                            Verifikasi penerima pesanan untuk <strong>Bayar Tunai + Delivery</strong>. Siapkan uang tunai sesuai total saat pesanan diantar.
                        </div>
                    @endif
                    <div class="text-center p-2 rounded border bg-body-tertiary mb-2">
                        <img
                            src="{{ $order->paymentProofUrl() }}"
                            alt="{{ $order->proofTitleLabel() }} {{ $order->order_code }}"
                            class="img-fluid rounded border"
                            style="max-height: 220px; object-fit: contain;"
                        >
                    </div>
                    <div class="d-grid">
                        <a href="{{ $order->paymentProofUrl() }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary justify-content-center">
                            Lihat {{ $order->usesIdentityProof() ? 'Foto Bukti Diri' : 'Bukti Pembayaran' }} Ukuran Penuh
                        </a>
                    </div>
                @elseif ($order->isCashPayment() && ! $order->isDelivery())
                    <div class="p-3 rounded border bg-success-subtle text-success-emphasis small">
                        <strong>Bayar Tunai (Ambil di Tempat):</strong> Tidak memerlukan unggah bukti. Silakan bayar langsung di kasir warung saat mengambil pesanan.
                    </div>
                @else
                    <div class="p-2 rounded border bg-body-tertiary text-center small text-muted-coop">
                        Tidak ada lampiran bukti.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
