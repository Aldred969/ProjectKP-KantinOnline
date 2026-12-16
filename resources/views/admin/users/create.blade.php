@extends('layouts.app')

@section('title', 'Buat Akun Pengguna Baru')

@push('styles')
<style>
    .role-option-card {
        display: block;
        border: 1.5px solid var(--coop-border);
        border-radius: 10px;
        padding: 0.85rem 1rem;
        cursor: pointer;
        background-color: var(--coop-card-bg);
        transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
    }

    .role-option-card:hover {
        border-color: var(--coop-navy);
    }

    .role-option-input:checked + .role-option-card {
        border-color: var(--coop-navy);
        background-color: var(--coop-amber-bg);
        box-shadow: 0 4px 12px rgba(27, 54, 93, 0.1);
    }
</style>
@endpush

@section('content')
@php
    $selectedRole = old('role', $defaultRole ?? 'pembeli');
@endphp

<div class="row justify-content-center py-2">
    <div class="col-lg-7">
        <div class="card card-coop shadow-sm p-4">
            <div class="mb-4">
                <span class="badge bg-warning text-dark fw-semibold mb-2">
                    Kewenangan Kepala Koperasi UMKM
                </span>
                <h1 class="h4 fw-bold mb-1">Buat Akun Pengguna Baru</h1>
                <p class="small text-muted-coop mb-0">
                    Buatkan akun login untuk <strong>Pembeli</strong>, <strong>Penjual / Pemilik Warung</strong>, atau <strong>Kepala Koperasi (Admin)</strong>. Untuk akun Penjual, profil warung awal akan langsung tersedia agar dapat segera diatur oleh Admin maupun Penjual.
                </p>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST" novalidate>
                @csrf

                <!-- Pilihan Role Pengguna -->
                <div class="mb-4">
                    <label class="form-label fw-semibold d-block mb-2">Pilih Peran (Role) Akun</label>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <input
                                type="radio"
                                class="visually-hidden role-option-input"
                                name="role"
                                id="role_pembeli"
                                value="pembeli"
                                {{ $selectedRole === 'pembeli' ? 'checked' : '' }}
                            >
                            <label for="role_pembeli" class="role-option-card h-100">
                                <div class="fw-bold small mb-1">Pembeli</div>
                                <div class="text-muted-coop" style="font-size: 0.76rem;">
                                    Dapat memesan menu kantin dan memberi ulasan.
                                </div>
                            </label>
                        </div>

                        <div class="col-md-4">
                            <input
                                type="radio"
                                class="visually-hidden role-option-input"
                                name="role"
                                id="role_penjual"
                                value="penjual"
                                {{ $selectedRole === 'penjual' ? 'checked' : '' }}
                            >
                            <label for="role_penjual" class="role-option-card h-100">
                                <div class="fw-bold small mb-1">Penjual / Warung</div>
                                <div class="text-muted-coop" style="font-size: 0.76rem;">
                                    Otomatis dibuatkan profil warung untuk kelola menu & pesanan.
                                </div>
                            </label>
                        </div>

                        <div class="col-md-4">
                            <input
                                type="radio"
                                class="visually-hidden role-option-input"
                                name="role"
                                id="role_admin"
                                value="admin"
                                {{ $selectedRole === 'admin' ? 'checked' : '' }}
                            >
                            <label for="role_admin" class="role-option-card h-100">
                                <div class="fw-bold small mb-1">Kepala Koperasi</div>
                                <div class="text-muted-coop" style="font-size: 0.76rem;">
                                    Akses monitoring penjualan, kelola user, dan edit warung.
                                </div>
                            </label>
                        </div>
                    </div>
                    @error('role')
                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Contoh: Ibu Ratna Dewi / Budi Santoso"
                            required
                            autofocus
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
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="nama@email.com"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">Nomor Telepon / WhatsApp (Opsional)</label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            class="form-control @error('phone') is-invalid @enderror"
                            placeholder="Contoh: 0812xxxxxxxx"
                        >
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="address" class="form-label fw-semibold">Alamat / Fakultas / Unit (Opsional)</label>
                        <input
                            type="text"
                            id="address"
                            name="address"
                            value="{{ old('address') }}"
                            class="form-control @error('address') is-invalid @enderror"
                            placeholder="Contoh: Fakultas Teknik UNSADA"
                        >
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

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

                <div class="d-flex flex-wrap justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-coop-primary px-4">
                        Simpan & Buat Akun User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
