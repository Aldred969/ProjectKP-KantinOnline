@php
    $selectorId = $idPrefix ?? 'payOpt';
    $inputName = $name ?? 'payment_method';
    $deliveryInputName = $deliveryName ?? 'delivery_method';
    $layoutMode = $layout ?? 'grid'; // 'grid' (2 kolom sejajar) atau 'stack' (vertikal)
    $deliveryFee = $booth->deliveryFeeAmount();
    $allowsCash = $booth->allowsCashOnSite();

    [$defaultPayment, $defaultDelivery] = \App\Models\Order::normalizePaymentAndDelivery(
        (string) ($selected ?? \App\Models\Order::PAYMENT_TRANSFER),
        $selectedDelivery ?? null
    );

    if ($defaultPayment === \App\Models\Order::PAYMENT_TUNAI && ! $allowsCash) {
        $defaultPayment = \App\Models\Order::PAYMENT_TRANSFER;
    }

    $radioExtraClass = $inputClass ?? 'coop-payment-radio';
    $deliveryExtraClass = $deliveryInputClass ?? 'coop-delivery-radio';
    $boothIdAttr = $booth->id;
    $gridClass = $layoutMode === 'stack' ? 'coop-payment-stack' : 'coop-payment-grid-2';

    // Pesan petunjuk awal sesuai kombinasi pembayaran & pengambilan
    if ($defaultPayment === \App\Models\Order::PAYMENT_TUNAI && $defaultDelivery === \App\Models\Order::DELIVERY_DIANTARKAN) {
        $initialHintTone = 'is-amber';
        $initialHintBadge = 'Foto Bukti Diri (Selfie)';
        $initialHintText = 'Pesanan Bayar Tunai + Delivery tidak memakai bukti bayar, melainkan foto bukti diri penerima (foto selfie) agar pengantar mudah memverifikasi.';
    } elseif ($defaultPayment === \App\Models\Order::PAYMENT_TUNAI) {
        $initialHintTone = 'is-green';
        $initialHintBadge = 'Tanpa Bukti Bayar';
        $initialHintText = 'Bayar tunai langsung di kasir warung saat pesanan sudah siap diambil.';
    } elseif ($defaultDelivery === \App\Models\Order::DELIVERY_DIANTARKAN) {
        $initialHintTone = 'is-navy';
        $initialHintBadge = 'Bukti Transfer / QRIS';
        $initialHintText = 'Unggah screenshot bukti transfer/QRIS sesuai total termasuk ongkir, lalu tulis ruang antar di catatan.';
    } else {
        $initialHintTone = 'is-navy';
        $initialHintBadge = 'Bukti Transfer / QRIS';
        $initialHintText = 'Unggah screenshot bukti transfer/QRIS pada tahap konfirmasi, lalu ambil pesanan di warung saat siap.';
    }
@endphp

