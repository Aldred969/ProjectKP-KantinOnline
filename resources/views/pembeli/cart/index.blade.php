@extends('layouts.app')

@section('title', 'Keranjang Belanja')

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
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.65rem;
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

    .checkout-step.is-active .checkout-step-num {
        background-color: var(--coop-navy);
        color: #FFFFFF;
    }

    .cart-booth-card {
        background-color: var(--coop-card-bg);
        border: 1px solid var(--coop-border);
        border-radius: 14px;
        box-shadow: var(--coop-shadow-sm);
        overflow: hidden;
    }

    .cart-booth-header {
        padding: 1.15rem 1.35rem;
        border-bottom: 1px solid var(--coop-border);
    }

    .cart-booth-items {
        padding: 1.15rem 1.35rem;
    }

    .cart-item-row {
        padding: 0.9rem 1rem;
        border-radius: 11px;
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
        display: flex;
        align-items: center;
        gap: 0.9rem;
    }

    .cart-item-info {
        flex: 1 1 200px;
        min-width: 0;
    }

    .cart-item-title {
        font-weight: 700;
        line-height: 1.35;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .cart-item-controls {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        flex-shrink: 0;
    }

    .cart-item-subtotal {
        min-width: 108px;
        text-align: right;
    }

    .cart-item-thumb {
        width: 62px;
        height: 62px;
        border-radius: 9px;
        object-fit: cover;
        flex-shrink: 0;
        border: 1px solid var(--coop-border);
    }

    .cart-item-thumb-fallback {
        width: 62px;
        height: 62px;
        border-radius: 9px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: var(--coop-card-bg);
        border: 1px solid var(--coop-border);
        color: var(--coop-text-muted);
    }

    /* Panel Ringkasan Checkout Expandable (Turun / Naik) */
    .cart-checkout-drawer {
        border-top: 1px solid var(--coop-border);
        background-color: var(--coop-surface);
    }

    .cart-checkout-bar {
        padding: 1rem 1.35rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .cart-expand-toggle {
        display: inline-flex;
        align-items: center;
        gap: 0.7rem;
        padding: 0.55rem 0.9rem;
        min-height: 44px;
        border-radius: 10px;
        border: 1px solid var(--coop-border);
        background-color: var(--coop-card-bg);
        color: var(--coop-text-main);
        text-align: left;
        cursor: pointer;
        transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
    }

    .cart-expand-toggle:hover {
        border-color: var(--coop-navy);
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.08);
    }

    .cart-expand-toggle[aria-expanded="true"] {
        border-color: var(--coop-navy);
        background-color: var(--coop-amber-bg);
    }

    .cart-expand-chevron {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
        color: var(--coop-text-main);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: transform 0.24s ease, background-color 0.18s ease, color 0.18s ease;
    }

    .cart-expand-toggle[aria-expanded="true"] .cart-expand-chevron {
        transform: rotate(180deg);
        background-color: var(--coop-navy);
        border-color: var(--coop-navy);
        color: #FFFFFF;
    }

    .cart-method-chip {
        display: inline-flex;
        align-items: center;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.14rem 0.5rem;
        border-radius: 6px;
        background-color: rgba(27, 54, 93, 0.1);
        color: var(--coop-navy);
    }

    [data-bs-theme="dark"] .cart-method-chip {
        background-color: rgba(147, 197, 253, 0.16);
        color: #93C5FD;
    }

    .cart-checkout-body {
        padding: 1.15rem 1.35rem 1.35rem;
        border-top: 1px dashed var(--coop-border);
        background-color: var(--coop-card-bg);
    }

    .cart-summary-breakdown {
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
        border-radius: 11px;
        padding: 0.95rem 1.1rem;
    }

    @media (max-width: 991.98px) {
        .cart-item-row {
            flex-wrap: wrap;
        }

        .cart-item-controls {
            width: 100%;
            justify-content: space-between;
            padding-top: 0.65rem;
            border-top: 1px dashed var(--coop-border);
        }
    }

    @media (max-width: 767.98px) {
        .checkout-stepper {
            grid-template-columns: 1fr;
        }

        .cart-booth-header,
        .cart-booth-items,
        .cart-checkout-bar,
        .cart-checkout-body {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .cart-expand-toggle {
            width: 100%;
            justify-content: space-between;
        }
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <span class="badge bg-primary mb-1">Tahap 1: Pilah Produk</span>
        <h1 class="h3 fw-bold mb-1">Keranjang Belanja Saya</h1>
        <p class="small text-muted-coop mb-0">
            Centang produk yang ingin dibeli pada tiap warung, buka <strong>Ringkasan Checkout</strong> untuk mengatur metode pembayaran, lalu lanjutkan ke pembayaran.
        </p>
    </div>
    <a href="{{ route('home') }}" class="btn btn-outline-primary">
        + Tambah Menu Lain
    </a>
</div>

<!-- Stepper 3 Tahap Checkout -->
<div class="checkout-stepper" aria-label="Tahapan proses pemesanan">
    <div class="checkout-step is-active">
        <span class="checkout-step-num">1</span>
        <div>
            <div class="fw-bold small">Pilah Produk di Keranjang</div>
            <div class="text-muted-coop" style="font-size: 0.74rem;">Centang item & atur jumlah porsi</div>
        </div>
    </div>
    <div class="checkout-step">
        <span class="checkout-step-num">2</span>
        <div>
            <div class="fw-bold small">Pembayaran & Bukti Bayar</div>
            <div class="text-muted-coop" style="font-size: 0.74rem;">Pilih delivery / tunai & unggah bukti</div>
        </div>
    </div>
    <div class="checkout-step">
        <span class="checkout-step-num">3</span>
        <div>
            <div class="fw-bold small">Pesanan Diproses</div>
            <div class="text-muted-coop" style="font-size: 0.74rem;">Pantau notifikasi status langsung</div>
        </div>
    </div>
</div>

@if ($groupedCarts->isEmpty())
    <div class="card card-coop shadow-sm p-5 text-center">
        <div class="text-muted-coop mb-3" aria-hidden="true">
            <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="21" r="1"/>
                <circle cx="20" cy="21" r="1"/>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
            </svg>
        </div>
        <h2 class="h5 fw-bold mb-1">Keranjang Belanja Anda Masih Kosong</h2>
        <p class="small text-muted-coop mb-4">
            Silakan jelajahi menu makanan dan minuman dari berbagai warung UMKM, lalu tambahkan produk pilihan Anda ke keranjang terlebih dahulu.
        </p>
        <div>
            <a href="{{ route('home') }}" class="btn btn-coop-primary px-4">
                Jelajahi Menu Kantin Sekarang
            </a>
        </div>
    </div>
@else
    <div class="d-flex flex-column gap-4">
        @foreach ($groupedCarts as $group)
            @php
                $booth = $group['booth'];
                $items = $group['items'];
                $boothDeliveryFee = $booth->deliveryFeeAmount();
                $formId = 'checkout-booth-' . $booth->id;
                $collapseId = 'checkoutSummaryCollapse_' . $booth->id;
            @endphp

            <section class="cart-booth-card" data-cart-booth-card="{{ $booth->id }}" data-booth-delivery-fee="{{ $boothDeliveryFee }}">
                <!-- Header Warung -->
                <div class="cart-booth-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <h2 class="h5 fw-bold mb-0">
                                <a href="{{ route('booths.show', $booth->slug) }}" class="text-decoration-none text-reset">
                                    {{ $booth->name }}
                                </a>
                            </h2>
                            @if ($booth->is_open)
                                <span class="badge bg-success">Buka</span>
                            @else
                                <span class="badge bg-secondary">Tutup</span>
                            @endif
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle tabular-nums">
                                Tarif Delivery: {{ $boothDeliveryFee > 0 ? 'Rp ' . number_format($boothDeliveryFee, 0, ',', '.') : 'Gratis Ongkir' }}
                            </span>
                        </div>
                        <div class="small text-muted-coop mt-1">
                            Lokasi: {{ $booth->location ?: 'Area Koperasi UNSADA' }} &middot;
                            <a href="{{ route('booths.show', $booth->slug) }}" class="text-decoration-none fw-semibold">
                                Tambah menu lain dari warung ini
                            </a>
                        </div>
                    </div>

                    <div class="form-check mb-0">
                        <input
                            class="form-check-input cart-select-all"
                            type="checkbox"
                            id="select-all-{{ $booth->id }}"
                            data-booth-target="{{ $booth->id }}"
                            checked
                        >
                        <label class="form-check-label small fw-semibold" for="select-all-{{ $booth->id }}">
                            Pilih Semua Item Warung Ini
                        </label>
                    </div>
                </div>

                <!-- Daftar Item Produk (Lebar Penuh agar Rapi & Tidak Terpotong) -->
                <div class="cart-booth-items">
                    <div class="d-flex flex-column gap-3">
                        @foreach ($items as $cartItem)
                            @php
                                $product = $cartItem->product;
                                $isOrderable = $booth->is_open && $product->is_available && $product->stock >= $cartItem->quantity && $product->stock > 0;
                                $itemSubtotal = $cartItem->subtotal();
                            @endphp

                            <div class="cart-item-row">
                                <!-- Checkbox Pilah Produk untuk Checkout -->
                                <div class="form-check mb-0 flex-shrink-0">
                                    <input
                                        type="checkbox"
                                        name="cart_item_ids[]"
                                        value="{{ $cartItem->id }}"
                                        form="{{ $formId }}"
                                        id="cart-item-{{ $cartItem->id }}"
                                        class="form-check-input cart-item-checkbox"
                                        data-booth-id="{{ $booth->id }}"
                                        data-item-subtotal="{{ $itemSubtotal }}"
                                        data-item-qty="{{ $cartItem->quantity }}"
                                        {{ $isOrderable ? 'checked' : 'disabled' }}
                                    >
                                    <label class="visually-hidden" for="cart-item-{{ $cartItem->id }}">
                                        Pilih {{ $product->name }} untuk dibeli
                                    </label>
                                </div>

                                <!-- Foto Produk -->
                                <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none flex-shrink-0">
                                    @if ($product->photoUrl())
                                        <img
                                            src="{{ $product->photoUrl() }}"
                                            alt="Foto {{ $product->name }}"
                                            class="cart-item-thumb"
                                        >
                                    @else
                                        <div class="cart-item-thumb-fallback" aria-hidden="true">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="3" width="18" height="18" rx="3"/>
                                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                                <polyline points="21 15 16 10 5 21"/>
                                            </svg>
                                        </div>
                                    @endif
                                </a>

                                <!-- Informasi Produk -->
                                <div class="cart-item-info">
                                    <div class="cart-item-title">
                                        <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-reset">
                                            {{ $product->name }}
                                        </a>
                                    </div>
                                    <div class="small text-muted-coop tabular-nums mt-1">
                                        {{ $product->category->name ?? 'Menu UMKM' }} &middot;
                                        Rp {{ number_format((float) $product->price, 0, ',', '.') }} / porsi &middot;
                                        Stok: <strong>{{ $product->stock }}</strong>
                                    </div>
                                    @if (! $isOrderable)
                                        <div class="small text-danger fw-semibold mt-1">
                                            Produk sedang tidak tersedia, stok kurang, atau warung sedang tutup.
                                        </div>
                                    @endif
                                </div>

                                <!-- Kontrol Ubah Jumlah, Hapus, & Subtotal -->
                                <div class="cart-item-controls">
                                    <div class="d-flex align-items-center gap-2">
                                        <form action="{{ route('pembeli.cart.update', $cartItem) }}" method="POST" class="d-inline-flex align-items-center gap-1 m-0">
                                            @csrf
                                            @method('PATCH')
                                            <input
                                                type="number"
                                                name="quantity"
                                                value="{{ $cartItem->quantity }}"
                                                min="1"
                                                max="{{ max(1, $product->stock) }}"
                                                class="form-control form-control-sm text-center tabular-nums"
                                                style="width: 68px;"
                                                aria-label="Jumlah {{ $product->name }}"
                                            >
                                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                                Ubah
                                            </button>
                                        </form>

                                        <form action="{{ route('pembeli.cart.destroy', $cartItem) }}" method="POST" class="d-inline m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $product->name }} dari keranjang">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>

                                    <div class="cart-item-subtotal">
                                        <div class="small text-muted-coop">Subtotal</div>
                                        <div class="fw-bold text-success tabular-nums">
                                            Rp {{ number_format($itemSubtotal, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Panel Ringkasan Checkout Expandable (Bisa Dibuka-Tutup Turun-Naik) -->
                <form id="{{ $formId }}" action="{{ route('pembeli.cart.checkout') }}" method="POST" class="cart-checkout-drawer m-0">
                    @csrf
                    <input type="hidden" name="booth_id" value="{{ $booth->id }}">

                    <!-- Bar Ringkas yang Selalu Terlihat + Tombol Expand Turun/Naik -->
                    <div class="cart-checkout-bar">
                        <button
                            type="button"
                            class="cart-expand-toggle"
                            data-bs-toggle="collapse"
                            data-bs-target="#{{ $collapseId }}"
                            aria-expanded="false"
                            aria-controls="{{ $collapseId }}"
                            data-checkout-expand-btn="{{ $booth->id }}"
                        >
                            <span class="cart-expand-chevron" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"/>
                                </svg>
                            </span>
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="fw-bold small">Ringkasan Checkout Warung</span>
                                    <span class="cart-method-chip" data-selected-method-label="{{ $booth->id }}">
                                        QRIS / Transfer &middot; Ambil di Tempat
                                    </span>
                                </div>
                                <div class="small text-muted-coop" data-expand-hint="{{ $booth->id }}" style="font-size: 0.74rem;">
                                    Klik untuk pilih metode pembayaran & tambah catatan
                                </div>
                            </div>
                        </button>

                        <div class="d-flex flex-wrap align-items-center gap-3 ms-auto">
                            <div class="text-end tabular-nums">
                                <div class="small text-muted-coop" style="font-size: 0.74rem;">
                                    Estimasi Total (<span data-selected-qty="{{ $booth->id }}">0</span> porsi)
                                </div>
                                <div class="h5 fw-bold text-success mb-0" data-selected-total="{{ $booth->id }}">
                                    Rp 0
                                </div>
                            </div>

                            <button
                                type="submit"
                                class="btn btn-coop-amber px-4 justify-content-center"
                                data-checkout-submit="{{ $booth->id }}"
                                {{ ! $booth->is_open ? 'disabled' : '' }}
                            >
                                Lanjut ke Pembayaran
                            </button>
                        </div>
                    </div>

                    <!-- Isi Ringkasan Checkout yang Mengembang Turun / Naik -->
                    <div class="collapse" id="{{ $collapseId }}" data-checkout-collapse="{{ $booth->id }}">
                        <div class="cart-checkout-body">
                            <div class="mb-3">
                                @include('partials.payment-method-selector', [
                                    'idPrefix' => 'cartPay_' . $booth->id,
                                    'name' => 'payment_method',
                                    'deliveryName' => 'delivery_method',
                                    'booth' => $booth,
                                    'selected' => \App\Models\Order::PAYMENT_TRANSFER,
                                    'selectedDelivery' => \App\Models\Order::DELIVERY_PICKUP,
                                    'layout' => 'grid',
                                    'inputClass' => 'cart-payment-radio',
                                    'deliveryInputClass' => 'cart-delivery-radio',
                                ])
                            </div>

                            <div class="row g-3 align-items-stretch">
                                <div class="col-lg-7">
                                    <label for="notes_{{ $booth->id }}" class="form-label fw-semibold small mb-1">
                                        Catatan / Lokasi Antar (Opsional)
                                    </label>
                                    <textarea
                                        id="notes_{{ $booth->id }}"
                                        name="notes"
                                        rows="3"
                                        class="form-control form-control-sm"
                                        placeholder="Contoh: Sambal dipisah, atau tulis gedung/ruang untuk Delivery..."
                                    ></textarea>
                                </div>

                                <div class="col-lg-5">
                                    <div class="cart-summary-breakdown h-100 d-flex flex-column justify-content-between small tabular-nums">
                                        <div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted-coop">Item Dipilih (<span data-selected-qty="{{ $booth->id }}">0</span> porsi)</span>
                                                <strong data-selected-subtotal="{{ $booth->id }}">Rp 0</strong>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted-coop">Biaya Delivery</span>
                                                <strong data-selected-delivery="{{ $booth->id }}">Rp 0</strong>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-1">
                                            <span class="fw-bold">Estimasi Total</span>
                                            <span class="h5 fw-bold text-success mb-0" data-selected-total="{{ $booth->id }}">Rp 0</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </section>
        @endforeach
    </div>
@endif
@endsection

@push('scripts')
<script>
    (function () {
        function formatRupiah(amount) {
            return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
        }

        function formatMethodLabel(methodValue, deliveryValue) {
            var payText = methodValue === 'Tunai di Booth' ? 'Bayar Tunai' : 'QRIS / Transfer';
            var delText = deliveryValue === 'delivery' ? 'Delivery' : 'Ambil di Tempat';
            return payText + ' \u00B7 ' + delText;
        }

        function recalcBooth(boothId) {
            var card = document.querySelector('[data-cart-booth-card="' + boothId + '"]');
            if (!card) return;

            var deliveryRate = parseFloat(card.getAttribute('data-booth-delivery-fee') || '0');
            var checkboxes = Array.prototype.slice.call(card.querySelectorAll('.cart-item-checkbox'));
            var checkedPayRadio = card.querySelector('.cart-payment-radio:checked');
            var checkedDelRadio = card.querySelector('.cart-delivery-radio:checked');
            var submitBtn = card.querySelector('[data-checkout-submit="' + boothId + '"]');
            var selectAll = card.querySelector('.cart-select-all');

            var selectedQty = 0;
            var selectedSubtotal = 0;
            var checkedCount = 0;
            var enabledCount = 0;

            checkboxes.forEach(function (cb) {
                if (!cb.disabled) {
                    enabledCount += 1;
                }
                if (cb.checked && !cb.disabled) {
                    checkedCount += 1;
                    selectedQty += parseInt(cb.getAttribute('data-item-qty') || '0', 10);
                    selectedSubtotal += parseFloat(cb.getAttribute('data-item-subtotal') || '0');
                }
            });

            var methodVal = checkedPayRadio ? checkedPayRadio.value : 'Transfer Manual';
            var deliveryVal = checkedDelRadio ? checkedDelRadio.value : 'pickup';
            var isDelivery = deliveryVal === 'delivery';
            var deliveryFee = checkedCount > 0 && isDelivery ? deliveryRate : 0;
            var grandTotal = selectedSubtotal + deliveryFee;

            card.querySelectorAll('[data-selected-qty="' + boothId + '"]').forEach(function (el) {
                el.textContent = String(selectedQty);
            });
            card.querySelectorAll('[data-selected-subtotal="' + boothId + '"]').forEach(function (el) {
                el.textContent = formatRupiah(selectedSubtotal);
            });
            card.querySelectorAll('[data-selected-delivery="' + boothId + '"]').forEach(function (el) {
                el.textContent = formatRupiah(deliveryFee);
            });
            card.querySelectorAll('[data-selected-total="' + boothId + '"]').forEach(function (el) {
                el.textContent = formatRupiah(grandTotal);
            });
            card.querySelectorAll('[data-selected-method-label="' + boothId + '"]').forEach(function (el) {
                el.textContent = formatMethodLabel(methodVal, deliveryVal);
            });

            if (selectAll) {
                selectAll.checked = enabledCount > 0 && checkedCount === enabledCount;
            }

            if (submitBtn) {
                submitBtn.disabled = checkedCount === 0;
            }
        }

        var boothCards = Array.prototype.slice.call(document.querySelectorAll('[data-cart-booth-card]'));
        boothCards.forEach(function (card) {
            var boothId = card.getAttribute('data-cart-booth-card');
            recalcBooth(boothId);

            var selectAll = card.querySelector('.cart-select-all');
            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    var checkboxes = card.querySelectorAll('.cart-item-checkbox');
                    checkboxes.forEach(function (cb) {
                        if (!cb.disabled) {
                            cb.checked = selectAll.checked;
                        }
                    });
                    recalcBooth(boothId);
                });
            }

            card.querySelectorAll('.cart-item-checkbox').forEach(function (cb) {
                cb.addEventListener('change', function () {
                    recalcBooth(boothId);
                });
            });

            card.querySelectorAll('.cart-payment-radio, .cart-delivery-radio').forEach(function (radio) {
                radio.addEventListener('change', function () {
                    recalcBooth(boothId);
                });
            });

            // Perbarui teks petunjuk tombol expand saat ringkasan dibuka / ditutup
            var collapseEl = card.querySelector('[data-checkout-collapse="' + boothId + '"]');
            var hintEl = card.querySelector('[data-expand-hint="' + boothId + '"]');
            if (collapseEl && hintEl) {
                collapseEl.addEventListener('show.bs.collapse', function () {
                    hintEl.textContent = 'Klik untuk menyembunyikan detail pembayaran & catatan';
                });
                collapseEl.addEventListener('hide.bs.collapse', function () {
                    hintEl.textContent = 'Klik untuk pilih metode pembayaran & tambah catatan';
                });
            }
        });
    })();
</script>
@endpush
