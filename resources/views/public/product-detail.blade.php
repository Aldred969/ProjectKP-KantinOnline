@extends('layouts.app')

@section('title', $product->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('booths.show', $product->booth->slug) }}" class="text-decoration-none">{{ $product->booth->name }}</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
    </ol>
</nav>

<div class="row g-4 mb-5">
    <!-- Kolom Kiri: Informasi Lengkap Produk -->
    <div class="col-lg-7">
        <div class="card card-coop shadow-sm p-4 h-100">
            <div class="mb-3">
                @if ($product->photoUrl())
                    <img
                        src="{{ $product->photoUrl() }}"
                        alt="Foto {{ $product->name }}"
                        class="img-fluid rounded border w-100 object-fit-cover"
                        style="max-height: 340px;"
                    >
                @else
                    <div class="d-flex flex-column justify-content-center align-items-center bg-body-secondary text-muted-coop rounded border p-5" style="height: 260px;">
                        <span class="fw-semibold">[FOTO PRODUK BELUM DIUNGGAH]</span>
                        <span class="small mt-1">{{ $product->name }} ({{ $product->category->name ?? 'Menu UMKM' }})</span>
                    </div>
                @endif
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle">
                    Kategori: {{ $product->category->name ?? 'Umum' }}
                </span>
                @if ($product->canBeOrdered())
                    <span class="badge bg-success">Tersedia (Stok: {{ $product->stock }} porsi)</span>
                @else
                    <span class="badge bg-danger">Stok Habis / Warung Tutup</span>
                @endif
            </div>

            <h1 class="h3 fw-bold mb-2">{{ $product->name }}</h1>

            <div class="h4 fw-bold text-success mb-3">
                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
            </div>

            <div class="p-3 rounded bg-body-tertiary border mb-3 small">
                <div class="row gy-2">
                    <div class="col-sm-6">
                        <div class="text-muted-coop">Penilaian Pembeli:</div>
                        @if ((int) $product->ratings_count > 0)
                            <div class="fw-bold text-warning-emphasis">
                                ★ {{ number_format((float) $product->ratings_avg_stars, 2, ',', '.') }} dari 5,00
                                <span class="text-muted-coop fw-normal">({{ $product->ratings_count }} ulasan)</span>
                            </div>
                        @else
                            <div class="fst-italic text-muted-coop">Produk ini belum memiliki penilaian</div>
                        @endif
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted-coop">Dijual oleh Warung:</div>
                        <div class="fw-semibold">
                            <a href="{{ route('booths.show', $product->booth->slug) }}" class="text-decoration-none">
                                {{ $product->booth->name }}
                            </a>
                            ({{ $product->booth->location ?: 'Area Koperasi' }})
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="h6 fw-bold mb-2">Deskripsi Produk</h2>
            <p class="text-muted-coop mb-0" style="white-space: pre-line;">{{ $product->description }}</p>
        </div>
    </div>

    <!-- Kolom Kanan: Panel Pemesanan Produk -->
    <div class="col-lg-5">
        <div class="card card-coop shadow-sm p-4">
            <h2 class="h5 fw-bold mb-2">Formulir Pemesanan Produk</h2>
            <p class="small text-muted-coop mb-3">
                Satu pesanan berlaku untuk satu warung (<strong>{{ $product->booth->name }}</strong>). Sebelum pesanan disimpan, sistem akan menampilkan halaman <strong>Ringkasan Pesanan</strong> untuk Anda periksa.
            </p>

            @guest
                <div class="alert alert-info border-0 small mb-3">
                    Anda harus masuk menggunakan akun <strong>Pembeli</strong> untuk memesan produk ini.
                </div>
                <div class="d-grid gap-2">
                    <a href="{{ route('login') }}" class="btn btn-coop-primary justify-content-center">
                        Masuk untuk Memesan Produk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-secondary justify-content-center">
                        Daftar Akun Pembeli Baru
                    </a>
                </div>
            @else
                @if (! auth()->user()->isPembeli())
                    <div class="alert alert-warning border-0 small mb-0">
                        Anda sedang masuk sebagai <strong>{{ strtoupper(auth()->user()->role) }}</strong>. Fitur pemesanan produk hanya dapat dilakukan menggunakan akun <strong>Pembeli</strong>.
                    </div>
                @elseif (! $product->canBeOrdered())
                    <div class="alert alert-danger border-0 small mb-0">
                        Maaf, produk ini sedang tidak dapat dipesan karena stok habis atau warung sedang tutup.
                    </div>
                @else
                    @php
                        $boothDeliveryFee = $product->booth->deliveryFeeAmount();
                    @endphp

                    <!-- Langkah Utama: Tambahkan Produk ke Keranjang Belanja Terlebih Dahulu -->
                    <div class="p-3 rounded border bg-body-tertiary mb-3">
                        <div class="fw-bold small mb-2">Langkah 1: Tambahkan ke Keranjang Belanja</div>
                        <form action="{{ route('pembeli.cart.add') }}" method="POST" class="row g-2 align-items-end">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div class="col-5">
                                <label for="cart_qty_main" class="form-label small text-muted-coop mb-1">Jumlah Porsi</label>
                                <input
                                    type="number"
                                    id="cart_qty_main"
                                    name="quantity"
                                    value="1"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    class="form-control tabular-nums"
                                    required
                                >
                            </div>
                            <div class="col-7 d-grid">
                                <button type="submit" name="redirect_to" value="cart" class="btn btn-coop-primary justify-content-center">
                                    + Tambah ke Keranjang
                                </button>
                            </div>
                        </form>
                        <div class="small text-muted-coop mt-2">
                            Anda dapat memilah beberapa menu terlebih dahulu di <a href="{{ route('pembeli.cart.index') }}" class="fw-semibold text-decoration-none">Keranjang Belanja</a> sebelum memproses pembayaran.
                        </div>
                    </div>

                    <details class="border rounded p-3">
                        <summary class="fw-semibold small" style="cursor: pointer;">
                            Atau Pesan Langsung Sekarang (Checkout Cepat)
                        </summary>

                        <form action="{{ route('pembeli.orders.preview') }}" method="POST" class="mt-3">
                            @csrf
                            <input type="hidden" name="booth_id" value="{{ $product->booth_id }}">

                            <div class="mb-3 p-3 rounded border bg-body-tertiary">
                                <label for="qty_main" class="form-label fw-semibold mb-1">
                                    Jumlah Porsi "{{ $product->name }}"
                                </label>
                                <div class="small text-muted-coop mb-2">
                                    Harga Satuan: Rp {{ number_format((float) $product->price, 0, ',', '.') }} (Maksimal {{ $product->stock }} porsi)
                                </div>
                                <input
                                    type="number"
                                    id="qty_main"
                                    name="items[{{ $product->id }}]"
                                    value="{{ old('items.' . $product->id, 1) }}"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    class="form-control"
                                    required
                                >
                            </div>

                            @if ($otherBoothProducts->isNotEmpty())
                                <div class="mb-3">
                                    <div class="fw-semibold small mb-2">
                                        Tambah Menu Lain dari {{ $product->booth->name }} (Opsional):
                                    </div>
                                    <div class="border rounded p-2 bg-body-tertiary" style="max-height: 220px; overflow-y: auto;">
                                        @foreach ($otherBoothProducts as $other)
                                            <div class="d-flex justify-content-between align-items-center gap-2 py-2 border-bottom last-border-0">
                                                <div class="small">
                                                    <div class="fw-semibold">{{ $other->name }}</div>
                                                    <div class="text-muted-coop">
                                                        Rp {{ number_format((float) $other->price, 0, ',', '.') }} • Stok {{ $other->stock }}
                                                    </div>
                                                </div>
                                                <div style="width: 88px;">
                                                    <input
                                                        type="number"
                                                        name="items[{{ $other->id }}]"
                                                        value="{{ old('items.' . $other->id, 0) }}"
                                                        min="0"
                                                        max="{{ $other->stock }}"
                                                        class="form-control form-control-sm text-center"
                                                        aria-label="Jumlah {{ $other->name }}"
                                                    >
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="payment_method" class="form-label fw-semibold small">Metode Pembayaran & Pengambilan</label>
                                <select id="payment_method" name="payment_method" class="form-select" required>
                                    <option value="Tunai di Booth" {{ old('payment_method') === 'Tunai di Booth' ? 'selected' : '' }}>
                                        Tunai Saat Pengambilan di Warung (Tanpa Biaya Tambahan)
                                    </option>
                                    <option value="Transfer Manual" {{ old('payment_method') === 'Transfer Manual' ? 'selected' : '' }}>
                                        Transfer Rekening / QRIS Warung Manual (Tanpa Biaya Tambahan)
                                    </option>
                                    <option value="Delivery / Diantarkan" {{ old('payment_method') === 'Delivery / Diantarkan' ? 'selected' : '' }}>
                                        Delivery / Diantarkan ({{ $boothDeliveryFee > 0 ? '+Rp ' . number_format($boothDeliveryFee, 0, ',', '.') . ' Biaya Pengantaran' : 'Gratis Ongkir' }})
                                    </option>
                                </select>
                                <div class="form-text small">
                                    Info Warung: {{ $product->booth->payment_info ?: 'Bayar tunai di kasir warung.' }}
                                    <span class="d-block mt-1 text-warning-emphasis fw-semibold">
                                        Tarif Delivery Warung ini: {{ $boothDeliveryFee > 0 ? 'Rp ' . number_format($boothDeliveryFee, 0, ',', '.') : 'Gratis Ongkir (Rp 0)' }}.
                                    </span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="notes" class="form-label fw-semibold small">Catatan Pesanan / Lokasi Pengantaran (Opsional)</label>
                                <textarea
                                    id="notes"
                                    name="notes"
                                    rows="2"
                                    class="form-control"
                                    placeholder="Contoh: Sambal dipisah, atau cantumkan gedung/ruangan jika memilih Delivery..."
                                >{{ old('notes') }}</textarea>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-coop-amber justify-content-center">
                                    Lanjut ke Pembayaran Langsung
                                </button>
                            </div>
                        </form>
                    </details>
                @endif
            @endguest
        </div>
    </div>
