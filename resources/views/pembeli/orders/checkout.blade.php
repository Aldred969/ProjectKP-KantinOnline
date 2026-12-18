@extends('layouts.app')

@section('title', 'Ringkasan Pesanan & Bukti Pembayaran')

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
    $selectedPaymentMethod = old('payment_method', $preview['payment_method']);
    $initialDeliveryFee = \App\Models\Order::resolveDeliveryFee($selectedPaymentMethod, $booth);
    $initialGrandTotal = $initialSubtotal + $initialDeliveryFee;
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
                    <div class="fw-bold small">2. Pembayaran & Konfirmasi</div>
                    <div class="text-muted-coop" style="font-size: 0.74rem;">Verifikasi total & unggah bukti bayar</div>
                </div>
            </div>
            <div class="checkout-step">
                <span class="checkout-step-num">3</span>
                <div>
                    <div class="fw-bold small">3. Pesanan Diproses</div>
                    <div class="text-muted-coop" style="font-size: 0.74rem;">Notifikasi real-time di dashboard</div>
                </div>
            </div>
        </div>

        <div class="card card-coop shadow-sm p-4">
            <div class="mb-3">
                <span class="badge bg-warning text-dark fw-semibold mb-1">Tahap 2: Pembayaran & Verifikasi Transaksi</span>
                <h1 class="h4 fw-bold mb-1">Ringkasan Pesanan & Konfirmasi Pembayaran</h1>
                <p class="small text-muted-coop mb-0">
                    Periksa rincian harga di bawah ini, pilih metode pengambilan atau pengantaran, lakukan pembayaran melalui QR Code atau nomor rekening warung, lalu unggah <strong>screenshot bukti pembayaran/transfer</strong> sebelum mengonfirmasi pesanan.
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
                                Biaya Pengantaran (<span id="checkoutDeliveryModeLabel">{{ $selectedPaymentMethod === 'Delivery / Diantarkan' ? 'Delivery / Diantarkan' : 'Ambil di Warung' }}</span>):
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

            <!-- Bagian 2: Pilihan Pengantaran/Pembayaran, QRIS/Rekening, & Upload Bukti -->
            <form action="{{ route('pembeli.orders.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                <input type="hidden" name="booth_id" value="{{ $booth->id }}">

                @foreach ($preview['items'] as $item)
                    <input type="hidden" name="items[{{ $item['product_id'] }}]" value="{{ $item['quantity'] }}">
                @endforeach

                <div class="p-3 rounded border bg-body-tertiary mb-4">
                    <h2 class="h6 fw-bold mb-3">2. Metode Pengambilan, Pembayaran & Unggah Bukti Transfer</h2>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="checkoutPaymentMethod" class="form-label fw-semibold small">
                                Metode Pembayaran / Pengantaran
                            </label>
                            <select
                                id="checkoutPaymentMethod"
                                name="payment_method"
                                class="form-select @error('payment_method') is-invalid @enderror"
                                data-subtotal="{{ $initialSubtotal }}"
                                data-booth-delivery="{{ $boothDeliveryFee }}"
                                required
                            >
                                <option value="Transfer Manual" {{ $selectedPaymentMethod === 'Transfer Manual' ? 'selected' : '' }}>
                                    Transfer Rekening / QRIS (Ambil di Warung - Rp 0)
                                </option>
                                <option value="Tunai di Booth" {{ $selectedPaymentMethod === 'Tunai di Booth' ? 'selected' : '' }}>
                                    Tunai di Warung (Ambil di Warung - Rp 0)
                                </option>
                                <option value="Delivery / Diantarkan" {{ $selectedPaymentMethod === 'Delivery / Diantarkan' ? 'selected' : '' }}>
                                    Delivery / Diantarkan ({{ $boothDeliveryFee > 0 ? '+Rp ' . number_format($boothDeliveryFee, 0, ',', '.') : 'Gratis Ongkir' }})
                                </option>
                            </select>
                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="checkoutNotes" class="form-label fw-semibold small">
                                Catatan Pesanan / Lokasi Antar (Opsional)
                            </label>
                            <input
                                type="text"
                                id="checkoutNotes"
                                name="notes"
                                value="{{ old('notes', $preview['notes'] ?? '') }}"
                                class="form-control @error('notes') is-invalid @enderror"
                                placeholder="Contoh: Sambal dipisah, atau Gedung FT Ruang 203"
                            >
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-4 align-items-start">
                        <!-- Kolom Kiri: Informasi Rekening & QR Code Penjual -->
                        <div class="col-md-6">
                            <div class="p-3 rounded border bg-body h-100">
                                <div class="small text-muted-coop mb-1">Tujuan Pembayaran Warung:</div>
                                <div class="fw-bold mb-2">{{ $booth->name }}</div>

                                @if ($booth->bank_account)
                                    <div class="mb-2">
                                        <span class="small text-muted-coop d-block">Nomor Rekening Pembayaran:</span>
                                        <span class="fw-bold text-primary-emphasis code-order">{{ $booth->bank_account }}</span>
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <span class="small text-muted-coop d-block">Instruksi Pembayaran Warung:</span>
                                    <span class="small fw-semibold">{{ $booth->payment_info ?: 'Silakan lakukan pembayaran sesuai nominal total pesanan.' }}</span>
                                </div>

                                @if ($booth->qrisImageUrl())
                                    <div class="text-center p-2 rounded border bg-body-tertiary">
                                        <div class="small fw-semibold mb-2">Scan QR Code / QRIS Pembayaran Warung:</div>
                                        <img
                                            src="{{ $booth->qrisImageUrl() }}"
                                            alt="QR Code Pembayaran {{ $booth->name }}"
                                            class="img-fluid rounded border bg-white p-2"
                                            style="max-height: 220px; object-fit: contain;"
                                        >
                                    </div>
                                @else
                                    <div class="p-3 rounded border bg-body-secondary text-center small text-muted-coop">
                                        Penjual belum mengunggah gambar QR Code. Silakan gunakan nomor rekening atau instruksi pembayaran di atas.
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Kolom Kanan: Input Upload Screenshot Bukti Pembayaran -->
                        <div class="col-md-6">
                            <div class="p-3 rounded border bg-body h-100">
                                <label for="payment_proof" class="form-label fw-bold">
                                    Unggah Foto / Screenshot Bukti Pembayaran <span class="text-danger">*</span>
                                </label>
                                <p class="small text-muted-coop mb-2">
                                    Lampirkan gambar bukti transfer, bukti scan QRIS, atau bukti pembayaran Anda (Format: JPG, PNG, WEBP, maks. 2MB).
                                </p>

                                <input
                                    type="file"
                                    id="payment_proof"
                                    name="payment_proof"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    class="form-control @error('payment_proof') is-invalid @enderror"
                                    required
                                >
                                @error('payment_proof')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <div id="proofPreviewWrapper" class="mt-3 text-center d-none">
                                    <span class="small text-muted-coop d-block mb-1">Pratinjau Bukti Pembayaran Anda:</span>
                                    <img
                                        id="proofPreviewImg"
                                        src="#"
                                        alt="Pratinjau Bukti Pembayaran"
                                        class="img-fluid rounded border"
                                        style="max-height: 190px; object-fit: contain;"
                                    >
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

        // Hitung ulang dinamis saat pengguna mengganti metode Delivery / Ambil di Warung
        var methodSelect = document.getElementById('checkoutPaymentMethod');
        var modeLabel = document.getElementById('checkoutDeliveryModeLabel');
        var deliveryDisplay = document.getElementById('checkoutDeliveryFeeDisplay');
        var totalDisplay = document.getElementById('checkoutGrandTotalDisplay');

        function formatRupiah(amount) {
            return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
        }

        if (methodSelect) {
            methodSelect.addEventListener('change', function () {
                var subtotal = parseFloat(methodSelect.getAttribute('data-subtotal') || '0');
                var boothDelivery = parseFloat(methodSelect.getAttribute('data-booth-delivery') || '0');
                var isDelivery = methodSelect.value === 'Delivery / Diantarkan';
                var fee = isDelivery ? boothDelivery : 0;

                if (modeLabel) {
                    modeLabel.textContent = isDelivery ? 'Delivery / Diantarkan' : 'Ambil di Warung';
                }
                if (deliveryDisplay) {
                    deliveryDisplay.textContent = formatRupiah(fee);
                }
                if (totalDisplay) {
                    totalDisplay.textContent = formatRupiah(subtotal + fee);
                }
            });
        }
    })();
</script>
@endpush
