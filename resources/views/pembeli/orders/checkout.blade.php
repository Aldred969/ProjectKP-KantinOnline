@extends('layouts.app')

@section('title', 'Ringkasan Pesanan & Konfirmasi')

@push('styles')
<style>
    .checkout-stepper {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .checkout-step {
        background-color: var(--coop-card-bg);
        border: 1px solid var(--coop-border);
        border-radius: 10px;
        padding: 0.7rem 0.95rem;
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }

    .checkout-step.is-done {
        border-color: var(--coop-green);
    }

    .checkout-step.is-active {
        border-color: var(--coop-navy);
        background-color: var(--coop-amber-bg);
    }

    .checkout-step-num {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        font-weight: 800;
        flex-shrink: 0;
        background-color: var(--coop-border);
        color: var(--coop-text-main);
    }

    .checkout-step.is-done .checkout-step-num {
        background-color: var(--coop-green);
        color: #FFFFFF;
    }

    .checkout-step.is-active .checkout-step-num {
        background-color: var(--coop-navy);
        color: #FFFFFF;
    }

    .checkout-proof-card {
        background-color: var(--coop-card-bg);
        border: 1px solid var(--coop-border);
        border-radius: 12px;
        padding: 1.15rem;
        height: 100%;
    }

    .checkout-proof-header {
        display: flex;
        align-items: flex-start;
        gap: 0.7rem;
        margin-bottom: 0.85rem;
    }

    .checkout-proof-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .checkout-proof-icon.is-navy {
        background-color: rgba(27, 54, 93, 0.12);
        color: var(--coop-navy);
    }

    [data-bs-theme="dark"] .checkout-proof-icon.is-navy {
        background-color: rgba(147, 197, 253, 0.16);
        color: #93C5FD;
    }

    .checkout-proof-icon.is-amber {
        background-color: rgba(217, 119, 6, 0.16);
        color: #B45309;
    }

    [data-bs-theme="dark"] .checkout-proof-icon.is-amber {
        color: #FBBF24;
    }

    .checkout-proof-icon.is-green {
        background-color: rgba(21, 115, 71, 0.14);
        color: #157347;
    }

    [data-bs-theme="dark"] .checkout-proof-icon.is-green {
        color: #4ADE80;
    }

    @media (max-width: 767.98px) {
        .checkout-stepper {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $boothDeliveryFee = $booth->deliveryFeeAmount();
    $initialSubtotal = (float) ($preview['subtotal_products'] ?? $preview['total_price']);

    [$selectedPaymentMethod, $selectedDeliveryMethod] = \App\Models\Order::normalizePaymentAndDelivery(
        (string) old('payment_method', $preview['payment_method'] ?? \App\Models\Order::PAYMENT_TRANSFER),
        old('delivery_method', $preview['delivery_method'] ?? null)
    );

    if ($selectedPaymentMethod === \App\Models\Order::PAYMENT_TUNAI && ! $booth->allowsCashOnSite()) {
        $selectedPaymentMethod = \App\Models\Order::PAYMENT_TRANSFER;
    }

    $initialDeliveryFee = \App\Models\Order::resolveDeliveryFee($selectedPaymentMethod, $booth, $selectedDeliveryMethod);
    $initialGrandTotal = $initialSubtotal + $initialDeliveryFee;

    $isCashSelected = $selectedPaymentMethod === \App\Models\Order::PAYMENT_TUNAI;
    $isDeliverySelected = $selectedDeliveryMethod === \App\Models\Order::DELIVERY_DIANTARKAN;
    $isSelfieMode = $isCashSelected && $isDeliverySelected;
    $isCashPickupMode = $isCashSelected && ! $isDeliverySelected;
    $isTransferMode = ! $isCashSelected;
    $initialRequiresProof = \App\Models\Order::requiresProof($selectedPaymentMethod, $selectedDeliveryMethod);
@endphp

<div class="row justify-content-center">
    <div class="col-lg-9">
        <!-- Stepper 3 Tahap Checkout -->
        <div class="checkout-stepper" aria-label="Tahapan proses pemesanan">
            <div class="checkout-step is-done">
                <span class="checkout-step-num">&#10003;</span>
                <div>
                    <div class="fw-bold small">1. Pilah Produk</div>
                    <div class="text-muted-coop" style="font-size: 0.74rem;">Produk dipilih dari keranjang</div>
                </div>
            </div>
            <div class="checkout-step is-active">
                <span class="checkout-step-num">2</span>
                <div>
                    <div class="fw-bold small">2. Pembayaran & Verifikasi</div>
                    <div class="text-muted-coop" style="font-size: 0.74rem;">Pilih cara bayar, ambil/antar & bukti</div>
                </div>
            </div>
            <div class="checkout-step">
                <span class="checkout-step-num">3</span>
                <div>
                    <div class="fw-bold small">3. Pesanan Diproses</div>
                    <div class="text-muted-coop" style="font-size: 0.74rem;">Notifikasi real-time di lonceng header</div>
                </div>
            </div>
        </div>

        <div class="card card-coop shadow-sm p-4">
            <div class="mb-3">
                <span class="badge bg-warning text-dark fw-semibold mb-1">Tahap 2: Pembayaran & Verifikasi Transaksi</span>
                <h1 class="h4 fw-bold mb-1">Ringkasan Pesanan & Konfirmasi</h1>
                <p class="small text-muted-coop mb-0">
                    Periksa rincian harga, pilih metode pembayaran dan pengambilan, lalu lengkapi verifikasi sesuai pilihan Anda.
                </p>
            </div>

            <div class="p-3 rounded border bg-body-tertiary mb-4 small">
                <div class="row gy-2">
                    <div class="col-sm-6">
                        <div class="text-muted-coop">Warung Tujuan Pemesanan:</div>
                        <div class="fw-bold">{{ $booth->name }} ({{ $booth->location ?: 'Area Koperasi' }})</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted-coop">Nama Pemesan (Pembeli):</div>
                        <div class="fw-bold">{{ auth()->user()->name }} {{ auth()->user()->phone ? '(' . auth()->user()->phone . ')' : '' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted-coop">Tarif Delivery Warung Ini:</div>
                        <div class="fw-semibold tabular-nums">
                            {{ $boothDeliveryFee > 0 ? 'Rp ' . number_format($boothDeliveryFee, 0, ',', '.') : 'Gratis Ongkir (Rp 0)' }}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted-coop">Kontak Konfirmasi Penjual:</div>
                        <div class="fw-semibold">{{ $booth->phone ?: ($booth->user->phone ?? '-') }}</div>
                    </div>
                </div>
            </div>

            <h2 class="h6 fw-bold mb-2">1. Rincian Produk & Perhitungan Harga Server</h2>
            <div class="table-responsive mb-4">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($preview['items'] as $item)
                            <tr>
                                <td class="fw-semibold">
                                    <div class="d-flex align-items-center gap-2">
                                        @if (! empty($item['photo_url']))
                                            <img
                                                src="{{ $item['photo_url'] }}"
                                                alt="Foto {{ $item['name'] }}"
                                                class="rounded border object-fit-cover"
                                                style="width: 44px; height: 44px; flex-shrink: 0;"
                                            >
                                        @endif
                                        <span>{{ $item['name'] }}</span>
                                    </div>
                                </td>
                                <td class="text-center tabular-nums">{{ $item['quantity'] }} porsi</td>
                                <td class="text-end tabular-nums">Rp {{ number_format((float) $item['unit_price'], 0, ',', '.') }}</td>
                                <td class="text-end fw-semibold tabular-nums">Rp {{ number_format((float) $item['subtotal'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end small text-muted-coop pt-3">Subtotal Harga Produk:</td>
                            <td class="text-end fw-semibold tabular-nums pt-3">
                                Rp {{ number_format($initialSubtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end small text-muted-coop">
                                Biaya Pengantaran (<span id="checkoutDeliveryModeLabel">{{ $isDeliverySelected ? 'Delivery / Diantarkan' : 'Ambil di Tempat' }}</span>):
                            </td>
                            <td class="text-end fw-semibold tabular-nums" id="checkoutDeliveryFeeDisplay">
                                Rp {{ number_format($initialDeliveryFee, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th colspan="3" class="text-end h6 fw-bold pt-2">Total Harga yang Harus Dibayar:</th>
                            <th class="text-end h5 fw-bold text-success tabular-nums pt-2" id="checkoutGrandTotalDisplay">
                                Rp {{ number_format($initialGrandTotal, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Bagian 2: Pilihan Metode Pembayaran, Pengambilan, & Verifikasi Dinamis -->
            <form action="{{ route('pembeli.orders.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                <input type="hidden" name="booth_id" value="{{ $booth->id }}">

                @foreach ($preview['items'] as $item)
                    <input type="hidden" name="items[{{ $item['product_id'] }}]" value="{{ $item['quantity'] }}">
                @endforeach

                <div class="p-3 p-md-4 rounded-3 border bg-body-tertiary mb-4">
                    <h2 class="h6 fw-bold mb-3">2. Metode Pembayaran, Pengambilan & Verifikasi</h2>

                    <div class="mb-4" id="checkoutPaymentSelectorWrap" data-subtotal="{{ $initialSubtotal }}" data-booth-delivery="{{ $boothDeliveryFee }}">
                        @include('partials.payment-method-selector', [
                            'idPrefix' => 'checkoutPay',
                            'name' => 'payment_method',
                            'deliveryName' => 'delivery_method',
                            'booth' => $booth,
                            'selected' => $selectedPaymentMethod,
                            'selectedDelivery' => $selectedDeliveryMethod,
                            'layout' => 'grid',
                            'inputClass' => 'checkout-payment-radio',
                            'deliveryInputClass' => 'checkout-delivery-radio',
                        ])
                        @error('payment_method')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                        @error('delivery_method')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="checkoutNotes" class="form-label fw-semibold small" id="checkoutNotesLabel">
                            {{ $isDeliverySelected ? 'Catatan Pesanan & Lokasi Antar (Disarankan untuk Delivery)' : 'Catatan Pesanan (Opsional)' }}
                        </label>
                        <input
                            type="text"
                            id="checkoutNotes"
                            name="notes"
                            value="{{ old('notes', $preview['notes'] ?? '') }}"
                            class="form-control @error('notes') is-invalid @enderror"
                            placeholder="Contoh: Sambal dipisah, atau Gedung FT Ruang 203 jika memilih Delivery"
                        >
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Panel Verifikasi 2 Kolom Dinamis Sesuai Kombinasi Pilihan -->
                    <div class="row g-3 align-items-stretch">
                        <!-- Kolom Kiri: Info Pembayaran QRIS/Rekening ATAU Panduan Tunai / Verifikasi Penerima -->
                        <div class="col-md-6">
                            <!-- Mode A: QRIS / Transfer -->
                            <div id="infoPanelTransfer" class="checkout-proof-card {{ $isTransferMode ? '' : 'd-none' }}">
                                <div class="checkout-proof-header">
                                    <span class="checkout-proof-icon is-navy" aria-hidden="true">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                                            <line x1="2" y1="10" x2="22" y2="10"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <div class="small text-muted-coop">Tujuan Pembayaran Warung</div>
                                        <div class="fw-bold">{{ $booth->name }}</div>
                                    </div>
                                </div>

                                @if ($booth->bank_account)
                                    <div class="mb-2 small">
                                        <span class="text-muted-coop d-block">Nomor Rekening Warung:</span>
                                        <span class="fw-bold text-primary-emphasis code-order">{{ $booth->bank_account }}</span>
                                    </div>
                                @endif

                                <div class="mb-3 small">
                                    <span class="text-muted-coop d-block">Instruksi Pembayaran:</span>
                                    <span class="fw-semibold">{{ $booth->payment_info ?: 'Silakan lakukan pembayaran sesuai nominal total pesanan.' }}</span>
                                </div>

                                @if ($booth->qrisImageUrl())
                                    <div class="text-center p-2 rounded border bg-body-tertiary">
                                        <div class="small fw-semibold mb-2">Scan QR Code / QRIS Warung:</div>
                                        <img
                                            src="{{ $booth->qrisImageUrl() }}"
                                            alt="QR Code Pembayaran {{ $booth->name }}"
                                            class="img-fluid rounded border bg-white p-2"
                                            style="max-height: 220px; object-fit: contain;"
                                        >
                                    </div>
                                @else
                                    <div class="p-3 rounded border bg-body-secondary text-center small text-muted-coop">
                                        Penjual belum mengunggah gambar QR Code. Silakan gunakan nomor rekening atau instruksi di atas.
                                    </div>
                                @endif
                            </div>

                            <!-- Mode B: Bayar Tunai + Delivery (Panduan Verifikasi Diri Penerima) -->
                            <div id="infoPanelSelfie" class="checkout-proof-card {{ $isSelfieMode ? '' : 'd-none' }}">
                                <div class="checkout-proof-header">
                                    <span class="checkout-proof-icon is-amber" aria-hidden="true">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                            <circle cx="12" cy="13" r="4"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <div class="small text-muted-coop">Verifikasi Pengantaran Tunai</div>
                                        <div class="fw-bold">Bayar Tunai + Delivery</div>
                                    </div>
                                </div>

                                <div class="p-3 rounded-3 border bg-body-tertiary small mb-3">
                                    <div class="text-muted-coop mb-1">Total Tunai Disiapkan Saat Diantar:</div>
                                    <div class="h5 fw-bold text-success tabular-nums mb-0" data-cash-total-mirror>
                                        Rp {{ number_format($initialGrandTotal, 0, ',', '.') }}
                                    </div>
                                </div>

                                <ul class="small text-muted-coop ps-3 mb-0 d-flex flex-column gap-2">
                                    <li>Anda <strong>tidak perlu</strong> mengunggah bukti transfer untuk opsi ini.</li>
                                    <li>Sebagai gantinya, unggah <strong>foto bukti diri (foto selfie)</strong> penerima pesanan agar pengantar mudah memastikan pesanan sampai ke orang yang tepat.</li>
                                    <li>Pastikan ruang atau lokasi antar di kampus ditulis jelas pada kolom catatan di atas.</li>
                                </ul>
                            </div>

                            <!-- Mode C: Bayar Tunai + Ambil di Tempat -->
                            <div id="infoPanelCashPickup" class="checkout-proof-card {{ $isCashPickupMode ? '' : 'd-none' }}">
                                <div class="checkout-proof-header">
                                    <span class="checkout-proof-icon is-green" aria-hidden="true">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                            <polyline points="9 22 9 12 15 12 15 22"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <div class="small text-muted-coop">Pengambilan Langsung</div>
                                        <div class="fw-bold">Bayar Tunai di Warung</div>
                                    </div>
                                </div>

                                <div class="p-3 rounded-3 border bg-body-tertiary small mb-3">
                                    <div class="text-muted-coop mb-1">Lokasi Kasir Warung:</div>
                                    <div class="fw-bold">{{ $booth->name }} ({{ $booth->location ?: 'Area Koperasi UNSADA' }})</div>
                                    <div class="text-muted-coop mt-2 mb-1">Total Tunai Disiapkan:</div>
                                    <div class="h5 fw-bold text-success tabular-nums mb-0" data-cash-total-mirror>
                                        Rp {{ number_format($initialGrandTotal, 0, ',', '.') }}
                                    </div>
                                </div>

                                <p class="small text-muted-coop mb-0">
                                    Tunjukkan kode pesanan Anda di kasir warung dan bayar tunai langsung setelah status pesanan berubah menjadi <strong>Siap</strong>.
                                </p>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Upload Bukti Pembayaran / Upload Foto Selfie / Tanpa Upload -->
                        <div class="col-md-6">
                            <div class="checkout-proof-card d-flex flex-column justify-content-between">
                                <!-- Pesan Khusus Saat Bayar Tunai + Ambil di Tempat (Tidak Perlu Upload) -->
                                <div id="noUploadNeededBox" class="{{ $isCashPickupMode ? '' : 'd-none' }}">
                                    <div class="checkout-proof-header">
                                        <span class="checkout-proof-icon is-green" aria-hidden="true">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                        </span>
                                        <div>
                                            <div class="fw-bold">Tidak Perlu Unggah Bukti</div>
                                            <div class="small text-muted-coop">Transaksi Bayar Tunai (Ambil di Tempat)</div>
                                        </div>
                                    </div>
                                    <div class="alert alert-success border-0 small mb-0" role="status">
                                        Anda dapat langsung menekan tombol <strong>Konfirmasi & Buat Pesanan Sekarang</strong> tanpa mengunggah bukti transfer maupun foto diri.
                                    </div>
                                </div>

                                <!-- Form Upload Dinamis (Bukti Pembayaran untuk QRIS/Transfer ATAU Foto Selfie untuk Tunai + Delivery) -->
                                <div id="proofUploadContainer" class="{{ $isCashPickupMode ? 'd-none' : '' }}">
                                    <div class="checkout-proof-header">
                                        <span id="proofHeaderIcon" class="checkout-proof-icon {{ $isSelfieMode ? 'is-amber' : 'is-navy' }}" aria-hidden="true">
                                            <svg id="proofIconTransfer" class="{{ $isSelfieMode ? 'd-none' : '' }}" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                                <polyline points="17 8 12 3 7 8"/>
                                                <line x1="12" y1="3" x2="12" y2="15"/>
                                            </svg>
                                            <svg id="proofIconSelfie" class="{{ $isSelfieMode ? '' : 'd-none' }}" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                                <circle cx="12" cy="13" r="4"/>
                                            </svg>
                                        </span>
                                        <div>
                                            <label for="payment_proof" class="form-label fw-bold mb-0">
                                                <span id="proofTitleText">
                                                    {{ $isSelfieMode ? 'Unggah Foto Bukti Diri Penerima (Foto Selfie)' : 'Unggah Foto / Screenshot Bukti Pembayaran' }}
                                                </span>
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="small text-muted-coop" id="proofBadgeHint">
                                                {{ $isSelfieMode ? 'Verifikasi penerima untuk Bayar Tunai + Delivery' : 'Wajib untuk pembayaran QRIS / Transfer' }}
                                            </div>
                                        </div>
                                    </div>

                                    <p class="small text-muted-coop mb-3" id="proofHelpDesc">
                                        @if ($isSelfieMode)
                                            Lampirkan foto selfie penerima pesanan yang jelas agar penjual atau pengantar dapat memverifikasi penerima saat pembayaran tunai di lokasi (Format: JPG, PNG, WEBP, maks. 2MB).
                                        @else
                                            Lampirkan gambar bukti transfer atau bukti scan QRIS Anda sesuai nominal total pesanan (Format: JPG, PNG, WEBP, maks. 2MB).
                                        @endif
                                    </p>

                                    <input
                                        type="file"
                                        id="payment_proof"
                                        name="payment_proof"
                                        accept=".jpg,.jpeg,.png,.webp"
                                        @if ($isSelfieMode) capture="user" @endif
                                        class="form-control @error('payment_proof') is-invalid @enderror"
                                        {{ $initialRequiresProof ? 'required' : '' }}
                                    >
                                    @error('payment_proof')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror

                                    <div id="proofPreviewWrapper" class="mt-3 text-center d-none">
                                        <span class="small text-muted-coop d-block mb-1" id="proofPreviewCaption">
                                            {{ $isSelfieMode ? 'Pratinjau Foto Bukti Diri Anda:' : 'Pratinjau Bukti Pembayaran Anda:' }}
                                        </span>
                                        <img
                                            id="proofPreviewImg"
                                            src="#"
                                            alt="Pratinjau Lampiran"
                                            class="img-fluid rounded border"
                                            style="max-height: 195px; object-fit: contain;"
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <a
                        href="{{ ! empty($preview['from_cart']) ? route('pembeli.cart.index') : route('booths.show', $booth->slug) }}"
                        class="btn btn-outline-secondary"
                    >
                        {{ ! empty($preview['from_cart']) ? 'Kembali ke Keranjang' : 'Ubah Pilihan Produk' }}
                    </a>
                    <button type="submit" class="btn btn-coop-amber px-4">
                        Konfirmasi & Buat Pesanan Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var input = document.getElementById('payment_proof');
        var wrapper = document.getElementById('proofPreviewWrapper');
        var img = document.getElementById('proofPreviewImg');

        if (input && wrapper && img) {
            input.addEventListener('change', function () {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        img.src = e.target.result;
                        wrapper.classList.remove('d-none');
                    };
                    reader.readAsDataURL(input.files[0]);
                } else {
                    wrapper.classList.add('d-none');
                }
            });
        }

        var wrapEl = document.getElementById('checkoutPaymentSelectorWrap');
        if (!wrapEl) return;

        var subtotal = parseFloat(wrapEl.getAttribute('data-subtotal') || '0');
        var boothDelivery = parseFloat(wrapEl.getAttribute('data-booth-delivery') || '0');
        var modeLabel = document.getElementById('checkoutDeliveryModeLabel');
        var feeDisplay = document.getElementById('checkoutDeliveryFeeDisplay');
        var totalDisplay = document.getElementById('checkoutGrandTotalDisplay');
        var notesLabel = document.getElementById('checkoutNotesLabel');

        var infoTransfer = document.getElementById('infoPanelTransfer');
        var infoSelfie = document.getElementById('infoPanelSelfie');
        var infoCashPickup = document.getElementById('infoPanelCashPickup');
        var noUploadBox = document.getElementById('noUploadNeededBox');
        var proofUploadContainer = document.getElementById('proofUploadContainer');

        var proofHeaderIcon = document.getElementById('proofHeaderIcon');
        var proofIconTransfer = document.getElementById('proofIconTransfer');
        var proofIconSelfie = document.getElementById('proofIconSelfie');
        var proofTitleText = document.getElementById('proofTitleText');
        var proofBadgeHint = document.getElementById('proofBadgeHint');
        var proofHelpDesc = document.getElementById('proofHelpDesc');
        var proofPreviewCaption = document.getElementById('proofPreviewCaption');

        function formatRupiah(amount) {
            return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
        }

        function syncCheckoutState() {
            var payRadio = wrapEl.querySelector('.checkout-payment-radio:checked');
            var delRadio = wrapEl.querySelector('.checkout-delivery-radio:checked');

            var isCash = payRadio && payRadio.value === 'Tunai di Booth';
            var isDelivery = delRadio && delRadio.value === 'delivery';
            var isSelfie = isCash && isDelivery;
            var isCashPickup = isCash && !isDelivery;
            var isTransfer = !isCash;

            var activeDelivery = isDelivery ? boothDelivery : 0;
            var grandTotal = subtotal + activeDelivery;
            var formattedTotal = formatRupiah(grandTotal);

            if (modeLabel) modeLabel.textContent = isDelivery ? 'Delivery / Diantarkan' : 'Ambil di Tempat';
            if (feeDisplay) feeDisplay.textContent = formatRupiah(activeDelivery);
            if (totalDisplay) totalDisplay.textContent = formattedTotal;

            document.querySelectorAll('[data-cash-total-mirror]').forEach(function (el) {
                el.textContent = formattedTotal;
            });

            if (notesLabel) {
                notesLabel.textContent = isDelivery
                    ? 'Catatan Pesanan & Lokasi Antar (Disarankan untuk Delivery)'
                    : 'Catatan Pesanan (Opsional)';
            }

            if (infoTransfer) infoTransfer.classList.toggle('d-none', !isTransfer);
            if (infoSelfie) infoSelfie.classList.toggle('d-none', !isSelfie);
            if (infoCashPickup) infoCashPickup.classList.toggle('d-none', !isCashPickup);

            if (noUploadBox) noUploadBox.classList.toggle('d-none', !isCashPickup);
            if (proofUploadContainer) proofUploadContainer.classList.toggle('d-none', isCashPickup);

            if (input) {
                if (isCashPickup) {
                    input.removeAttribute('required');
                    input.removeAttribute('capture');
                } else {
                    input.setAttribute('required', 'required');
                    if (isSelfie) {
                        input.setAttribute('capture', 'user');
                    } else {
                        input.removeAttribute('capture');
                    }
                }
            }

            if (proofHeaderIcon) {
                proofHeaderIcon.classList.toggle('is-amber', isSelfie);
                proofHeaderIcon.classList.toggle('is-navy', !isSelfie);
            }
            if (proofIconTransfer) proofIconTransfer.classList.toggle('d-none', isSelfie);
            if (proofIconSelfie) proofIconSelfie.classList.toggle('d-none', !isSelfie);

            if (proofTitleText) {
                proofTitleText.textContent = isSelfie
                    ? 'Unggah Foto Bukti Diri Penerima (Foto Selfie)'
                    : 'Unggah Foto / Screenshot Bukti Pembayaran';
            }
            if (proofBadgeHint) {
                proofBadgeHint.textContent = isSelfie
                    ? 'Verifikasi penerima untuk Bayar Tunai + Delivery'
                    : 'Wajib untuk pembayaran QRIS / Transfer';
            }
            if (proofHelpDesc) {
                proofHelpDesc.textContent = isSelfie
                    ? 'Lampirkan foto selfie penerima pesanan yang jelas agar penjual atau pengantar dapat memverifikasi penerima saat pembayaran tunai di lokasi (Format: JPG, PNG, WEBP, maks. 2MB).'
                    : 'Lampirkan gambar bukti transfer atau bukti scan QRIS Anda sesuai nominal total pesanan (Format: JPG, PNG, WEBP, maks. 2MB).';
            }
            if (proofPreviewCaption) {
                proofPreviewCaption.textContent = isSelfie
                    ? 'Pratinjau Foto Bukti Diri Anda:'
                    : 'Pratinjau Bukti Pembayaran Anda:';
            }
        }

        wrapEl.querySelectorAll('input[type="radio"]').forEach(function (radio) {
            radio.addEventListener('change', syncCheckoutState);
        });
        syncCheckoutState();
    })();
</script>
@endpush
