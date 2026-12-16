@extends('layouts.app')

@section('title', 'Pencatatan Penjualan Offline')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <span class="badge bg-warning text-dark fw-semibold mb-1">Catatan Khusus Penjualan Langsung di Warung</span>
        <h1 class="h3 fw-bold mb-1">Pencatatan Penjualan Offline: {{ $booth->name }}</h1>
        <p class="small text-muted-coop mb-0">
            Catat produk yang terjual langsung di lokasi warung secara manual. Seluruh data di halaman ini <strong>disimpan dan direkap terpisah</strong> dari pesanan online melalui website.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('penjual.orders.index') }}" class="btn btn-outline-primary">
            Lihat Pesanan Online (Web)
        </a>
        <a href="{{ route('penjual.dashboard') }}" class="btn btn-outline-secondary">
            Kembali ke Dashboard
        </a>
    </div>
</div>

<!-- Kartu Ringkasan Terpisah: Offline vs Referensi Online -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Total Penjualan Offline (Manual)</div>
            <div class="h4 fw-bold text-success mb-1">Rp {{ number_format($offlineRevenueAll, 0, ',', '.') }}</div>
            <div class="small text-muted-coop">
                {{ $offlineCountAll }} catatan • {{ $offlineQtyAll }} porsi terjual
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Penjualan Offline Hari Ini</div>
            <div class="h4 fw-bold text-primary-emphasis mb-1">Rp {{ number_format($offlineRevenueToday, 0, ',', '.') }}</div>
            <div class="small text-muted-coop">Tanggal {{ now()->format('d M Y') }}</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Total Offline Sesuai Filter</div>
            <div class="h4 fw-bold mb-1">Rp {{ number_format($filteredRevenue, 0, ',', '.') }}</div>
            <div class="small text-muted-coop">{{ $filteredQty }} porsi pada tampilan filter</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100 border-primary-subtle">
            <div class="small text-muted-coop mb-1">Pembanding Terpisah: Penjualan Online</div>
            <div class="h4 fw-bold mb-1">Rp {{ number_format($onlineRevenueAll, 0, ',', '.') }}</div>
            <div class="small text-muted-coop">
                {{ $onlineOrdersCount }} pesanan web (tidak dicampur)
            </div>
        </div>
    </div>
</div>

