@extends('layouts.app')

@section('title', 'Pengaturan Akun & Keamanan Penjual')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <span class="badge bg-success mb-1">User Control Akun Penjual UMKM</span>
        <h1 class="h3 fw-bold mb-1">Pengaturan Akun & Keamanan</h1>
        <p class="small text-muted-coop mb-0">
            Kelola kredensial login akun Penjual Anda (ubah alamat email login dan kata sandi) secara mandiri.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('penjual.booth.edit') }}" class="btn btn-outline-primary">
            Pengaturan Profil Warung
        </a>
        <a href="{{ route('penjual.dashboard') }}" class="btn btn-outline-secondary">
            Kembali ke Dashboard
        </a>
    </div>
</div>

<!-- Kartu Ringkasan Identitas Akun Penjual & Outlet -->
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
                        <span class="badge bg-success text-uppercase">{{ $user->role }}</span>
                    </div>
                    <div class="small text-muted-coop mt-1 code-order">{{ $user->email }}</div>
                    <div class="small text-muted-coop">
                        Akun aktif sejak {{ $user->created_at?->format('d M Y') ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="p-3 rounded border bg-body-tertiary small">
                <div class="text-muted-coop">Outlet / Warung Terhubung:</div>
                <div class="fw-bold">{{ $booth->name }}</div>
                <div class="text-muted-coop">{{ $booth->location ?: 'Area Koperasi UNSADA' }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 align-items-start">
    <!-- Kolom Kiri: Pengaturan Nama & Ubah Email Login -->
    <div class="col-lg-6">
        <div class="card card-coop shadow-sm p-4 h-100">
            <div class="mb-3 pb-2 border-bottom">
                <h2 class="h5 fw-bold mb-1">Ubah Email Login & Nama Pemilik</h2>
                <p class="small text-muted-coop mb-0">
                    Alamat email ini digunakan saat masuk ke portal Penjual melalui halaman login terpadu.
                </p>
            </div>

            <form action="{{ route('penjual.account.email') }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Pemilik / Penanggung Jawab Outlet</label>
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

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Alamat Email Login</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="email@outlet.test"
                        required
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label fw-semibold">Nomor Telepon / WhatsApp Pemilik & Warung</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $user->phone ?: $booth->phone) }}"
                        class="form-control @error('phone') is-invalid @enderror"
                        placeholder="0812xxxxxxxx"
                    >
                    <div class="form-text small">
                        Tersinkron otomatis dengan kontak pada halaman Profil Warung Anda.
                    </div>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label fw-semibold">Alamat Lokasi Warung</label>
                    <textarea
                        id="address"
                        name="address"
                        rows="2"
                        class="form-control @error('address') is-invalid @enderror"
                        placeholder="Alamat dari Lokasi UMKM"
                    >{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Peran Akun</label>
                    <input
                        type="text"
                        class="form-control bg-body-secondary"
                        value="Penjual UMKM"
                        readonly
                        aria-readonly="true"
                    >
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-coop-primary justify-content-center">
                        Simpan Perubahan Email & Nama
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Kolom Kanan: Pengaturan Ubah Kata Sandi -->
    <div class="col-lg-6">
        <div class="card card-coop shadow-sm p-4 h-100">
            <div class="mb-3 pb-2 border-bottom">
                <h2 class="h5 fw-bold mb-1">Ubah Kata Sandi</h2>
                <p class="small text-muted-coop mb-0">
                    Disarankan segera mengubah kata sandi awal yang diberikan Kepala Koperasi demi keamanan akun outlet Anda.
                </p>
            </div>

            <form action="{{ route('penjual.account.password') }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label fw-semibold">Kata Sandi Saat Ini</label>
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        class="form-control @error('current_password') is-invalid @enderror"
                        placeholder="Masukkan kata sandi saat ini"
                        required
                    >
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Kata Sandi Baru (Min. 8 Karakter)</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan kata sandi baru"
                        required
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi Baru</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi kata sandi baru"
                        required
                    >
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-coop-amber justify-content-center">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