<div class="coop-pay-flow" data-payment-delivery-selector="{{ $selectorId }}" data-booth-id="{{ $boothIdAttr }}">
    <!-- Langkah A: Pilihan Metode Pembayaran -->
    <div class="coop-pay-step">
        <div class="coop-pay-step-head">
            <span class="coop-pay-step-num" aria-hidden="true">A</span>
            <span class="coop-pay-step-label">Pilih Metode Pembayaran</span>
        </div>

        <div class="coop-payment-group {{ $gridClass }}" role="radiogroup" aria-label="Pilih metode pembayaran">
            <!-- Opsi A1: QRIS / Transfer -->
            <div class="coop-payment-option">
                <input
                    type="radio"
                    id="{{ $selectorId }}_transfer"
                    name="{{ $inputName }}"
                    value="{{ \App\Models\Order::PAYMENT_TRANSFER }}"
                    class="visually-hidden coop-payment-input {{ $radioExtraClass }}"
                    data-booth-id="{{ $boothIdAttr }}"
                    data-pay-role="payment"
                    {{ $defaultPayment === \App\Models\Order::PAYMENT_TRANSFER ? 'checked' : '' }}
                    required
                >
                <label for="{{ $selectorId }}_transfer" class="coop-payment-card">
                    <span class="coop-pay-icon is-navy" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <line x1="2" y1="10" x2="22" y2="10"/>
                        </svg>
                    </span>
                    <span class="coop-pay-body">
                        <span class="coop-pay-top">
                            <span class="coop-pay-title">QRIS / Transfer</span>
                            <span class="coop-pay-fee is-navy">Non-Tunai</span>
                        </span>
                        <span class="coop-pay-desc">Bayar via QRIS atau rekening warung, lalu unggah bukti transfer.</span>
                    </span>
                    <span class="coop-pay-check" aria-hidden="true">&#10003;</span>
                </label>
            </div>

            <!-- Opsi A2: Bayar Tunai -->
            <div class="coop-payment-option">
                <input
                    type="radio"
                    id="{{ $selectorId }}_tunai"
                    name="{{ $inputName }}"
                    value="{{ \App\Models\Order::PAYMENT_TUNAI }}"
                    class="visually-hidden coop-payment-input {{ $radioExtraClass }}"
                    data-booth-id="{{ $boothIdAttr }}"
                    data-pay-role="payment"
                    {{ $allowsCash && $defaultPayment === \App\Models\Order::PAYMENT_TUNAI ? 'checked' : '' }}
                    {{ ! $allowsCash ? 'disabled' : '' }}
                >
                <label
                    for="{{ $selectorId }}_tunai"
                    class="coop-payment-card {{ ! $allowsCash ? 'is-disabled' : '' }}"
                    @if (! $allowsCash) aria-disabled="true" @endif
                >
                    <span class="coop-pay-icon {{ $allowsCash ? 'is-green' : 'is-muted' }}" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="6" width="20" height="12" rx="2"/>
                            <circle cx="12" cy="12" r="2.5"/>
                            <path d="M6 12h.01M18 12h.01"/>
                        </svg>
                    </span>
                    <span class="coop-pay-body">
                        <span class="coop-pay-top">
                            <span class="coop-pay-title">Bayar Tunai</span>
                            @if ($allowsCash)
                                <span class="coop-pay-fee is-free">Tunai</span>
                            @else
                                <span class="coop-pay-fee is-disabled">Nonaktif</span>
                            @endif
                        </span>
                        <span class="coop-pay-desc">
                            @if ($allowsCash)
                                Bayar uang tunai langsung saat mengambil di warung atau saat diantar.
                            @else
                                Pilihan bayar tunai sedang dinonaktifkan oleh penjual warung ini.
                            @endif
                        </span>
                    </span>
                    <span class="coop-pay-check" aria-hidden="true">
                        @if ($allowsCash)
                            &#10003;
                        @else
                            &times;
                        @endif
                    </span>
                </label>
            </div>
        </div>
    </div>

    <!-- Langkah B: Pilihan Pengambilan / Pengantaran -->
    <div class="coop-pay-step">
        <div class="coop-pay-step-head">
            <span class="coop-pay-step-num" aria-hidden="true">B</span>
            <span class="coop-pay-step-label">Pilih Cara Pengambilan Pesanan</span>
        </div>

        <div class="coop-payment-group {{ $gridClass }}" role="radiogroup" aria-label="Pilih cara pengambilan pesanan">
            <!-- Opsi B1: Ambil di Tempat -->
            <div class="coop-payment-option">
                <input
                    type="radio"
                    id="{{ $selectorId }}_pickup"
                    name="{{ $deliveryInputName }}"
                    value="{{ \App\Models\Order::DELIVERY_PICKUP }}"
                    class="visually-hidden coop-payment-input {{ $deliveryExtraClass }}"
                    data-booth-id="{{ $boothIdAttr }}"
                    data-delivery-fee="0"
                    data-pay-role="delivery"
                    {{ $defaultDelivery === \App\Models\Order::DELIVERY_PICKUP ? 'checked' : '' }}
                    required
                >
                <label for="{{ $selectorId }}_pickup" class="coop-payment-card">
                    <span class="coop-pay-icon is-green" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                    </span>
                    <span class="coop-pay-body">
                        <span class="coop-pay-top">
                            <span class="coop-pay-title">Ambil di Tempat</span>
                            <span class="coop-pay-fee is-free">Rp 0</span>
                        </span>
                        <span class="coop-pay-desc">Ambil pesanan langsung di warung saat status sudah Siap.</span>
                    </span>
                    <span class="coop-pay-check" aria-hidden="true">&#10003;</span>
                </label>
            </div>

            <!-- Opsi B2: Delivery / Diantarkan -->
            <div class="coop-payment-option">
                <input
                    type="radio"
                    id="{{ $selectorId }}_delivery"
                    name="{{ $deliveryInputName }}"
                    value="{{ \App\Models\Order::DELIVERY_DIANTARKAN }}"
                    class="visually-hidden coop-payment-input {{ $deliveryExtraClass }}"
                    data-booth-id="{{ $boothIdAttr }}"
                    data-delivery-fee="{{ $deliveryFee }}"
                    data-pay-role="delivery"
                    {{ $defaultDelivery === \App\Models\Order::DELIVERY_DIANTARKAN ? 'checked' : '' }}
                >
                <label for="{{ $selectorId }}_delivery" class="coop-payment-card">
                    <span class="coop-pay-icon is-amber" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="1" y="3" width="15" height="13" rx="2"/>
                            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                            <circle cx="5.5" cy="18.5" r="2.5"/>
                            <circle cx="18.5" cy="18.5" r="2.5"/>
                        </svg>
                    </span>
                    <span class="coop-pay-body">
                        <span class="coop-pay-top">
                            <span class="coop-pay-title">Delivery / Diantarkan</span>
                            <span class="coop-pay-fee {{ $deliveryFee > 0 ? 'is-amber' : 'is-free' }} tabular-nums">
                                {{ $deliveryFee > 0 ? '+Rp ' . number_format($deliveryFee, 0, ',', '.') : 'Gratis' }}
                            </span>
                        </span>
                        <span class="coop-pay-desc">Pesanan diantar ke lokasi kampus Anda (cantumkan ruang di catatan).</span>
                    </span>
                    <span class="coop-pay-check" aria-hidden="true">&#10003;</span>
                </label>
            </div>
        </div>
    </div>

    <!-- Petunjuk Otomatis Sesuai Kombinasi Pilihan -->
    <div class="coop-pay-combo-hint {{ $initialHintTone }}" data-selector-hint role="status" aria-live="polite">
        <span class="coop-pay-combo-badge" data-selector-hint-badge>{{ $initialHintBadge }}</span>
        <span class="coop-pay-combo-text" data-selector-hint-text>{{ $initialHintText }}</span>
    </div>
