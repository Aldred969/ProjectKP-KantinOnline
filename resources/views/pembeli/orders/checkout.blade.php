@extends('layouts.app')

@section('title', 'Ringkasan Pesanan & Bukti Pembayaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card card-coop shadow-sm p-4">
            <div class="mb-3">
                <span class="badge bg-warning text-dark fw-semibold mb-1">Verifikasi Sebelum Simpan Transaksi</span>
                <h1 class="h4 fw-bold mb-1">Ringkasan Pesanan & Konfirmasi Pembayaran</h1>
                <p class="small text-muted-coop mb-0">
                    Periksa rincian harga di bawah ini, lakukan pembayaran melalui QR Code atau nomor rekening warung, lalu unggah <strong>screenshot bukti pembayaran/transfer</strong> sebelum mengonfirmasi pesanan.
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
                        <div class="fw-bold">{{ auth()->user()->name }} ({{ auth()->user()->phone }})</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted-coop">Metode Pembayaran / Pengantaran:</div>
                        <div class="fw-semibold">
                            {{ \App\Models\Order::formatPaymentMethod($preview['payment_method']) }}
                            @if ((float) ($preview['delivery_fee'] ?? 0) > 0)
                                <span class="badge bg-warning text-dark ms-1">+Rp {{ number_format((float) $preview['delivery_fee'], 0, ',', '.') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted-coop">Kontak Konfirmasi Penjual:</div>
                        <div class="fw-semibold">{{ $booth->phone ?: ($booth->user->phone ?? '-') }}</div>
                    </div>
                    @if (! empty($preview['notes']))
                        <div class="col-12">
                            <div class="text-muted-coop">Catatan Pesanan / Lokasi Antar:</div>
                            <div class="fw-semibold">{{ $preview['notes'] }}</div>
                        </div>
                    @endif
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
                                <td class="fw-semibold">{{ $item['name'] }}</td>
                                <td class="text-center">{{ $item['quantity'] }} porsi</td>
                                <td class="text-end">Rp {{ number_format((float) $item['unit_price'], 0, ',', '.') }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format((float) $item['subtotal'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end small text-muted-coop pt-3">Subtotal Harga Produk:</td>
                            <td class="text-end fw-semibold pt-3">
                                Rp {{ number_format((float) ($preview['subtotal_products'] ?? $preview['total_price']), 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end small text-muted-coop">
                                Biaya Pengantaran ({{ $preview['payment_method'] === 'Delivery / Diantarkan' ? 'Delivery / Diantarkan' : 'Ambil di Warung' }}):
                            </td>
                            <td class="text-end fw-semibold">
                                Rp {{ number_format((float) ($preview['delivery_fee'] ?? 0), 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th colspan="3" class="text-end h6 fw-bold pt-2">Total Harga yang Harus Dibayar:</th>
                            <th class="text-end h5 fw-bold text-success pt-2">
                                Rp {{ number_format((float) $preview['total_price'], 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Bagian 2: Informasi QR Code / Rekening Warung & Upload Bukti Pembayaran -->
            <form action="{{ route('pembeli.orders.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                <input type="hidden" name="booth_id" value="{{ $booth->id }}">
                <input type="hidden" name="payment_method" value="{{ $preview['payment_method'] }}">
                <input type="hidden" name="notes" value="{{ $preview['notes'] }}">

                @foreach ($preview['items'] as $item)
                    <input type="hidden" name="items[{{ $item['product_id'] }}]" value="{{ $item['quantity'] }}">
                @endforeach

                <div class="p-3 rounded border bg-body-tertiary mb-4">
                    <h2 class="h6 fw-bold mb-3">2. Pembayaran & Unggah Bukti Transfer / Pembayaran</h2>

                    <div class="row g-4 align-items-start">
                        <!-- Kolom Kiri: Informasi Rekening & QR Code Penjual -->
                        <div class="col-md-6">
                            <div class="p-3 rounded border bg-body h-100">
                                <div class="small text-muted-coop mb-1">Tujuan Pembayaran Outlet:</div>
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
                                        [Penjual belum mengunggah gambar QR Code. Silakan gunakan nomor rekening atau instruksi pembayaran di atas]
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
                    <a href="{{ route('booths.show', $booth->slug) }}" class="btn btn-outline-secondary">
                        Ubah Pilihan Produk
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
    })();
</script>
@endpush
