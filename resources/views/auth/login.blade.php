@extends('layouts.app')

@section('title', 'Masuk ke Akun')

@section('content')
<div class="row justify-content-center align-items-start g-4 py-2">
    <div class="col-lg-5">
        <div class="card card-coop shadow-sm p-4">
            <div class="mb-3">
                <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle mb-2">
                    Autentikasi Terpadu Satu Pintu
                </span>
                <h1 class="h4 fw-bold mb-1">Masuk ke Booth Online UMKM</h1>
                <p class="small text-muted-coop mb-0">
                    Gunakan formulir ini untuk masuk sebagai <strong>Pembeli</strong>, <strong>Penjual UMKM</strong>, maupun <strong>Kepala Koperasi UMKM (Admin)</strong>. Sistem akan mengarahkan Anda ke halaman sesuai peran akun.
                </p>
            </div>

            <form action="{{ route('login.submit') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Alamat Email</label>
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

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Kata Sandi</label>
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

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                    <label class="form-check-label small" for="remember">
                        Ingat sesi masuk saya di perangkat ini
                    </label>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-coop-primary justify-content-center">
                        Masuk ke Sistem
                    </button>
                </div>
            </form>

            <hr class="my-4">

            <div class="text-center small mb-2">
                Belum memiliki akun <strong>Pembeli</strong>?
                <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar Akun Pembeli</a>
            </div>
            <div class="p-2 rounded bg-body-tertiary border text-center small text-muted-coop">
                Khusus <strong>Penjual / Outlet UMKM Baru</strong>, pembuatan akun login dilakukan langsung oleh <strong>Kepala Koperasi UMKM</strong>.
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card card-coop shadow-sm p-4">
            <h2 class="h5 fw-bold mb-2">Daftar Akun Pengujian (Database Seeder)</h2>
            <p class="small text-muted-coop mb-3">
                Klik tombol <strong>Isi Otomatis</strong> pada salah satu baris di bawah ini untuk menguji akses login tiap peran pengguna (Kata sandi seluruh akun uji: <code class="code-order">password123</code>).
            </p>

            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Peran</th>
                            <th>Nama & Outlet</th>
                            <th>Email</th>
                            <th class="text-end">Aksi Uji</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge bg-dark">Kepala Koperasi</span></td>
                            <td class="small">
                                <div class="fw-semibold">Drs. Bambang Suryono</div>
                                <div class="text-muted-coop">Monitoring & Buat Akun Outlet</div>
                            </td>
                            <td class="small code-order">admin@koperasi.unsada.ac.id</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary quick-fill-btn" data-email="admin@koperasi.unsada.ac.id" data-pass="password123">
                                    Isi Otomatis
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-success">Penjual 1</span></td>
                            <td class="small">
                                <div class="fw-semibold">Sari Rahmawati</div>
                                <div class="text-muted-coop">Dapur Nusantara Bu Sari</div>
                            </td>
                            <td class="small code-order">penjual1@umkm.test</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-success quick-fill-btn" data-email="penjual1@umkm.test" data-pass="password123">
                                    Isi Otomatis
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-success">Penjual 2</span></td>
                            <td class="small">
                                <div class="fw-semibold">Dimas Prasetyo</div>
                                <div class="text-muted-coop">Kedai Seduh Kampus</div>
                            </td>
                            <td class="small code-order">penjual2@umkm.test</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-success quick-fill-btn" data-email="penjual2@umkm.test" data-pass="password123">
                                    Isi Otomatis
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-primary">Pembeli 1</span></td>
                            <td class="small">
                                <div class="fw-semibold">Wira Buana Dikusuma</div>
                                <div class="text-muted-coop">Mahasiswa FT UNSADA</div>
                            </td>
                            <td class="small code-order">pembeli1@mahasiswa.test</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-secondary quick-fill-btn" data-email="pembeli1@mahasiswa.test" data-pass="password123">
                                    Isi Otomatis
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.quick-fill-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            var emailInput = document.getElementById('email');
            var passInput = document.getElementById('password');
            if (emailInput && passInput) {
                emailInput.value = button.getAttribute('data-email');
                passInput.value = button.getAttribute('data-pass');
                emailInput.focus();
            }
        });
    });
</script>
@endpush
