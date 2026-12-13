@extends('layouts.app')

@section('title', 'Lupa Kata Sandi')

@section('content')
<div class="row justify-content-center py-2">
    <div class="col-lg-5">
        <div class="card card-coop shadow-sm p-4">
            <div class="mb-3">
                <span class="badge bg-warning text-dark fw-semibold mb-2">
                    Pemulihan Akses Akun
                </span>
                <h1 class="h4 fw-bold mb-1">Lupa Kata Sandi</h1>
                <p class="small text-muted-coop mb-0">
                    Masukkan alamat email akun Anda (Pembeli, Penjual, atau Kepala Koperasi). Kami akan mengirimkan tautan aman untuk mengatur ulang kata sandi Anda.
                </p>
            </div>

            @if (session('local_reset_url'))
                <div class="alert alert-warning border-0 small mb-4" role="status">
                    <div class="fw-bold mb-1">Simulasi Email Lokal (MAIL_MAILER=log)</div>
                    <p class="mb-2">
                        Karena aplikasi sedang berjalan di mode lokal tanpa server SMTP eksternal, isi email juga tersimpan di <code>storage/logs/laravel.log</code>. Klik tombol di bawah ini untuk langsung membuka tautan reset kata sandi:
                    </p>
                    <a href="{{ session('local_reset_url') }}" class="btn btn-sm btn-coop-primary justify-content-center w-100">
                        Buka Halaman Atur Ulang Kata Sandi
                    </a>
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Alamat Email Terdaftar</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="nama@email.com"
                        required
                        autofocus
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-coop-primary justify-content-center">
                        Kirim Tautan Reset Kata Sandi
                    </button>
                </div>
            </form>

            <hr class="my-4">

            <div class="text-center small">
                Sudah ingat kata sandi Anda?
                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Kembali ke halaman Masuk</a>
            </div>
        </div>
    </div>
</div>
@endsection
