@extends('layouts.app')

@section('title', 'Buat Akun Login Penjual')

@section('content')
<div class="row justify-content-center py-2">
    <div class="col-lg-6">
        <div class="card card-coop shadow-sm p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start mb-3 gap-2">
                <div>
                    <span class="badge bg-warning text-dark fw-semibold mb-2">
                        Kewenangan Kepala Koperasi UMKM
                    </span>
                    <h1 class="h4 fw-bold mb-1">Buat Akun Login Penjual Baru</h1>
                    <p class="small text-muted-coop mb-0">
                        Buat kredensial login untuk pemilik outlet UMKM baru. Pengaturan detail profil outlet online (nama warung, lokasi, deskripsi, foto, kontak, dan produk) akan dilengkapi sendiri oleh Penjual setelah login.
                    </p>
                </div>
            </div>

            <form action="{{ route('admin.sellers.store') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Penjual / Pemilik Outlet</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Contoh: Ibu Ratna Dewi"
                        required
                        autofocus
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
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="contoh@umkm.test"
                        required
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold">Kata Sandi Awal (Min. 8 Karakter)</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan kata sandi"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label fw-semibold">Ulangi Kata Sandi Awal</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi kata sandi"
                            required
                        >
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-coop-primary px-4">
                        Buat Akun Login Penjual
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
