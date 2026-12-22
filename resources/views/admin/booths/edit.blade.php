@extends('layouts.app')

@section('title', 'Edit Profil Warung: ' . $booth->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card card-coop shadow-sm p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start mb-3 gap-2">
                <div>
                    <span class="badge bg-warning text-dark fw-semibold mb-1">
                        Pengaturan Warung oleh Kepala Koperasi (Admin)
                    </span>
                    <h1 class="h4 fw-bold mb-1">Edit Profil Warung: {{ $booth->name }}</h1>
                    <p class="small text-muted-coop mb-0">
                        Pemilik Akun: <strong>{{ $booth->user->name ?? '-' }}</strong>
                        @if ($booth->user?->email)
                            (<span class="code-order">{{ $booth->user->email }}</span>)
                        @endif
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.booths.show', $booth) }}" class="btn btn-sm btn-outline-primary">
                        Rincian Laporan Warung
                    </a>
                    <a href="{{ route('booths.show', $booth->slug) }}" class="btn btn-sm btn-outline-secondary">
                        Tampilan Publik
                    </a>
                </div>
            </div>

            <form action="{{ route('admin.booths.update', $booth) }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Nama Warung UMKM</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $booth->name) }}"
                            class="form-control @error('name') is-invalid @enderror"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="location" class="form-label fw-semibold">Lokasi / Nomor Blok Warung</label>
                        <input
                            type="text"
                            id="location"
                            name="location"
                            value="{{ old('location', $booth->location) }}"
                            class="form-control @error('location') is-invalid @enderror"
                            placeholder="Contoh: Warung Koperasi Blok A-01"
                            required
                        >
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">Nomor Telepon / WhatsApp Warung</label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone', $booth->phone ?: ($booth->user->phone ?? '')) }}"
                            class="form-control @error('phone') is-invalid @enderror"
                            placeholder="Contoh: 0812xxxxxxxx"
                            required
                        >
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Nomor telepon ini juga disinkronkan ke data kontak akun penjual.
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="photo" class="form-label fw-semibold">Unggah Foto / Logo Warung (Maks. 2MB)</label>
                        <input
                            type="file"
                            id="photo"
                            name="photo"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="form-control @error('photo') is-invalid @enderror"
                        >
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if ($booth->photoUrl())
                            <div class="mt-2 p-2 rounded border bg-body-tertiary d-inline-block">
                                <span class="small text-muted-coop d-block mb-1">Foto Warung Saat Ini:</span>
                                <img src="{{ $booth->photoUrl() }}" alt="Foto {{ $booth->name }}" class="rounded border mb-2 d-block" style="height: 80px; object-fit: cover;">
                                <div class="form-check small mb-0">
                                    <input class="form-check-input" type="checkbox" name="remove_photo" id="remove_photo" value="1">
                                    <label class="form-check-label text-danger" for="remove_photo">
                                        Hapus foto warung saat disimpan
                                    </label>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Pengaturan Rekening & QR Code Pembayaran Warung -->
                    <div class="col-12 mt-4">
                        <div class="p-3 rounded border bg-body-tertiary">
                            <h2 class="h6 fw-bold mb-1">Pengaturan Rekening & QR Code Pembayaran (QRIS)</h2>
                            <p class="small text-muted-coop mb-3">
                                Informasi rekening dan gambar QR Code di bawah ini ditampilkan kepada pembeli pada halaman Ringkasan Pesanan sebelum mengunggah bukti transfer.
                            </p>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="bank_account" class="form-label fw-semibold">Nomor Rekening Pembayaran Warung</label>
                                    <input
                                        type="text"
                                        id="bank_account"
                                        name="bank_account"
                                        value="{{ old('bank_account', $booth->bank_account) }}"
                                        class="form-control @error('bank_account') is-invalid @enderror"
                                        placeholder="Contoh: BCA 5420112233 a.n. Nama Penjual"
                                    >
                                    @error('bank_account')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="qris_image" class="form-label fw-semibold">Unggah Gambar QR Code / QRIS (Maks. 2MB)</label>
                                    <input
                                        type="file"
                                        id="qris_image"
                                        name="qris_image"
                                        accept=".jpg,.jpeg,.png,.webp"
                                        class="form-control @error('qris_image') is-invalid @enderror"
                                    >
                                    @error('qris_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    @if ($booth->qrisImageUrl())
                                        <div class="mt-2 p-2 rounded border bg-body d-inline-block">
                                            <span class="small text-muted-coop d-block mb-1">QR Code Pembayaran Saat Ini:</span>
                                            <img src="{{ $booth->qrisImageUrl() }}" alt="QR Code {{ $booth->name }}" class="rounded border mb-2 d-block" style="max-height: 150px; object-fit: contain;">
                                            <div class="form-check small mb-0">
                                                <input class="form-check-input" type="checkbox" name="remove_qris" id="remove_qris" value="1">
                                                <label class="form-check-label text-danger" for="remove_qris">
                                                    Hapus gambar QR Code saat disimpan
                                                </label>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-5">
                                    <label for="delivery_fee" class="form-label fw-semibold">Tarif Delivery / Pengantaran (Rp)</label>
                                    <input
                                        type="number"
                                        id="delivery_fee"
                                        name="delivery_fee"
                                        min="0"
                                        max="100000"
                                        step="500"
                                        value="{{ old('delivery_fee', (int) $booth->deliveryFeeAmount()) }}"
                                        class="form-control @error('delivery_fee') is-invalid @enderror"
                                        placeholder="Contoh: 1500"
                                        required
                                    >
                                    @error('delivery_fee')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">
                                        Tarif pengantaran warung ini (isi 0 jika gratis ongkir).
                                    </div>
                                </div>

                                <div class="col-md-7">
                                    <label for="payment_info" class="form-label fw-semibold">Keterangan / Instruksi Pembayaran</label>
                                    <input
                                        type="text"
                                        id="payment_info"
                                        name="payment_info"
                                        value="{{ old('payment_info', $booth->payment_info) }}"
                                        class="form-control @error('payment_info') is-invalid @enderror"
                                        placeholder="Contoh: Tunai saat pengambilan atau transfer ke rekening/QRIS di atas"
                                        required
                                    >
                                    @error('payment_info')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <input type="hidden" name="allow_cash_on_site_present" value="1">
                                    <div class="form-check form-switch p-3 rounded border bg-body">
                                        <input
                                            class="form-check-input ms-0 me-2"
                                            type="checkbox"
                                            role="switch"
                                            id="allow_cash_on_site"
                                            name="allow_cash_on_site"
                                            value="1"
                                            {{ old('allow_cash_on_site', $booth->allowsCashOnSite()) ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label fw-semibold" for="allow_cash_on_site">
                                            Aktifkan Pilihan Bayar di Tempat (Tunai di Warung)
                                        </label>
                                        <div class="small text-muted-coop mt-1">
                                            Jika dinonaktifkan, pilihan <strong>Bayar di Tempat</strong> dikunci saat checkout dan pembeli hanya bisa memilih <strong>Transfer / QRIS</strong> atau <strong>Delivery</strong>.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">Deskripsi Warung</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="3"
                            class="form-control @error('description') is-invalid @enderror"
                            required
                        >{{ old('description', $booth->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch p-3 rounded border bg-body-tertiary">
                            <input
                                class="form-check-input ms-0 me-2"
                                type="checkbox"
                                role="switch"
                                id="is_open"
                                name="is_open"
                                value="1"
                                {{ old('is_open', $booth->is_open) ? 'checked' : '' }}
                            >
                            <label class="form-check-label fw-semibold" for="is_open">
                                Status Warung Sedang Buka (Dapat Menerima Pesanan Pembeli)
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                        Kembali ke Monitoring
                    </a>
                    <button type="submit" class="btn btn-coop-primary px-4">
                        Simpan Perubahan Profil Warung
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
