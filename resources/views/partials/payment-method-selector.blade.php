@php
    $selectorId = $idPrefix ?? 'payOpt';
    $inputName = $name ?? 'payment_method';
    $layoutMode = $layout ?? 'stack'; // 'stack' atau 'grid'
    $deliveryFee = $booth->deliveryFeeAmount();
    $allowsCash = $booth->allowsCashOnSite();

    $defaultSelected = $selected ?? \App\Models\Order::PAYMENT_TRANSFER;
    if ($defaultSelected === \App\Models\Order::PAYMENT_TUNAI && ! $allowsCash) {
        $defaultSelected = \App\Models\Order::PAYMENT_TRANSFER;
    }

    $radioExtraClass = $inputClass ?? 'coop-payment-radio';
    $boothIdAttr = $booth->id;
@endphp

<div class="coop-payment-group {{ $layoutMode === 'grid' ? 'coop-payment-grid' : 'coop-payment-stack' }}" role="radiogroup" aria-label="Pilih metode pembayaran dan pengambilan">
    <!-- Opsi 1: Transfer / QRIS Warung -->
    <div class="coop-payment-option">
        <input
            type="radio"
            id="{{ $selectorId }}_transfer"
            name="{{ $inputName }}"
            value="{{ \App\Models\Order::PAYMENT_TRANSFER }}"
            class="visually-hidden coop-payment-input {{ $radioExtraClass }}"
            data-booth-id="{{ $boothIdAttr }}"
            data-delivery-fee="0"
            data-requires-proof="1"
            {{ $defaultSelected === \App\Models\Order::PAYMENT_TRANSFER ? 'checked' : '' }}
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
                    <span class="coop-pay-title">Transfer / QRIS Warung</span>
                    <span class="coop-pay-fee is-free">Rp 0</span>
                </span>
                <span class="coop-pay-desc">Ambil di warung • Bayar via QRIS atau rekening lalu unggah bukti bayar.</span>
            </span>
            <span class="coop-pay-check" aria-hidden="true">&#10003;</span>
        </label>
    </div>

    <!-- Opsi 2: Delivery / Diantarkan -->
    <div class="coop-payment-option">
        <input
            type="radio"
            id="{{ $selectorId }}_delivery"
            name="{{ $inputName }}"
            value="{{ \App\Models\Order::PAYMENT_DELIVERY }}"
            class="visually-hidden coop-payment-input {{ $radioExtraClass }}"
            data-booth-id="{{ $boothIdAttr }}"
            data-delivery-fee="{{ $deliveryFee }}"
            data-requires-proof="1"
            {{ $defaultSelected === \App\Models\Order::PAYMENT_DELIVERY ? 'checked' : '' }}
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

    <!-- Opsi 3: Bayar di Tempat (Tunai di Warung) - Dapat Diaktifkan / Dinonaktifkan oleh Penjual -->
    <div class="coop-payment-option">
        <input
            type="radio"
            id="{{ $selectorId }}_tunai"
            name="{{ $inputName }}"
            value="{{ \App\Models\Order::PAYMENT_TUNAI }}"
            class="visually-hidden coop-payment-input {{ $radioExtraClass }}"
            data-booth-id="{{ $boothIdAttr }}"
            data-delivery-fee="0"
            data-requires-proof="0"
            {{ $allowsCash && $defaultSelected === \App\Models\Order::PAYMENT_TUNAI ? 'checked' : '' }}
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
                    <span class="coop-pay-title">Bayar di Tempat (Tunai)</span>
                    @if ($allowsCash)
                        <span class="coop-pay-fee is-free">Rp 0</span>
                    @else
                        <span class="coop-pay-fee is-disabled">Nonaktif</span>
                    @endif
                </span>
                <span class="coop-pay-desc">
                    @if ($allowsCash)
                        Ambil di warung • Bayar tunai langsung di kasir saat pesanan siap.
                    @else
                        Pilihan bayar di tempat sedang dinonaktifkan oleh penjual warung ini.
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

@once
@push('styles')
<style>
    .coop-payment-stack {
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
    }

    .coop-payment-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
    }

    @media (max-width: 991.98px) {
        .coop-payment-grid {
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
        transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease, transform 0.15s ease;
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
        font-size: 0.86rem;
        font-weight: 700;
        color: var(--coop-text-main);
        line-height: 1.25;
    }

    .coop-pay-fee {
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.14rem 0.45rem;
        border-radius: 6px;
        white-space: nowrap;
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
        font-size: 0.74rem;
        font-weight: 800;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: 2px;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .coop-payment-input:checked + .coop-payment-card .coop-pay-check {
        background-color: var(--coop-navy);
        border-color: var(--coop-navy);
        color: #FFFFFF;
    }

    .coop-payment-card.is-disabled .coop-pay-check {
        background-color: transparent;
        border-color: var(--coop-border);
        color: var(--coop-text-muted);
    }
</style>
@endpush
@endonce
