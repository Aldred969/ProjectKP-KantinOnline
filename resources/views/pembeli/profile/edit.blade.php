@extends('layouts.app')

@section('title', 'Profil Akun Pembeli')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <span class="badge bg-primary mb-1">Detail & Pengaturan Akun Pembeli</span>
        <h1 class="h3 fw-bold mb-1">Profil Saya</h1>
        <p class="small text-muted-coop mb-0">
            Lihat detail informasi akun Anda, perbarui data kontak, atau ubah kata sandi demi keamanan akun.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('pembeli.orders.index') }}" class="btn btn-outline-primary">
            Lihat Pesanan Saya
        </a>
        <a href="{{ route('pembeli.dashboard') }}" class="btn btn-outline-secondary">
            Kembali ke Dashboard
        </a>
    </div>
</div>

<!-- Kartu Ringkasan Identitas Akun Pembeli -->
<div class="card card-coop shadow-sm p-4 mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-md-7">
            <div class="d-flex align-items-center gap-3">
                <div
                    class="rounded d-flex align-items-center justify-content-center fw-bold fs-4 flex-shrink-0"
                    style="width: 56px; height: 56px; background-color: var(--coop-navy); color: #FFFFFF;"
                    aria-hidden="true"
                >
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h2 class="h5 fw-bold mb-0">{{ $user->name }}</h2>
                        <span class="badge bg-primary text-uppercase">{{ $user->role }}</span>
                    </div>
                    <div class="small text-muted-coop mt-1">{{ $user->email }}</div>
                    <div class="small text-muted-coop">
                        Terdaftar sejak {{ $user->created_at?->format('d M Y') ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="row g-2 text-center">
                <div class="col-6">
                    <div class="p-2 rounded border bg-body-tertiary">
                        <div class="small text-muted-coop">Total Pesanan</div>
                        <div class="h5 fw-bold mb-0">{{ $totalOrders }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-2 rounded border bg-body-tertiary">
                        <div class="small text-muted-coop">Ulasan Diberikan</div>
                        <div class="h5 fw-bold mb-0">{{ $totalRatings }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 align-items-start">
    <!-- Kolom Kiri: Detail & Edit Data Profil Pembeli -->
    <div class="col-lg-7">
        <div class="card card-coop shadow-sm p-4 h-100">
            <div class="mb-3 pb-2 border-bottom">
                <h2 class="h5 fw-bold mb-1">Detail Informasi Akun</h2>
                <p class="small text-muted-coop mb-0">
                    Pastikan nomor WhatsApp dan alamat/unit Anda aktif agar penjual mudah menghubungi saat pesanan siap atau diantarkan.
                </p>
            </div>

            <form action="{{ route('pembeli.profile.update') }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            class="form-control @error('name') is-invalid @enderror"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Alamat Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            class="form-control @error('email') is-invalid @enderror"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">Nomor Telepon / WhatsApp</label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone', $user->phone) }}"
                            class="form-control @error('phone') is-invalid @enderror"
                            placeholder="0812xxxxxxxx"
                            required
                        >
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Peran Akun</label>
                        <input
                            type="text"
                            class="form-control bg-body-secondary"
                            value="Pembeli"
                            readonly
                            aria-readonly="true"
                        >
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label fw-semibold">Alamat / Informasi Fakultas atau Unit</label>
                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            class="form-control @error('address') is-invalid @enderror"
                            placeholder="Contoh: Fakultas Teknik Universitas Darma Persada"
                            required
                        >{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-coop-primary px-4">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Kolom Kanan: Pengaturan Ubah Kata Sandi -->
    <div class="col-lg-5">
        @include('partials.change-password-card', [
            'idPrefix' => 'pembeliSelfPwd',
            'action' => route('pembeli.profile.password'),
            'title' => 'Ubah Kata Sandi',
            'subtitle' => 'Masukkan kata sandi saat ini untuk verifikasi, lalu tentukan kata sandi baru minimal 8 karakter.',
            'requireCurrent' => true,
            'showGenerator' => false,
            'submitLabel' => 'Perbarui Kata Sandi',
        ])
    </div>
</div>
@endsection
