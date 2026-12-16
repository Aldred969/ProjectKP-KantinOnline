@extends('layouts.app')

@section('title', 'Masuk ke Akun')

@push('styles')
<style>
    .login-shell {
        max-width: 960px;
        margin: 1rem auto 2rem;
    }

    .login-card-wrap {
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--coop-shadow-md);
    }

    .login-brand-panel {
        background: linear-gradient(155deg, var(--coop-navy) 0%, var(--coop-navy-dark) 100%);
        color: #FFFFFF;
        padding: 2.25rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .login-brand-panel::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 4px;
        background: linear-gradient(90deg, #D97706 0%, #F59E0B 100%);
    }

    .login-role-tabs {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.45rem;
        background-color: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 10px;
        padding: 0.3rem;
    }

    .login-role-tab {
        border: 0;
        background: transparent;
        color: rgba(255, 255, 255, 0.84);
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.55rem 0.4rem;
        min-height: 40px;
        border-radius: 8px;
        transition: background-color 0.16s ease, color 0.16s ease, box-shadow 0.16s ease;
    }

    .login-role-tab:hover {
        color: #FFFFFF;
        background-color: rgba(255, 255, 255, 0.1);
    }

    .login-role-tab.is-active {
        background-color: #FFFFFF;
        color: #0F172A;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.22);
    }

    .login-role-info-box {
        background-color: rgba(255, 255, 255, 0.09);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        padding: 1.15rem;
    }

    .login-role-feature-list {
        list-style: none;
        padding: 0;
        margin: 0.75rem 0 0;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .login-role-feature-list li {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        font-size: 0.84rem;
        color: rgba(248, 250, 252, 0.92);
        line-height: 1.4;
    }

    .login-role-check {
        color: #FBBF24;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .login-form-panel {
        background-color: var(--coop-card-bg);
        padding: 2.25rem;
    }

    .login-input-wrap {
        position: relative;
    }

    .login-input-icon {
        position: absolute;
        left: 0.9rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--coop-text-muted);
        pointer-events: none;
        display: inline-flex;
        align-items: center;
    }

    .login-input-wrap .form-control {
        padding-left: 2.6rem;
        border-radius: 9px;
    }

    .login-input-wrap.has-toggle .form-control {
        padding-right: 3rem;
    }

    .login-password-toggle {
        position: absolute;
        right: 0.35rem;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: var(--coop-text-muted);
        width: 38px;
        height: 38px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .login-password-toggle:hover {
        background-color: var(--coop-surface);
        color: var(--coop-text-main);
    }

    .login-context-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        background-color: var(--coop-amber-bg);
        color: var(--coop-amber);
        border: 1px solid rgba(180, 83, 9, 0.28);
    }

    .login-help-note {
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
        border-radius: 10px;
        padding: 0.85rem 1rem;
        font-size: 0.82rem;
    }

    @media (max-width: 991.98px) {
        .login-brand-panel,
        .login-form-panel {
            padding: 1.5rem;
        }
    }
</style>
@endpush

@section('content')
<div class="login-shell">
    <div class="card card-coop login-card-wrap border">
        <div class="row g-0">
            <!-- Panel Kiri: Identitas Sistem & Panduan Peran Interaktif -->
            <div class="col-lg-5 login-brand-panel">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <img
                            src="{{ asset('images/logo-unsada.png') }}"
                            alt="Logo Universitas Darma Persada"
                            width="46"
                            height="46"
                            style="object-fit: contain; filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.35));"
                        >
                        <div>
                            <div class="fw-bold fs-6 lh-sm">Kantin Online UMKM</div>
                            <div class="small" style="color: rgba(226, 232, 240, 0.85);">
                                Unit Koperasi Universitas Darma Persada
                            </div>
                        </div>
                    </div>

                    <h1 class="h4 fw-bold text-white mb-2">Satu Pintu Masuk untuk Semua Peran</h1>
                    <p class="small mb-4" style="color: rgba(226, 232, 240, 0.88); line-height: 1.55;">
                        Pilih peran di bawah ini untuk melihat panduan singkat akses akun Anda. Sistem akan otomatis mengarahkan ke halaman utama sesuai peran akun yang digunakan saat masuk.
                    </p>

                    <!-- Tab Panduan Peran Interaktif -->
                    <div class="login-role-tabs mb-3" role="tablist" aria-label="Panduan akses berdasarkan peran pengguna">
                        <button
                            type="button"
                            class="login-role-tab is-active"
                            data-login-role="pembeli"
                            role="tab"
                            aria-selected="true"
                        >
                            Pembeli
                        </button>
                        <button
                            type="button"
                            class="login-role-tab"
                            data-login-role="penjual"
                            role="tab"
                            aria-selected="false"
                        >
                            Penjual
                        </button>
                        <button
                            type="button"
                            class="login-role-tab"
                            data-login-role="admin"
                            role="tab"
                            aria-selected="false"
                        >
                            Koperasi
                        </button>
                    </div>

                    <!-- Isi Panduan Dinamis Sesuai Peran Dipilih -->
                    <div class="login-role-info-box" aria-live="polite">
                        <div class="fw-bold text-white small" id="roleGuideHeading">Masuk sebagai Pembeli</div>
                        <p class="small mb-0 mt-1" id="roleGuideSummary" style="color: rgba(226, 232, 240, 0.88);">
                            Untuk mahasiswa, dosen, staf, dan pengunjung kantin kampus.
                        </p>
                        <ul class="login-role-feature-list" id="roleGuidePoints">
                            <li>
                                <span class="login-role-check" aria-hidden="true">&#10003;</span>
                                <span>Pesan makanan dan minuman dari warung UMKM tanpa antre lama.</span>
                            </li>
                            <li>
                                <span class="login-role-check" aria-hidden="true">&#10003;</span>
                                <span>Pantau status pesanan secara langsung hingga siap diambil atau diantar.</span>
                            </li>
                            <li>
                                <span class="login-role-check" aria-hidden="true">&#10003;</span>
                                <span>Dapat mendaftar mandiri dan memakai fitur Lupa Kata Sandi.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="pt-4 mt-4 border-top border-light border-opacity-25 small" style="color: rgba(226, 232, 240, 0.82);">
                    Butuh melihat menu terlebih dahulu?
                    <a href="{{ route('home') }}" class="text-warning fw-semibold text-decoration-none">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>

            <!-- Panel Kanan: Formulir Masuk Terpadu (Tetap 1 Tampilan Konsisten untuk Semua Peran) -->
            <div class="col-lg-7 login-form-panel d-flex flex-column justify-content-center">
                <div class="mb-4">
                    <span class="login-context-pill mb-2">
                        Masuk Terpadu
                    </span>
                    <h2 class="h4 fw-bold mb-1">Selamat Datang Kembali</h2>
                    <p class="small text-muted-coop mb-0">
                        Masukkan alamat email dan kata sandi terdaftar Anda untuk masuk ke Kantin Online UMKM.
                    </p>
                </div>

                <form action="{{ route('login.submit') }}" method="POST" id="unifiedLoginForm" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                        <div class="login-input-wrap">
                            <span class="login-input-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                    <polyline points="22,6 12,13 2,6"/>
                                </svg>
                            </span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="nama@email.com"
                                autocomplete="email"
                                required
                                autofocus
                            >
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label for="password" class="form-label fw-semibold small">Kata Sandi</label>
                        <div class="login-input-wrap has-toggle">
                            <span class="login-input-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan kata sandi Anda"
                                autocomplete="current-password"
                                required
                            >
                            <button
                                type="button"
                                id="togglePasswordBtn"
                                class="login-password-toggle"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                            >
                                <svg id="iconEyeShow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg id="iconEyeHide" class="d-none" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                                    <line x1="1" y1="1" x2="23" y2="23"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div id="capsLockWarning" class="small text-warning-emphasis fw-semibold mt-1 d-none" role="status">
                            Perhatian: Tombol Caps Lock pada keyboard sedang aktif.
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 mb-4">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                            <label class="form-check-label small" for="remember">
                                Ingat sesi saya di perangkat ini
                            </label>
                        </div>
                        <a href="{{ route('password.request') }}" id="forgotPasswordLink" class="small fw-semibold text-decoration-none">
                            Lupa kata sandi?
                        </a>
                    </div>

                    <div class="d-grid">
                        <button type="submit" id="loginSubmitBtn" class="btn btn-coop-primary justify-content-center py-2">
                            <span id="loginSubmitText">Masuk ke Sistem</span>
                            <span id="loginSubmitSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </form>

                <hr class="my-4">

                <!-- Bantuan Pendaftaran Pembeli & Info Akun -->
                <div class="login-help-note">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <div class="fw-bold mb-1">Belum memiliki akun Pembeli?</div>
                            <div class="text-muted-coop">
                                Daftar gratis dalam 1 menit untuk mulai memesan makanan & minuman di kantin.
                            </div>
                        </div>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-outline-primary px-3">
                            Daftar Akun Pembeli
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var roleConfigs = {
            pembeli: {
                guideHeading: 'Masuk sebagai Pembeli',
                guideSummary: 'Untuk mahasiswa, dosen, staf, dan pengunjung kantin kampus.',
                guidePoints: [
                    'Pesan makanan dan minuman dari warung UMKM tanpa antre lama.',
                    'Pantau status pesanan secara langsung hingga siap diambil atau diantar.',
                    'Dapat mendaftar mandiri dan memakai fitur Lupa Kata Sandi.'
                ]
            },
            penjual: {
                guideHeading: 'Masuk sebagai Penjual / Outlet',
                guideSummary: 'Khusus pelaku UMKM pengelola warung kuliner resmi di Koperasi UNSADA.',
                guidePoints: [
                    'Kelola profil warung, katalog menu, stok harian, dan QRIS pembayaran.',
                    'Proses pesanan online secara berurutan (Pesanan, Diproses, Siap).',
                    'Akun dan pemulihan akses Penjual dikelola melalui Kepala Koperasi UMKM.'
                ]
            },
            admin: {
                guideHeading: 'Masuk sebagai Kepala Koperasi',
                guideSummary: 'Panel pengawasan operasional dan administrasi seluruh outlet UMKM kampus.',
                guidePoints: [
                    'Pantau ringkasan omzet online dan offline seluruh warung secara real-time.',
                    'Tinjau performa produk serta riwayat transaksi tiap outlet UMKM.',
                    'Buat akun login untuk penjual atau outlet baru yang bergabung.'
                ]
            }
        };

        var roleTabs = Array.prototype.slice.call(document.querySelectorAll('[data-login-role]'));
        var guideHeading = document.getElementById('roleGuideHeading');
        var guideSummary = document.getElementById('roleGuideSummary');
        var guidePoints = document.getElementById('roleGuidePoints');

        function applyRoleGuide(roleKey) {
            var cfg = roleConfigs[roleKey] || roleConfigs.pembeli;

            roleTabs.forEach(function (tab) {
                var isActive = tab.getAttribute('data-login-role') === roleKey;
                tab.classList.toggle('is-active', isActive);
                tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });

            if (guideHeading) guideHeading.textContent = cfg.guideHeading;
            if (guideSummary) guideSummary.textContent = cfg.guideSummary;

            if (guidePoints) {
                guidePoints.innerHTML = '';
                cfg.guidePoints.forEach(function (text) {
                    var li = document.createElement('li');
                    var check = document.createElement('span');
                    check.className = 'login-role-check';
                    check.setAttribute('aria-hidden', 'true');
                    check.textContent = '\u2713';
                    var span = document.createElement('span');
                    span.textContent = text;
                    li.appendChild(check);
                    li.appendChild(span);
                    guidePoints.appendChild(li);
                });
            }
        }

        roleTabs.forEach(function (tab, idx) {
            tab.addEventListener('click', function () {
                applyRoleGuide(tab.getAttribute('data-login-role') || 'pembeli');
            });

            tab.addEventListener('keydown', function (event) {
                var nextIdx = null;
                if (event.key === 'ArrowRight') {
                    nextIdx = (idx + 1) % roleTabs.length;
                } else if (event.key === 'ArrowLeft') {
                    nextIdx = (idx - 1 + roleTabs.length) % roleTabs.length;
                }

                if (nextIdx !== null) {
                    event.preventDefault();
                    roleTabs[nextIdx].focus();
                    applyRoleGuide(roleTabs[nextIdx].getAttribute('data-login-role') || 'pembeli');
                }
            });
        });

        // Toggle Tampilkan / Sembunyikan Kata Sandi & Deteksi Caps Lock
        var passwordInput = document.getElementById('password');
        var togglePasswordBtn = document.getElementById('togglePasswordBtn');
        var iconEyeShow = document.getElementById('iconEyeShow');
        var iconEyeHide = document.getElementById('iconEyeHide');
        var capsWarning = document.getElementById('capsLockWarning');

        if (passwordInput && togglePasswordBtn) {
            togglePasswordBtn.addEventListener('click', function () {
                var isHidden = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isHidden ? 'text' : 'password');
                togglePasswordBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                togglePasswordBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');

                if (iconEyeShow && iconEyeHide) {
                    iconEyeShow.classList.toggle('d-none', isHidden);
                    iconEyeHide.classList.toggle('d-none', !isHidden);
                }
            });

            var checkCapsLock = function (event) {
                if (!capsWarning || typeof event.getModifierState !== 'function') {
                    return;
                }
                capsWarning.classList.toggle('d-none', !event.getModifierState('CapsLock'));
            };

            passwordInput.addEventListener('keydown', checkCapsLock);
            passwordInput.addEventListener('keyup', checkCapsLock);
            passwordInput.addEventListener('blur', function () {
                if (capsWarning) {
                    capsWarning.classList.add('d-none');
                }
            });
        }

        // Indikator Memproses saat Formulir Login Dikirim
        var loginForm = document.getElementById('unifiedLoginForm');
        var submitBtn = document.getElementById('loginSubmitBtn');
        var submitText = document.getElementById('loginSubmitText');
        var submitSpinner = document.getElementById('loginSubmitSpinner');

        if (loginForm && submitBtn) {
            loginForm.addEventListener('submit', function () {
                submitBtn.disabled = true;
                if (submitText) submitText.textContent = 'Memverifikasi akun...';
                if (submitSpinner) submitSpinner.classList.remove('d-none');
            });
        }
    })();
</script>
@endpush