</div>

@once
@push('styles')
<style>
    .coop-pay-flow {
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
    }

    .coop-pay-step-head {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        margin-bottom: 0.5rem;
    }

    .coop-pay-step-num {
        width: 22px;
        height: 22px;
        border-radius: 6px;
        background-color: var(--coop-navy);
        color: #FFFFFF;
        font-size: 0.72rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .coop-pay-step-label {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--coop-text-main);
    }

    .coop-payment-stack {
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
    }

    .coop-payment-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.7rem;
    }

    @media (max-width: 767.98px) {
        .coop-payment-grid-2 {
            grid-template-columns: 1fr;
        }
    }

    .coop-payment-card {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.8rem 0.9rem;
        min-height: 68px;
        height: 100%;
        border-radius: 11px;
        border: 1.5px solid var(--coop-border);
        background-color: var(--coop-card-bg);
        cursor: pointer;
        transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
    }

    .coop-payment-card:hover:not(.is-disabled) {
        border-color: var(--coop-navy);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
    }

    .coop-payment-input:focus-visible + .coop-payment-card {
        outline: 3px solid #D97706;
        outline-offset: 2px;
    }

    .coop-payment-input:checked + .coop-payment-card {
        border-color: var(--coop-navy);
        background-color: var(--coop-amber-bg);
        box-shadow: 0 6px 16px rgba(27, 54, 93, 0.14);
    }

    .coop-payment-card.is-disabled {
        opacity: 0.62;
        cursor: not-allowed;
        background-color: var(--coop-surface);
        border-style: dashed;
    }

    .coop-pay-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .coop-pay-icon.is-navy {
        background-color: rgba(27, 54, 93, 0.12);
        color: var(--coop-navy);
    }

    [data-bs-theme="dark"] .coop-pay-icon.is-navy {
        background-color: rgba(147, 197, 253, 0.16);
        color: #93C5FD;
    }

    .coop-pay-icon.is-amber {
        background-color: rgba(217, 119, 6, 0.16);
        color: #B45309;
    }

    [data-bs-theme="dark"] .coop-pay-icon.is-amber {
        color: #FBBF24;
    }

    .coop-pay-icon.is-green {
        background-color: rgba(21, 115, 71, 0.14);
        color: #157347;
    }

    [data-bs-theme="dark"] .coop-pay-icon.is-green {
        color: #4ADE80;
    }

    .coop-pay-icon.is-muted {
        background-color: rgba(100, 116, 139, 0.15);
        color: #64748B;
    }

    .coop-pay-body {
        flex: 1 1 auto;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 0.2rem;
    }

    .coop-pay-top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.35rem;
    }

    .coop-pay-title {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--coop-text-main);
        line-height: 1.25;
    }

    .coop-pay-fee {
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.14rem 0.48rem;
        border-radius: 6px;
        white-space: nowrap;
    }

    .coop-pay-fee.is-navy {
        background-color: rgba(27, 54, 93, 0.12);
        color: var(--coop-navy);
    }

    [data-bs-theme="dark"] .coop-pay-fee.is-navy {
        background-color: rgba(147, 197, 253, 0.18);
        color: #93C5FD;
    }

    .coop-pay-fee.is-free {
        background-color: rgba(21, 115, 71, 0.14);
        color: #157347;
    }

    [data-bs-theme="dark"] .coop-pay-fee.is-free {
        color: #4ADE80;
    }

    .coop-pay-fee.is-amber {
        background-color: rgba(217, 119, 6, 0.18);
        color: #B45309;
    }

    [data-bs-theme="dark"] .coop-pay-fee.is-amber {
        color: #FBBF24;
    }

    .coop-pay-fee.is-disabled {
        background-color: rgba(100, 116, 139, 0.18);
        color: var(--coop-text-muted);
    }

    .coop-pay-desc {
        font-size: 0.75rem;
        color: var(--coop-text-muted);
        line-height: 1.38;
    }

    .coop-pay-check {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        border: 1.5px solid var(--coop-border);
        background-color: var(--coop-card-bg);
        color: transparent;
        font-size: 0.76rem;
        font-weight: 800;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: 2px;
        transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease;
    }

    .coop-payment-input:checked + .coop-payment-card .coop-pay-check {
        background-color: var(--coop-navy);
        border-color: var(--coop-navy);
        color: #FFFFFF;
    }

    .coop-payment-card.is-disabled .coop-pay-check {
        border-style: dashed;
        color: var(--coop-text-muted);
        background-color: transparent;
    }

    .coop-pay-combo-hint {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
        padding: 0.65rem 0.85rem;
        border-radius: 10px;
        border: 1px solid var(--coop-border);
        font-size: 0.77rem;
        line-height: 1.4;
    }

    .coop-pay-combo-hint.is-navy {
        background-color: rgba(27, 54, 93, 0.06);
        border-color: rgba(27, 54, 93, 0.22);
    }

    [data-bs-theme="dark"] .coop-pay-combo-hint.is-navy {
        background-color: rgba(147, 197, 253, 0.1);
        border-color: rgba(147, 197, 253, 0.24);
    }

    .coop-pay-combo-hint.is-green {
        background-color: rgba(21, 115, 71, 0.08);
        border-color: rgba(21, 115, 71, 0.25);
    }

    .coop-pay-combo-hint.is-amber {
        background-color: var(--coop-amber-bg);
        border-color: rgba(217, 119, 6, 0.35);
    }

    .coop-pay-combo-badge {
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.16rem 0.5rem;
        border-radius: 6px;
        white-space: nowrap;
        background-color: var(--coop-navy);
        color: #FFFFFF;
    }

    .coop-pay-combo-hint.is-green .coop-pay-combo-badge {
        background-color: #157347;
    }

    .coop-pay-combo-hint.is-amber .coop-pay-combo-badge {
        background-color: #B45309;
    }

    .coop-pay-combo-text {
        color: var(--coop-text-main);
        flex: 1 1 220px;
    }
