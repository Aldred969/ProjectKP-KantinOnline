@extends('layouts.app')

@section('title', 'Registrasi Akun Pembeli')

@push('styles')
<style>
    .register-shell {
        max-width: 620px;
        margin: 1.5rem auto 2.5rem;
    }

    .register-card {
        background-color: var(--coop-card-bg);
        border: 1px solid var(--coop-border);
        border-radius: 16px;
        box-shadow: var(--coop-shadow-md);
        overflow: hidden;
    }

    .register-card::before {
        content: "";
        display: block;
        height: 4px;
        background: linear-gradient(90deg, var(--coop-navy) 0%, #D97706 100%);
    }

    .register-card-body {
        padding: 2rem 2.15rem 1.85rem;
    }

    .register-brand-header {
        text-align: center;
        margin-bottom: 1.5rem;
    }

    .register-logo-frame {
        width: 54px;
        height: 54px;
        margin: 0 auto 0.8rem;
        border-radius: 14px;
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.45rem;
    }

    .register-eyebrow {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--coop-amber);
        margin-bottom: 0.25rem;
    }

    .register-progress-wrap {
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
        border-radius: 12px;
        padding: 0.75rem 1rem;
        margin-bottom: 1.65rem;
    }

    .register-progress-track {
        height: 6px;
        border-radius: 999px;
        background-color: var(--coop-border);
        overflow: hidden;
        margin-top: 0.45rem;
    }

    .register-progress-fill {
        height: 100%;
        width: 0%;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--coop-navy) 0%, #D97706 100%);
        transition: width 0.25s ease, background-color 0.25s ease;
    }

    .register-progress-fill.is-complete {
        background: #157347;
    }

    .register-section-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--coop-text-muted);
        margin-bottom: 0.9rem;
    }

    .register-section-num {
        width: 22px;
        height: 22px;
        border-radius: 6px;
        background-color: var(--coop-amber-bg);
        color: var(--coop-amber);
        border: 1px solid rgba(180, 83, 9, 0.25);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 800;
    }

    .register-input-wrap {
        position: relative;
    }

    .register-input-icon {
        position: absolute;
        left: 0.85rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--coop-text-muted);
        pointer-events: none;
        display: inline-flex;
        align-items: center;
    }

    .register-input-wrap.is-textarea .register-input-icon {
        top: 0.85rem;
        transform: none;
    }

    .register-input-wrap .form-control {
        min-height: 44px;
        padding-left: 2.55rem;
        border-radius: 10px;
    }

    .register-input-wrap.is-textarea .form-control {
        min-height: 76px;
        padding-top: 0.65rem;
    }

    .register-input-wrap.has-toggle .form-control {
        padding-right: 2.95rem;
    }

    .register-input-wrap.has-toggle .form-control.is-invalid {
        background-position: right 2.85rem center;
        padding-right: 4.5rem;
    }

    .register-pwd-toggle {
        position: absolute;
        right: 0.25rem;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: var(--coop-text-muted);
        width: 38px;
        height: 38px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .register-pwd-toggle:hover {
        background-color: var(--coop-surface);
        color: var(--coop-text-main);
    }

    .register-unit-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        margin-top: 0.5rem;
    }

    .register-unit-chip {
        border: 1px solid var(--coop-border);
        background-color: var(--coop-surface);
        color: var(--coop-text-muted);
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.3rem 0.65rem;
        border-radius: 999px;
        min-height: 32px;
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease, color 0.15s ease;
    }

    .register-unit-chip:hover {
        border-color: var(--coop-navy);
        color: var(--coop-text-main);
    }

    .register-unit-chip.is-active {
        border-color: var(--coop-navy);
        background-color: var(--coop-amber-bg);
        color: var(--coop-text-main);
    }

    .register-pwd-meter {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.35rem;
    }

    .register-pwd-seg {
        height: 6px;
        border-radius: 999px;
        background-color: var(--coop-border);
        transition: background-color 0.2s ease;
    }

    .register-pwd-seg.is-weak { background-color: #DC2626; }
    .register-pwd-seg.is-fair { background-color: #D97706; }
    .register-pwd-seg.is-good { background-color: #0284C7; }
    .register-pwd-seg.is-strong { background-color: #157347; }

    .register-checklist-box {
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
        border-radius: 11px;
        padding: 0.8rem 0.95rem;
        font-size: 0.78rem;
    }

    .register-rule-item {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        color: var(--coop-text-muted);
        transition: color 0.15s ease;
    }

    .register-rule-item.is-passed {
        color: #157347;
        font-weight: 600;
    }

    [data-bs-theme="dark"] .register-rule-item.is-passed {
        color: #4ADE80;
    }

    .register-submit-btn {
        min-height: 46px;
        border-radius: 10px;
        font-weight: 600;
    }

    .register-login-box {
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
        border-radius: 12px;
        padding: 0.95rem 1.05rem;
        font-size: 0.84rem;
    }

    .register-back-link {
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

    .register-back-link:hover {
        color: var(--coop-text-main);
        background-color: var(--coop-surface);
    }

    @media (max-width: 575.98px) {
        .register-shell {
            margin: 0.75rem auto 1.75rem;
        }

        .register-card-body {
            padding: 1.5rem 1.25rem 1.35rem;
        }
    }
</style>
@endpush

@section('content')
<div class="register-shell">
    <div class="register-card">
        <div class="register-card-body">
            <!-- Header Identitas -->
            <div class="register-brand-header">
                <div class="register-logo-frame">
                    <img
                        src="{{ asset('images/logo-unsada.png') }}"
                        alt="Logo Universitas Darma Persada"
                        width="38"
                        height="38"
                        style="object-fit: contain;"
                    >
                </div>
                <div class="register-eyebrow">Kantin Online UMKM UNSADA</div>
                <h1 class="h4 fw-bold mb-1">Registrasi Akun Pembeli Baru</h1>
                <p class="small text-muted-coop mb-0">
                    Lengkapi data diri Anda untuk mulai memesan makanan dan minuman di kantin kampus.
                </p>
            </div>

            <!-- Indikator Progres Kelengkapan Formulir -->
            <div class="register-progress-wrap" aria-live="polite">
                <div class="d-flex justify-content-between align-items-center small">
                    <span class="fw-semibold">Kelengkapan Formulir</span>
                    <span class="fw-bold tabular-nums text-muted-coop" id="registerProgressText">0 / 5 selesai</span>
                </div>
                <div class="register-progress-track" aria-hidden="true">
                    <div class="register-progress-fill" id="registerProgressFill"></div>
                </div>
            </div>

            <form action="{{ route('register.submit') }}" method="POST" id="buyerRegisterForm" novalidate>
                @csrf

                <!-- Bagian 1: Identitas & Kontak -->
                <div class="register-section-label">
                    <span class="register-section-num">1</span>
                    <span>Identitas & Kontak Pembeli</span>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold small">Nama Lengkap</label>
                        <div class="register-input-wrap">
                            <span class="register-input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                            </span>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Nama lengkap Anda"
                                autocomplete="name"
                                maxlength="120"
                                required
                                autofocus
                            >
                        </div>
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                        <div class="register-input-wrap">
                            <span class="register-input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                                maxlength="150"
                                required
                            >
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div id="emailLiveHint" class="small mt-1 d-none"></div>
                    </div>

                    <div class="col-12">
                        <label for="phone" class="form-label fw-semibold small">Nomor Telepon / WhatsApp</label>
                        <div class="register-input-wrap">
                            <span class="register-input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                </svg>
                            </span>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="form-control @error('phone') is-invalid @enderror"
                                placeholder="0812xxxxxxxx"
                                autocomplete="tel"
                                inputmode="tel"
                                maxlength="25"
                                required
                            >
                        </div>
                        @error('phone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text small">Digunakan oleh penjual untuk konfirmasi pesanan atau pengantaran.</div>
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label fw-semibold small">Alamat / Informasi Fakultas atau Unit</label>
                        <div class="register-input-wrap is-textarea">
                            <span class="register-input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                            </span>
                            <textarea
                                id="address"
                                name="address"
                                rows="2"
                                class="form-control @error('address') is-invalid @enderror"
                                placeholder="Contoh: Fakultas Teknik Universitas Darma Persada"
                                maxlength="500"
                                required
                            >{{ old('address') }}</textarea>
                        </div>
                        @error('address')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

                        <!-- Pilihan Cepat Unit Kampus UNSADA -->
                        <div class="register-unit-chips" aria-label="Pilihan cepat fakultas atau unit kampus">
                            <button type="button" class="register-unit-chip" data-unit-preset="Fakultas Teknik - UNSADA">Fakultas Teknik</button>
                            <button type="button" class="register-unit-chip" data-unit-preset="Fakultas Ekonomi - UNSADA">Fakultas Ekonomi</button>
                            <button type="button" class="register-unit-chip" data-unit-preset="Fakultas Bahasa & Budaya - UNSADA">Bahasa & Budaya</button>
                            <button type="button" class="register-unit-chip" data-unit-preset="Fakultas Teknologi Kelautan - UNSADA">Teknologi Kelautan</button>
                            <button type="button" class="register-unit-chip" data-unit-preset="Staf / Karyawan - UNSADA">Staf / Karyawan</button>
                        </div>
                    </div>
                </div>

                <!-- Bagian 2: Keamanan Kata Sandi -->
                <div class="register-section-label pt-2 border-top">
                    <span class="register-section-num">2</span>
                    <span>Keamanan Kata Sandi</span>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold small">
                            Kata Sandi <span class="text-muted-coop fw-normal">(Min. 8 karakter)</span>
                        </label>
                        <div class="register-input-wrap has-toggle">
                            <span class="register-input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Buat kata sandi"
                                autocomplete="new-password"
                                required
                            >
                            <button
                                type="button"
                                class="register-pwd-toggle"
                                data-toggle-target="password"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                            >
                                <svg class="icon-eye-open" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg class="icon-eye-off d-none" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                                    <line x1="1" y1="1" x2="23" y2="23"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label fw-semibold small">Ulangi Kata Sandi</label>
                        <div class="register-input-wrap has-toggle">
                            <span class="register-input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                            </span>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ketik ulang kata sandi"
                                autocomplete="new-password"
                                required
                            >
                            <button
                                type="button"
                                class="register-pwd-toggle"
                                data-toggle-target="password_confirmation"
                                aria-label="Tampilkan konfirmasi kata sandi"
                                aria-pressed="false"
                            >
                                <svg class="icon-eye-open" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg class="icon-eye-off d-none" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                                    <line x1="1" y1="1" x2="23" y2="23"/>
                                </svg>
                            </button>
                        </div>
                        <div id="registerCapsWarning" class="small text-warning-emphasis fw-semibold mt-1 d-none" role="status">
                            Perhatian: Tombol Caps Lock sedang aktif.
                        </div>
                    </div>
                </div>

                <!-- Kekuatan Kata Sandi & Daftar Periksa Interaktif -->
                <div class="register-checklist-box mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 0.74rem;">
                        <span class="text-muted-coop">Kekuatan kata sandi</span>
                        <span class="fw-bold text-muted-coop" id="regStrengthLabel">Belum diisi</span>
                    </div>
                    <div class="register-pwd-meter mb-3" aria-hidden="true">
                        <span class="register-pwd-seg" data-reg-seg="1"></span>
                        <span class="register-pwd-seg" data-reg-seg="2"></span>
                        <span class="register-pwd-seg" data-reg-seg="3"></span>
                        <span class="register-pwd-seg" data-reg-seg="4"></span>
                    </div>

                    <div class="row g-1">
                        <div class="col-6 register-rule-item" data-reg-rule="length">
                            <span class="reg-rule-dot" aria-hidden="true">&#9675;</span>
                            <span>Minimal 8 karakter</span>
                        </div>
                        <div class="col-6 register-rule-item" data-reg-rule="case">
                            <span class="reg-rule-dot" aria-hidden="true">&#9675;</span>
                            <span>Huruf besar & kecil</span>
                        </div>
                        <div class="col-6 register-rule-item" data-reg-rule="number">
                            <span class="reg-rule-dot" aria-hidden="true">&#9675;</span>
                            <span>Mengandung angka</span>
                        </div>
                        <div class="col-6 register-rule-item" data-reg-rule="match">
                            <span class="reg-rule-dot" aria-hidden="true">&#9675;</span>
                            <span>Konfirmasi cocok</span>
                        </div>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" id="registerSubmitBtn" class="btn btn-coop-primary register-submit-btn justify-content-center">
                        <span id="registerSubmitText">Daftarkan Akun Pembeli</span>
                        <span id="registerSubmitSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
                    </button>
                </div>
            </form>

            <hr class="my-4">

            <div class="register-login-box">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="fw-semibold">Sudah memiliki akun?</div>
                        <div class="small text-muted-coop">Masuk untuk langsung memesan atau memantau pesanan Anda.</div>
                    </div>
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary px-3 fw-semibold">
                        Masuk di Sini
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('home') }}" class="register-back-link">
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
        var form = document.getElementById('buyerRegisterForm');
        if (!form) return;

        var nameInput = document.getElementById('name');
        var emailInput = document.getElementById('email');
        var phoneInput = document.getElementById('phone');
        var addressInput = document.getElementById('address');
        var pwdInput = document.getElementById('password');
        var confirmInput = document.getElementById('password_confirmation');

        var emailLiveHint = document.getElementById('emailLiveHint');
        var progressText = document.getElementById('registerProgressText');
        var progressFill = document.getElementById('registerProgressFill');
        var strengthLabel = document.getElementById('regStrengthLabel');
        var capsWarning = document.getElementById('registerCapsWarning');
        var segments = form.querySelectorAll('[data-reg-seg]');
        var unitChips = form.querySelectorAll('[data-unit-preset]');

        function isValidEmail(val) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val.trim());
        }

        function setRuleState(ruleKey, passed) {
            var item = form.querySelector('[data-reg-rule="' + ruleKey + '"]');
            if (!item) return;
            var dot = item.querySelector('.reg-rule-dot');
            item.classList.toggle('is-passed', passed);
            if (dot) dot.textContent = passed ? '\u2713' : '\u25CB';
        }

        function syncUnitChips() {
            var currentVal = (addressInput ? addressInput.value : '').trim();
            unitChips.forEach(function (chip) {
                chip.classList.toggle('is-active', chip.getAttribute('data-unit-preset') === currentVal);
            });
        }

        function updatePasswordStrength() {
            var val = pwdInput ? pwdInput.value : '';
            var confirmVal = confirmInput ? confirmInput.value : '';

            var hasLen = val.length >= 8;
            var hasCase = /[a-z]/.test(val) && /[A-Z]/.test(val);
            var hasNum = /\d/.test(val);
            var hasSymbol = /[^A-Za-z0-9]/.test(val);
            var matches = val.length > 0 && confirmVal.length > 0 && val === confirmVal;

            setRuleState('length', hasLen);
            setRuleState('case', hasCase);
            setRuleState('number', hasNum);
            setRuleState('match', matches);

            var score = 0;
            if (hasLen) score++;
            if (hasCase) score++;
            if (hasNum) score++;
            if (hasSymbol || val.length >= 12) score++;

            var levels = [
                { label: 'Belum diisi', cls: '', textCls: 'text-muted-coop' },
                { label: 'Lemah', cls: 'is-weak', textCls: 'text-danger' },
                { label: 'Cukup', cls: 'is-fair', textCls: 'text-warning-emphasis' },
                { label: 'Baik', cls: 'is-good', textCls: 'text-info-emphasis' },
                { label: 'Sangat Kuat', cls: 'is-strong', textCls: 'text-success' }
            ];

            var lvl = val.length === 0 ? levels[0] : levels[Math.max(1, Math.min(4, score))];

            segments.forEach(function (seg, idx) {
                seg.classList.remove('is-weak', 'is-fair', 'is-good', 'is-strong');
                if (val.length > 0 && idx < Math.max(1, score)) {
                    seg.classList.add(lvl.cls);
                }
            });

            if (strengthLabel) {
                strengthLabel.textContent = lvl.label;
                strengthLabel.className = 'fw-bold ' + lvl.textCls;
            }
        }

        function updateProgress() {
            var done = 0;
            if (nameInput && nameInput.value.trim().length >= 2) done++;
            if (emailInput && isValidEmail(emailInput.value)) done++;
            if (phoneInput && phoneInput.value.replace(/\D/g, '').length >= 9) done++;
            if (addressInput && addressInput.value.trim().length >= 4) done++;
            if (pwdInput && confirmInput && pwdInput.value.length >= 8 && pwdInput.value === confirmInput.value) done++;

            var percent = Math.round((done / 5) * 100);
            if (progressFill) {
                progressFill.style.width = percent + '%';
                progressFill.classList.toggle('is-complete', done === 5);
            }
            if (progressText) {
                progressText.textContent = done + ' / 5 selesai';
                progressText.className = 'fw-bold tabular-nums ' + (done === 5 ? 'text-success' : 'text-muted-coop');
            }
        }

        // Pilihan cepat unit / fakultas UNSADA
        unitChips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                if (!addressInput) return;
                addressInput.value = chip.getAttribute('data-unit-preset') || '';
                syncUnitChips();
                updateProgress();
                addressInput.focus();
            });
        });

        // Toggle tampilkan / sembunyikan kata sandi
        form.querySelectorAll('[data-toggle-target]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = document.getElementById(btn.getAttribute('data-toggle-target'));
                if (!target) return;
                var show = target.getAttribute('type') === 'password';
                target.setAttribute('type', show ? 'text' : 'password');
                btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                var openIcon = btn.querySelector('.icon-eye-open');
                var offIcon = btn.querySelector('.icon-eye-off');
                if (openIcon && offIcon) {
                    openIcon.classList.toggle('d-none', show);
                    offIcon.classList.toggle('d-none', !show);
                }
            });
        });

        // Validasi ringan format email saat selesai mengetik
        if (emailInput && emailLiveHint) {
            emailInput.addEventListener('blur', function () {
                var val = emailInput.value.trim();
                if (!val) {
                    emailLiveHint.classList.add('d-none');
                    return;
                }
                if (isValidEmail(val)) {
                    emailLiveHint.textContent = 'Format email valid.';
                    emailLiveHint.className = 'small mt-1 text-success fw-medium';
                } else {
                    emailLiveHint.textContent = 'Gunakan format email yang valid (contoh: nama@email.com).';
                    emailLiveHint.className = 'small mt-1 text-danger fw-medium';
                }
            });
            emailInput.addEventListener('input', function () {
                if (isValidEmail(emailInput.value)) {
                    emailLiveHint.textContent = 'Format email valid.';
                    emailLiveHint.className = 'small mt-1 text-success fw-medium';
                } else {
                    emailLiveHint.classList.add('d-none');
                }
            });
        }

        // Deteksi Caps Lock pada kolom sandi
        var checkCapsLock = function (event) {
            if (!capsWarning || typeof event.getModifierState !== 'function') return;
            capsWarning.classList.toggle('d-none', !event.getModifierState('CapsLock'));
        };

        [pwdInput, confirmInput].forEach(function (el) {
            if (!el) return;
            el.addEventListener('input', function () {
                updatePasswordStrength();
                updateProgress();
            });
            el.addEventListener('keydown', checkCapsLock);
            el.addEventListener('keyup', checkCapsLock);
            el.addEventListener('blur', function () {
                if (capsWarning) capsWarning.classList.add('d-none');
            });
        });

        [nameInput, emailInput, phoneInput, addressInput].forEach(function (el) {
            if (!el) return;
            el.addEventListener('input', function () {
                if (el === addressInput) syncUnitChips();
                updateProgress();
            });
        });

        // Indikator memproses saat submit
        var submitBtn = document.getElementById('registerSubmitBtn');
        var submitText = document.getElementById('registerSubmitText');
        var submitSpinner = document.getElementById('registerSubmitSpinner');

        form.addEventListener('submit', function () {
            if (submitBtn) submitBtn.disabled = true;
            if (submitText) submitText.textContent = 'Mendaftarkan akun...';
            if (submitSpinner) submitSpinner.classList.remove('d-none');
        });

        syncUnitChips();
        updatePasswordStrength();
        updateProgress();
    })();
</script>
@endpush
