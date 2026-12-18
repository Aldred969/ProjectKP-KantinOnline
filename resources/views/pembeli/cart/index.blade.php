@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@push('styles')
<style>
    .checkout-stepper {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
        margin-bottom: 1.75rem;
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

    .cart-item-row {
        padding: 0.9rem;
        border-radius: 10px;
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
    }

    .cart-item-thumb {
        width: 64px;
        height: 64px;
        border-radius: 9px;
        object-fit: cover;
        flex-shrink: 0;
        border: 1px solid var(--coop-border);
    }

    .cart-item-thumb-fallback {
        width: 64px;
        height: 64px;
        border-radius: 9px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: var(--coop-card-bg);
        border: 1px solid var(--coop-border);
        color: var(--coop-text-muted);
    }

    @media (max-width: 767.98px) {
        .checkout-stepper {
            grid-template-columns: 1fr;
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
            Pilih dan atur jumlah produk yang ingin dibeli pada tiap warung, lalu klik <strong>Lanjut ke Pembayaran</strong>. Satu transaksi checkout berlaku untuk satu warung.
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
            @endphp

            <section class="card card-coop shadow-sm p-4" data-cart-booth-card="{{ $booth->id }}" data-booth-delivery-fee="{{ $boothDeliveryFee }}">
                <!-- Header Warung -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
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
                            Lokasi: {{ $booth->location ?: 'Area Koperasi UNSADA' }} •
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

                <div class="row g-4 align-items-start">
                    <!-- Daftar Item Produk di Keranjang untuk Warung Ini -->
                    <div class="col-lg-8">
                        <div class="d-flex flex-column gap-3">
                            @foreach ($items as $cartItem)
                                @php
                                    $product = $cartItem->product;
                                    $isOrderable = $booth->is_open && $product->is_available && $product->stock >= $cartItem->quantity && $product->stock > 0;
                                    $itemSubtotal = $cartItem->subtotal();
                                @endphp

                                <div class="cart-item-row">
                                    <div class="d-flex flex-wrap align-items-center gap-3">
                                        <!-- Checkbox Pilah Produk untuk Checkout -->
                                        <div class="form-check mb-0">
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
                                        <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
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
                                        <div class="flex-grow-1 min-w-0">
                                            <div class="fw-bold">
                                                <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-reset">
                                                    {{ $product->name }}
                                                </a>
                                            </div>
                                            <div class="small text-muted-coop tabular-nums">
                                                {{ $product->category->name ?? 'Menu UMKM' }} •
                                                Rp {{ number_format((float) $product->price, 0, ',', '.') }} / porsi •
                                                Stok: <strong>{{ $product->stock }}</strong>
                                            </div>
                                            @if (! $isOrderable)
                                                <div class="small text-danger fw-semibold mt-1">
                                                    Produk sedang tidak tersedia, stok kurang, atau warung sedang tutup.
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Kontrol Ubah Jumlah & Hapus -->
                                        <div class="d-flex flex-wrap align-items-center gap-2 ms-auto">
                                            <form action="{{ route('pembeli.cart.update', $cartItem) }}" method="POST" class="d-inline-flex align-items-center gap-1">
                                                @csrf
                                                @method('PATCH')
                                                <input
                                                    type="number"
                                                    name="quantity"
                                                    value="{{ $cartItem->quantity }}"
                                                    min="1"
                                                    max="{{ max(1, $product->stock) }}"
                                                    class="form-control form-control-sm text-center tabular-nums"
                                                    style="width: 74px;"
                                                    aria-label="Jumlah {{ $product->name }}"
                                                >
                                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                                    Ubah
                                                </button>
                                            </form>

                                            <form action="{{ route('pembeli.cart.destroy', $cartItem) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $product->name }} dari keranjang">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>

                                        <div class="text-end ms-md-2" style="min-width: 105px;">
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

                    <!-- Panel Ringkasan & Lanjut ke Pembayaran untuk Warung Ini -->
                    <div class="col-lg-4">
                        <form id="{{ $formId }}" action="{{ route('pembeli.cart.checkout') }}" method="POST" class="p-3 rounded border bg-body-tertiary">
                            @csrf
                            <input type="hidden" name="booth_id" value="{{ $booth->id }}">

                            <h3 class="h6 fw-bold mb-3">Ringkasan Checkout Warung</h3>

                            <div class="mb-3">
                                <label for="payment_method_{{ $booth->id }}" class="form-label fw-semibold small">
                                    Metode Pembayaran & Pengambilan
                                </label>
                                <select
                                    id="payment_method_{{ $booth->id }}"
                                    name="payment_method"
                                    class="form-select form-select-sm cart-payment-select"
                                    data-booth-id="{{ $booth->id }}"
                                    required
                                >
                                    <option value="Transfer Manual">Transfer / QRIS Warung (Ambil di Warung)</option>
                                    <option value="Tunai di Booth">Tunai di Warung (Ambil di Warung)</option>
                                    <option value="Delivery / Diantarkan">
                                        Delivery / Diantarkan ({{ $boothDeliveryFee > 0 ? '+Rp ' . number_format($boothDeliveryFee, 0, ',', '.') : 'Gratis Ongkir' }})
                                    </option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="notes_{{ $booth->id }}" class="form-label fw-semibold small">
                                    Catatan / Lokasi Antar (Opsional)
                                </label>
                                <textarea
                                    id="notes_{{ $booth->id }}"
                                    name="notes"
                                    rows="2"
                                    class="form-control form-control-sm"
                                    placeholder="Contoh: Sambal dipisah, atau tulis gedung/ruang untuk Delivery..."
                                ></textarea>
                            </div>

                            <div class="border-top pt-3 mb-3 small tabular-nums">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted-coop">Item Dipilih (<span data-selected-qty="{{ $booth->id }}">0</span> porsi)</span>
                                    <strong data-selected-subtotal="{{ $booth->id }}">Rp 0</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted-coop">Biaya Delivery</span>
                                    <strong data-selected-delivery="{{ $booth->id }}">Rp 0</strong>
                                </div>
                                <div class="d-flex justify-content-between align-items-center border-top pt-2">
                                    <span class="fw-bold">Estimasi Total</span>
                                    <span class="h5 fw-bold text-success mb-0" data-selected-total="{{ $booth->id }}">Rp 0</span>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button
                                    type="submit"
                                    class="btn btn-coop-amber justify-content-center"
                                    data-checkout-submit="{{ $booth->id }}"
                                    {{ ! $booth->is_open ? 'disabled' : '' }}
                                >
                                    Lanjut ke Pembayaran
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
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

        function recalcBooth(boothId) {
            var card = document.querySelector('[data-cart-booth-card="' + boothId + '"]');
            if (!card) return;

            var deliveryRate = parseFloat(card.getAttribute('data-booth-delivery-fee') || '0');
            var checkboxes = Array.prototype.slice.call(card.querySelectorAll('.cart-item-checkbox'));
            var paymentSelect = card.querySelector('.cart-payment-select');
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

            var isDelivery = paymentSelect && paymentSelect.value === 'Delivery / Diantarkan';
            var deliveryFee = checkedCount > 0 && isDelivery ? deliveryRate : 0;
            var grandTotal = selectedSubtotal + deliveryFee;

            var qtyEl = card.querySelector('[data-selected-qty="' + boothId + '"]');
            var subEl = card.querySelector('[data-selected-subtotal="' + boothId + '"]');
            var delEl = card.querySelector('[data-selected-delivery="' + boothId + '"]');
            var totEl = card.querySelector('[data-selected-total="' + boothId + '"]');

            if (qtyEl) qtyEl.textContent = String(selectedQty);
            if (subEl) subEl.textContent = formatRupiah(selectedSubtotal);
            if (delEl) delEl.textContent = formatRupiah(deliveryFee);
            if (totEl) totEl.textContent = formatRupiah(grandTotal);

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

            var paymentSelect = card.querySelector('.cart-payment-select');
            if (paymentSelect) {
                paymentSelect.addEventListener('change', function () {
                    recalcBooth(boothId);
                });
            }
        });
    })();
</script>
@endpush
