@extends('layouts.app')

@section('title', 'Profil & Pengaturan Kepala Koperasi')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <span class="badge bg-warning text-dark fw-semibold mb-1">Pengaturan Akun Kepala Koperasi UMKM</span>
        <h1 class="h3 fw-bold mb-1">Profil & Keamanan Admin</h1>
        <p class="small text-muted-coop mb-0">
            Kelola informasi profil pengelola Koperasi UMKM, perbarui alamat email login, atau ubah kata sandi akun Anda.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.sellers.create') }}" class="btn btn-outline-primary">
            + Buat Akun Outlet
        </a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            Kembali ke Monitoring
        </a>
    </div>
</div>

<!-- Kartu Ringkasan Identitas Admin & Lingkup Koperasi -->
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
                        <span class="badge bg-warning text-dark text-uppercase">Kepala Koperasi (Admin)</span>
                    </div>
                    <div class="small text-muted-coop mt-1 code-order">{{ $user->email }}</div>
                    <div class="small text-muted-coop">
                        Akun aktif sejak {{ $user->created_at?->format('d M Y') ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="row g-2 text-center">
                <div class="col-4">
                    <div class="p-2 rounded border bg-body-tertiary">
                        <div class="small text-muted-coop">Outlet</div>
                        <div class="h5 fw-bold mb-0">{{ $totalBooths }}</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-2 rounded border bg-body-tertiary">
                        <div class="small text-muted-coop">Penjual</div>
                        <div class="h5 fw-bold mb-0">{{ $totalSellers }}</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-2 rounded border bg-body-tertiary">
                        <div class="small text-muted-coop">Pembeli</div>
                        <div class="h5 fw-bold mb-0">{{ $totalBuyers }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 align-items-start">
    <!-- Kolom Kiri: Pengaturan Detail Profil & Email Login Admin -->
    <div class="col-lg-7">
        <div class="card card-coop shadow-sm p-4 h-100">
            <div class="mb-3 pb-2 border-bottom">
                <h2 class="h5 fw-bold mb-1">Detail Profil & Email Login</h2>
                <p class="small text-muted-coop mb-0">
                    Perbarui nama pengelola, alamat email login, nomor kontak, serta informasi kantor unit koperasi.
                </p>
            </div>

            <form action="{{ route('admin.profile.update') }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap Kepala Koperasi</label>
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
                        <label for="email" class="form-label fw-semibold">Alamat Email Login</label>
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
                            placeholder="0811xxxxxxxx"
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
                            value="Kepala Koperasi UMKM (Admin)"
                            readonly
                            aria-readonly="true"
                        >
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label fw-semibold">Alamat / Unit Kantor Koperasi</label>
                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            class="form-control @error('address') is-invalid @enderror"
                            placeholder="Contoh: Gedung Koperasi & IJK Universitas Darma Persada"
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

    <!-- Kolom Kanan: Pengaturan Ubah Kata Sandi Admin -->
    <div class="col-lg-5">
        <div class="card card-coop shadow-sm p-4 h-100">
            <div class="mb-3 pb-2 border-bottom">
                <h2 class="h5 fw-bold mb-1">Ubah Kata Sandi</h2>
                <p class="small text-muted-coop mb-0">
                    Disarankan mengganti kata sandi bawaan secara berkala demi menjaga keamanan akses monitoring koperasi.
                </p>
            </div>

            <form action="{{ route('admin.profile.password') }}" method="POST" novalidate>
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
