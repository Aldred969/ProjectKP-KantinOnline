@extends('layouts.app')

@section('title', 'Masuk ke Akun')

@push('styles')
<style>
    .login-shell {
        max-width: 460px;
        margin: 1.75rem auto 2.5rem;
    }

    .login-card {
        background-color: var(--coop-card-bg);
        border: 1px solid var(--coop-border);
        border-radius: 16px;
        box-shadow: var(--coop-shadow-md);
        overflow: hidden;
        position: relative;
    }

    .login-card::before {
        content: "";
        display: block;
        height: 4px;
        background: linear-gradient(90deg, var(--coop-navy) 0%, #D97706 100%);
    }

    .login-card-body {
        padding: 2rem 2rem 1.75rem;
    }

    .login-brand-header {
        text-align: center;
        margin-bottom: 1.65rem;
    }

    .login-logo-frame {
        width: 56px;
        height: 56px;
        margin: 0 auto 0.85rem;
        border-radius: 14px;
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.45rem;
    }

    .login-eyebrow {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--coop-amber);
        margin-bottom: 0.25rem;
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
        min-height: 44px;
        padding-left: 2.6rem;
        border-radius: 10px;
    }

    .login-input-wrap.has-toggle .form-control {
        padding-right: 3rem;
    }

    .login-input-wrap.has-toggle .form-control.is-invalid {
        background-position: right 2.85rem center;
        padding-right: 4.5rem;
    }

    .login-password-toggle {
        position: absolute;
        right: 0.25rem;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: var(--coop-text-muted);
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .login-password-toggle:hover {
        background-color: var(--coop-surface);
        color: var(--coop-text-main);
    }

    .login-submit-btn {
        min-height: 46px;
        border-radius: 10px;
        font-weight: 600;
    }

    .login-register-box {
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
        border-radius: 12px;
        padding: 0.95rem 1.05rem;
        font-size: 0.84rem;
    }

    .login-back-link {
        color: var(--coop-text-muted);
        font-size: 0.85rem;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.6rem;
        border-radius: 8px;
        transition: color 0.15s ease, background-color 0.15s ease;
    }

    .login-back-link:hover {
        color: var(--coop-text-main);
        background-color: var(--coop-surface);
    }

    @media (max-width: 575.98px) {
        .login-shell {
            margin: 0.75rem auto 1.75rem;
        }

        .login-card-body {
            padding: 1.5rem 1.25rem 1.35rem;
        }
    }
</style>
@endpush

@section('content')
<div class="login-shell">
    <div class="login-card">
        <div class="login-card-body">
            <div class="login-brand-header">
                <div class="login-logo-frame">
                    <img
                        src="{{ asset('images/logo-unsada.png') }}"
                        alt="Logo Universitas Darma Persada"
                        width="40"
                        height="40"
                        style="object-fit: contain;"
                    >
                </div>
                <div class="login-eyebrow">Kantin Online UMKM UNSADA</div>
                <h1 class="h4 fw-bold mb-1">Selamat Datang Kembali</h1>
                <p class="small text-muted-coop mb-0">
                    Masukkan alamat email dan kata sandi akun Anda untuk melanjutkan.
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
                            Ingat sesi saya
                        </label>
                    </div>
                    <a href="{{ route('password.request') }}" id="forgotPasswordLink" class="small fw-semibold text-decoration-none">
                        Lupa kata sandi?
                    </a>
                </div>

                <div class="d-grid">
                    <button type="submit" id="loginSubmitBtn" class="btn btn-coop-primary login-submit-btn justify-content-center">
                        <span id="loginSubmitText">Masuk ke Sistem</span>
                        <span id="loginSubmitSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
                    </button>
                </div>
            </form>

            <hr class="my-4">

            <div class="login-register-box">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="fw-semibold">Belum memiliki akun Pembeli?</div>
                        <div class="small text-muted-coop">Daftar gratis untuk mulai memesan menu kantin.</div>
                    </div>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-outline-primary px-3 fw-semibold">
                        Daftar Akun
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('home') }}" class="login-back-link">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="19" y1="12" x2="5" y2="12"/>
                <polyline points="12 19 5 12 12 5"/>
            </svg>
            <span>Kembali ke Beranda</span>
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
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