</div>

<!-- Daftar Ulasan & Penilaian Pembeli -->
<section aria-labelledby="heading-reviews">
    <div class="card card-coop shadow-sm p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h2 id="heading-reviews" class="h5 fw-bold mb-1">Ulasan & Rating Pembeli ({{ $product->ratings->count() }})</h2>
                <p class="small text-muted-coop mb-0">
                    Seluruh penilaian di bawah ini berasal dari pembeli terverifikasi yang pesanannya telah selesai berstatus <strong>Siap</strong>.
                </p>
            </div>
        </div>

        @if ($product->ratings->isEmpty())
            <div class="p-4 rounded bg-body-tertiary border text-center">
                <p class="mb-0 text-muted-coop">
                    Produk ini belum memiliki penilaian. Jadilah pembeli pertama yang memberikan ulasan setelah pesanan Anda selesai disiapkan.
                </p>
            </div>
        @else
            <div class="row g-3">
                @foreach ($product->ratings as $rating)
                    <div class="col-md-6">
                        <div class="p-3 rounded border bg-body-tertiary h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="fw-semibold">{{ $rating->user->name ?? 'Pembeli' }}</div>
                                <span class="badge bg-warning text-dark">
                                    {{ str_repeat('★', (int) $rating->stars) }}{{ str_repeat('☆', 5 - (int) $rating->stars) }}
                                    ({{ $rating->stars }}/5)
                                </span>
                            </div>
                            <p class="small mb-2">
                                {{ $rating->comment ?: 'Pembeli memberikan rating bintang tanpa komentar tertulis.' }}
                            </p>
                            <div class="small text-muted-coop">
                                Ditulis pada {{ $rating->created_at?->format('d M Y, H:i') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
