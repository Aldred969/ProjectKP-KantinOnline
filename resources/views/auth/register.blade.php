@extends('layouts.app')

@section('title', 'Registrasi Akun Pembeli')

@section('content')
<div class="row justify-content-center py-2">
    <div class="col-lg-7">
        <div class="card card-coop shadow-sm p-4">
            <div class="mb-3">
                <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle mb-2">
                    Pendaftaran Khusus Pembeli
                </span>
                <h1 class="h4 fw-bold mb-1">Registrasi Akun Pembeli Baru</h1>
                <p class="small text-muted-coop mb-0">
                    Formulir pendaftaran mandiri ini diperuntukkan bagi <strong>Pembeli</strong> (Mahasiswa, Dosen, Staf, dan Pengunjung) untuk memesan produk kuliner UMKM.
                </p>
            </div>

            <div class="alert alert-warning border-0 small mb-4" role="note">
                <strong>Informasi bagi Pelaku UMKM / Outlet Baru:</strong>
                Pendaftaran akun <strong>Penjual (Outlet/Warung Online)</strong> tidak dilakukan melalui halaman ini, melainkan dibuatkan dan diberikan secara resmi oleh <strong>Kepala Koperasi UMKM</strong> saat pendaftaran outlet baru di Koperasi Kampus.
            </div>

            <form action="{{ route('register.submit') }}" method="POST" novalidate>
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap Pembeli</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Nama lengkap Anda"
                            required
                            autofocus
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
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="contoh@mahasiswa.test"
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
                            value="{{ old('phone') }}"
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
                            value="Pembeli (Pemesanan Produk UMKM)"
                            readonly
                            aria-readonly="true"
                        >
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label fw-semibold">Alamat / Informasi Fakultas atau Unit</label>
                        <textarea
                            id="address"
                            name="address"
                            rows="2"
                            class="form-control @error('address') is-invalid @enderror"
                            placeholder="Contoh: Fakultas Teknik Universitas Darma Persada"
                            required
                        >{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold">Kata Sandi (Minimal 8 Karakter)</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label fw-semibold">Ulangi Kata Sandi</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            required
                        >
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-coop-primary justify-content-center">
                        Daftarkan Akun Pembeli
                    </button>
                </div>
            </form>

            <hr class="my-4">

            <div class="text-center small">
                Sudah memiliki akun Pembeli, Penjual, atau Kepala Koperasi?
                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk di sini</a>
            </div>
        </div>
    </div>
</div>
@endsection