</style>
@endpush

@push('scripts')
<script>
    (function () {
        document.querySelectorAll('[data-payment-delivery-selector]').forEach(function (container) {
            var hintWrap = container.querySelector('[data-selector-hint]');
            var hintBadge = container.querySelector('[data-selector-hint-badge]');
            var hintText = container.querySelector('[data-selector-hint-text]');

            function refreshHint() {
                var payEl = container.querySelector('input[data-pay-role="payment"]:checked');
                var delEl = container.querySelector('input[data-pay-role="delivery"]:checked');
                if (!payEl || !delEl || !hintWrap) return;

                var isCash = payEl.value === 'Tunai di Booth';
                var isDelivery = delEl.value === 'delivery';

                hintWrap.classList.remove('is-navy', 'is-green', 'is-amber');

                if (isCash && isDelivery) {
                    hintWrap.classList.add('is-amber');
                    if (hintBadge) hintBadge.textContent = 'Foto Bukti Diri (Selfie)';
                    if (hintText) hintText.textContent = 'Pesanan Bayar Tunai + Delivery tidak memakai bukti bayar, melainkan foto bukti diri penerima (foto selfie) agar pengantar mudah memverifikasi.';
                } else if (isCash) {
                    hintWrap.classList.add('is-green');
                    if (hintBadge) hintBadge.textContent = 'Tanpa Bukti Bayar';
                    if (hintText) hintText.textContent = 'Bayar tunai langsung di kasir warung saat pesanan sudah siap diambil.';
                } else if (isDelivery) {
                    hintWrap.classList.add('is-navy');
                    if (hintBadge) hintBadge.textContent = 'Bukti Transfer / QRIS';
                    if (hintText) hintText.textContent = 'Unggah screenshot bukti transfer/QRIS sesuai total termasuk ongkir, lalu tulis ruang antar di catatan.';
                } else {
                    hintWrap.classList.add('is-navy');
                    if (hintBadge) hintBadge.textContent = 'Bukti Transfer / QRIS';
                    if (hintText) hintText.textContent = 'Unggah screenshot bukti transfer/QRIS pada tahap konfirmasi, lalu ambil pesanan di warung saat siap.';
                }
            }

            container.querySelectorAll('input[type="radio"]').forEach(function (radio) {
                radio.addEventListener('change', refreshHint);
            });
            refreshHint();
        });
    })();
</script>
@endpush
@endonce