<div class="row g-4 align-items-start">
    <!-- Kolom Kiri: Formulir Input Penjualan Offline Manual -->
    <div class="col-lg-4">
        <div class="card card-coop shadow-sm p-4">
            <h2 class="h5 fw-bold mb-1">Catat Penjualan Offline Baru</h2>
            <p class="small text-muted-coop mb-3">
                Pilih produk yang terjual di warung dan masukkan jumlah porsinya. Harga satuan diambil otomatis dari daftar menu warung Anda.
            </p>

            @if ($products->isEmpty())
                <div class="p-3 rounded border bg-body-tertiary text-center small">
                    <p class="text-muted-coop mb-2">Anda belum memiliki produk pada warung ini.</p>
                    <a href="{{ route('penjual.products.create') }}" class="btn btn-sm btn-coop-primary">
                        + Tambah Produk Terlebih Dahulu
                    </a>
                </div>
            @else
                <form action="{{ route('penjual.offline-sales.store') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="product_id" class="form-label fw-semibold small">Pilih Produk Terjual</label>
                        <select
                            id="product_id"
                            name="product_id"
                            class="form-select @error('product_id') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Pilih Menu Produk --</option>
                            @foreach ($products as $prod)
                                <option
                                    value="{{ $prod->id }}"
                                    data-price="{{ (float) $prod->price }}"
                                    data-stock="{{ $prod->stock }}"
                                    {{ (int) old('product_id') === $prod->id ? 'selected' : '' }}
                                >
                                    {{ $prod->name }} (Rp {{ number_format((float) $prod->price, 0, ',', '.') }} | Stok: {{ $prod->stock }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="quantity" class="form-label fw-semibold small">Jumlah Terjual</label>
                            <input
                                type="number"
                                id="quantity"
                                name="quantity"
                                value="{{ old('quantity', 1) }}"
                                min="1"
                                max="1000"
                                class="form-control @error('quantity') is-invalid @enderror"
                                required
                            >
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6">
                            <label for="payment_method" class="form-label fw-semibold small">Pembayaran</label>
                            <select
                                id="payment_method"
                                name="payment_method"
                                class="form-select @error('payment_method') is-invalid @enderror"
                                required
                            >
                                @foreach ($paymentMethods as $method)
                                    <option value="{{ $method }}" {{ old('payment_method', 'Tunai') === $method ? 'selected' : '' }}>
                                        {{ \App\Models\OfflineSale::formatPaymentMethod($method) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Estimasi Total Real-time -->
                    <div class="p-3 rounded border bg-body-tertiary mb-3 small">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted-coop">Harga Satuan Menu:</span>
                            <strong id="previewUnitPrice">Rp 0</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted-coop">Estimasi Total Penjualan:</span>
                            <strong id="previewTotalPrice" class="text-success fs-6">Rp 0</strong>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="sold_at" class="form-label fw-semibold small">Tanggal & Waktu Terjual</label>
                        <input
                            type="datetime-local"
                            id="sold_at"
                            name="sold_at"
                            value="{{ old('sold_at', now()->format('Y-m-d\TH:i')) }}"
                            class="form-control @error('sold_at') is-invalid @enderror"
                        >
                        @error('sold_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="customer_name" class="form-label fw-semibold small">Nama Pembeli (Opsional)</label>
                        <input
                            type="text"
                            id="customer_name"
                            name="customer_name"
                            value="{{ old('customer_name') }}"
                            class="form-control @error('customer_name') is-invalid @enderror"
                            placeholder="Kosongkan jika pembeli umum / walk-in"
                        >
                        @error('customer_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label fw-semibold small">Catatan Singkat (Opsional)</label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="2"
                            class="form-control @error('notes') is-invalid @enderror"
                            placeholder="Contoh: Pembelian langsung jam istirahat..."
                        >{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check form-switch p-3 rounded border bg-body-tertiary mb-3">
                        <input
                            class="form-check-input ms-0 me-2"
                            type="checkbox"
                            role="switch"
                            id="deduct_stock"
                            name="deduct_stock"
                            value="1"
                            {{ old('deduct_stock', true) ? 'checked' : '' }}
                        >
                        <label class="form-check-label small fw-semibold" for="deduct_stock">
                            Kurangi stok produk otomatis sesuai jumlah terjual
                        </label>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-coop-amber justify-content-center">
                            Simpan Catatan Penjualan Offline
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <!-- Kolom Kanan: Daftar Riwayat Penjualan Offline -->
    <div class="col-lg-8">
        <div class="card card-coop shadow-sm p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h2 class="h5 fw-bold mb-1">Daftar Riwayat Penjualan Offline</h2>
                    <p class="small text-muted-coop mb-0">
                        Menampilkan {{ $offlineSales->total() }} catatan transaksi langsung (terpisah dari riwayat pesanan online web).
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('penjual.offline-sales.index', ['date_from' => now()->toDateString(), 'date_to' => now()->toDateString()]) }}" class="btn btn-sm btn-outline-primary">
                        Hari Ini
                    </a>
                    @if ($dateFrom !== '' || $dateTo !== '' || $productFilter > 0 || $paymentFilter !== '')
                        <a href="{{ route('penjual.offline-sales.index') }}" class="btn btn-sm btn-outline-secondary">
                            Reset Filter
                        </a>
                    @endif
                </div>
            </div>

            <!-- Filter Pencarian Riwayat Offline -->
            <form action="{{ route('penjual.offline-sales.index') }}" method="GET" class="p-3 rounded border bg-body-tertiary mb-4">
                <div class="row g-2 align-items-end">
                    <div class="col-sm-6 col-md-3">
                        <label for="date_from" class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                        <input type="date" id="date_from" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <label for="date_to" class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                        <input type="date" id="date_to" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <label for="filter_product_id" class="form-label small fw-semibold mb-1">Produk</label>
                        <select id="filter_product_id" name="product_id" class="form-select form-select-sm">
                            <option value="0">Semua Produk</option>
                            @foreach ($filterProducts as $fp)
                                <option value="{{ $fp->id }}" {{ $productFilter === $fp->id ? 'selected' : '' }}>
                                    {{ $fp->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <label for="filter_payment_method" class="form-label small fw-semibold mb-1">Pembayaran</label>
                        <div class="d-flex gap-2">
                            <select id="filter_payment_method" name="payment_method" class="form-select form-select-sm">
                                <option value="">Semua</option>
                                @foreach ($paymentMethods as $method)
                                    <option value="{{ $method }}" {{ $paymentFilter === $method ? 'selected' : '' }}>
                                        {{ \App\Models\OfflineSale::formatPaymentMethod($method) }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-coop-primary px-3">Filter</button>
                        </div>
                    </div>
                </div>
            </form>

            @if ($offlineSales->isEmpty())
                <div class="p-5 rounded bg-body-tertiary border text-center">
                    <h3 class="h6 fw-bold mb-1">Belum Ada Catatan Penjualan Offline</h3>
                    <p class="small text-muted-coop mb-0">
                        Gunakan formulir di sebelah kiri untuk mencatat produk yang terjual secara langsung di warung Anda.
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Kode & Waktu</th>
                                <th>Produk Terjual</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Total Harga</th>
                                <th>Pembayaran & Ket.</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($offlineSales as $sale)
                                <tr>
                                    <td>
                                        <div class="fw-bold code-order small">{{ $sale->sale_code }}</div>
                                        <div class="small text-muted-coop">{{ $sale->sold_at?->format('d M Y, H:i') }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $sale->product_name }}</div>
                                        <div class="small text-muted-coop">
                                            @ Rp {{ number_format((float) $sale->unit_price, 0, ',', '.') }}
                                            @if ($sale->deduct_stock)
                                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle ms-1">Stok dikurangi</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center fw-bold">{{ $sale->quantity }}</td>
                                    <td class="text-end fw-bold text-success">
                                        Rp {{ number_format((float) $sale->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="small">
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle">
                                            {{ $sale->paymentMethodLabel() }}
                                        </span>
                                        @if ($sale->customer_name)
                                            <div class="fw-semibold mt-1">{{ $sale->customer_name }}</div>
                                        @endif
                                        @if ($sale->notes)
                                            <div class="text-muted-coop">{{ \Illuminate\Support\Str::limit($sale->notes, 45) }}</div>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <form
                                            action="{{ route('penjual.offline-sales.destroy', $sale) }}"
                                            method="POST"
                                            onsubmit="return confirm('Hapus catatan penjualan offline {{ $sale->sale_code }}?{{ $sale->deduct_stock ? ' Stok produk akan dikembalikan secara otomatis.' : '' }}');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $offlineSales->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var productSelect = document.getElementById('product_id');
        var qtyInput = document.getElementById('quantity');
        var unitPriceEl = document.getElementById('previewUnitPrice');
        var totalPriceEl = document.getElementById('previewTotalPrice');

        function formatRupiah(value) {
            return 'Rp ' + Math.round(value).toLocaleString('id-ID');
        }

        function updatePreview() {
            if (!productSelect || !qtyInput || !unitPriceEl || !totalPriceEl) return;

            var selectedOption = productSelect.options[productSelect.selectedIndex];
            var price = selectedOption ? parseFloat(selectedOption.getAttribute('data-price') || '0') : 0;
            var qty = parseInt(qtyInput.value || '0', 10);
            if (isNaN(qty) || qty < 0) qty = 0;

            unitPriceEl.textContent = formatRupiah(price);
            totalPriceEl.textContent = formatRupiah(price * qty);
        }

        if (productSelect && qtyInput) {
            productSelect.addEventListener('change', updatePreview);
            qtyInput.addEventListener('input', updatePreview);
            updatePreview();
        }
    })();
</script>
@endpush
