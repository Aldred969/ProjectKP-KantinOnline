@extends('layouts.app')

@section('title', 'Atur Ulang Kata Sandi')

@section('content')
<div class="row justify-content-center py-2">
    <div class="col-lg-5">
        <div class="card card-coop shadow-sm p-4">
            <div class="mb-3">
                <span class="badge bg-success mb-2">Verifikasi Token Reset (Khusus Pembeli)</span>
                <h1 class="h4 fw-bold mb-1">Buat Kata Sandi Baru</h1>
                <p class="small text-muted-coop mb-0">
                    Masukkan kata sandi baru minimal 8 karakter untuk akun <strong>Pembeli</strong> Anda. Setelah disimpan, tautan reset ini tidak dapat digunakan kembali.
                </p>
            </div>

            <form action="{{ route('password.update') }}" method="POST" novalidate>
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Alamat Email Akun</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $email) }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="nama@email.com"
                        required
                    >
                    @error('email')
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
                        autofocus
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold">Ulangi Kata Sandi Baru</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi kata sandi baru"
                        required
                    >
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-coop-amber justify-content-center">
                        Simpan Kata Sandi Baru
                    </button>
                </div>
            </form>

            <hr class="my-4">

            <div class="text-center small">
                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Kembali ke halaman Masuk</a>
            </div>
        </div>
    </div>
</div>
@endsection
