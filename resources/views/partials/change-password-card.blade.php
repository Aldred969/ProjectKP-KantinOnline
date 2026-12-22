@php
    $cardId = $idPrefix ?? 'pwdCard';
    $cardTitle = $title ?? 'Ubah Kata Sandi';
    $cardSubtitle = $subtitle ?? 'Gunakan kata sandi yang kuat dan unik minimal 8 karakter untuk menjaga keamanan akun Anda.';
    $requireCurrent = $requireCurrent ?? true;
    $showGenerator = $showGenerator ?? false;
    $submitLabel = $submitLabel ?? 'Perbarui Kata Sandi';
@endphp

<div class="card card-coop shadow-sm overflow-hidden h-100" data-pwd-card="{{ $cardId }}">
    <div style="height: 3px; background: linear-gradient(90deg, var(--coop-navy) 0%, #D97706 100%);" aria-hidden="true"></div>

    <div class="p-4 d-flex flex-column h-100">
        <!-- Header Keamanan -->
        <div class="d-flex align-items-start gap-3 mb-3 pb-3 border-bottom">
            <span
                class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                style="width: 44px; height: 44px; background-color: var(--coop-amber-bg); color: var(--coop-amber); border: 1px solid rgba(180, 83, 9, 0.25);"
                aria-hidden="true"
            >
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="M9 12l2 2 4-4"/>
                </svg>
            </span>
            <div class="flex-grow-1">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <h2 class="h5 fw-bold mb-0">{{ $cardTitle }}</h2>
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle" style="font-size: 0.7rem;">
                        Keamanan Akun
                    </span>
                </div>
                <p class="small text-muted-coop mb-0 mt-1">{{ $cardSubtitle }}</p>
            </div>
        </div>

        <form action="{{ $action }}" method="POST" class="d-flex flex-column flex-grow-1" novalidate data-pwd-form>
            @csrf
            @method('PUT')

            @if ($requireCurrent)
                <div class="mb-3">
                    <label for="{{ $cardId }}_current_password" class="form-label fw-semibold small">
                        Kata Sandi Saat Ini
                    </label>
                    <div class="coop-pwd-input-wrap">
                        <span class="coop-pwd-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </span>
                        <input
                            type="password"
                            id="{{ $cardId }}_current_password"
                            name="current_password"
                            class="form-control @error('current_password') is-invalid @enderror"
                            placeholder="Masukkan kata sandi saat ini"
                            autocomplete="current-password"
                            required
                        >
                        <button
                            type="button"
                            class="coop-pwd-toggle"
                            data-pwd-toggle="{{ $cardId }}_current_password"
                            aria-label="Tampilkan kata sandi saat ini"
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
                    @error('current_password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            @endif

            @if ($showGenerator)
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 p-2 rounded border bg-body-tertiary">
                    <span class="small text-muted-coop fw-medium">Bantuan cepat buat sandi aman:</span>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2" style="min-height: 34px;" data-pwd-generate>
                            Buat Sandi Acak
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 d-none" style="min-height: 34px;" data-pwd-copy>
                            Salin Sandi
                        </button>
                    </div>
                </div>
                <div class="small text-success fw-semibold mb-2 d-none" data-pwd-copy-status role="status">
                    Kata sandi berhasil disalin ke clipboard.
                </div>
            @endif

            <div class="mb-3">
                <label for="{{ $cardId }}_password" class="form-label fw-semibold small">
                    Kata Sandi Baru <span class="text-muted-coop fw-normal">(Min. 8 karakter)</span>
                </label>
                <div class="coop-pwd-input-wrap">
                    <span class="coop-pwd-icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>
                        </svg>
                    </span>
                    <input
                        type="password"
                        id="{{ $cardId }}_password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan kata sandi baru"
                        autocomplete="new-password"
                        data-pwd-new
                        required
                    >
                    <button
                        type="button"
                        class="coop-pwd-toggle"
                        data-pwd-toggle="{{ $cardId }}_password"
                        aria-label="Tampilkan kata sandi baru"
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

                <!-- Indikator Kekuatan Kata Sandi (4 Segmen) -->
                <div class="mt-2">
                    <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 0.74rem;">
                        <span class="text-muted-coop">Kekuatan kata sandi</span>
                        <span class="fw-bold text-muted-coop" data-pwd-strength-label>Belum diisi</span>
                    </div>
                    <div class="coop-pwd-meter" aria-hidden="true">
                        <span class="coop-pwd-seg" data-pwd-seg="1"></span>
                        <span class="coop-pwd-seg" data-pwd-seg="2"></span>
                        <span class="coop-pwd-seg" data-pwd-seg="3"></span>
                        <span class="coop-pwd-seg" data-pwd-seg="4"></span>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="{{ $cardId }}_password_confirmation" class="form-label fw-semibold small">
                    Konfirmasi Kata Sandi Baru
                </label>
                <div class="coop-pwd-input-wrap">
                    <span class="coop-pwd-icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </span>
                    <input
                        type="password"
                        id="{{ $cardId }}_password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi kata sandi baru"
                        autocomplete="new-password"
                        data-pwd-confirm
                        required
                    >
                    <button
                        type="button"
                        class="coop-pwd-toggle"
                        data-pwd-toggle="{{ $cardId }}_password_confirmation"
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
                <div class="small mt-1 d-none" data-pwd-caps role="status">
                    <span class="text-warning-emphasis fw-semibold">Perhatian: Tombol Caps Lock sedang aktif.</span>
                </div>
            </div>

            <!-- Daftar Periksa Keamanan Interaktif -->
            <div class="p-3 rounded-3 border bg-body-tertiary mb-4" style="font-size: 0.78rem;">
                <div class="fw-semibold mb-2 text-body">Kriteria Kata Sandi Aman:</div>
                <div class="row g-1">
                    <div class="col-6 d-flex align-items-center gap-1 text-muted-coop" data-pwd-rule="length">
                        <span class="coop-rule-dot" aria-hidden="true">&#9675;</span>
                        <span>Minimal 8 karakter</span>
                    </div>
                    <div class="col-6 d-flex align-items-center gap-1 text-muted-coop" data-pwd-rule="case">
                        <span class="coop-rule-dot" aria-hidden="true">&#9675;</span>
                        <span>Huruf besar & kecil</span>
                    </div>
                    <div class="col-6 d-flex align-items-center gap-1 text-muted-coop" data-pwd-rule="number">
                        <span class="coop-rule-dot" aria-hidden="true">&#9675;</span>
                        <span>Mengandung angka</span>
                    </div>
                    <div class="col-6 d-flex align-items-center gap-1 text-muted-coop" data-pwd-rule="match">
                        <span class="coop-rule-dot" aria-hidden="true">&#9675;</span>
                        <span>Konfirmasi cocok</span>
                    </div>
                </div>
            </div>

            <div class="d-grid mt-auto">
                <button type="submit" class="btn btn-coop-amber justify-content-center gap-2 py-2">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <span>{{ $submitLabel }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

@once
@push('styles')
<style>
    .coop-pwd-input-wrap {
        position: relative;
    }

    .coop-pwd-icon {
        position: absolute;
        left: 0.85rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--coop-text-muted);
        pointer-events: none;
        display: inline-flex;
        align-items: center;
    }

    .coop-pwd-input-wrap .form-control {
        padding-left: 2.5rem;
        padding-right: 2.9rem;
        border-radius: 9px;
    }

    .coop-pwd-toggle {
        position: absolute;
        right: 0.35rem;
        top: 50%;
        transform: translateY(-50%);
        width: 36px;
        height: 36px;
        border: 0;
        border-radius: 7px;
        background: transparent;
        color: var(--coop-text-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .coop-pwd-toggle:hover {
        background-color: var(--coop-surface);
        color: var(--coop-text-main);
    }

    .coop-pwd-meter {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.35rem;
    }

    .coop-pwd-seg {
        height: 5px;
        border-radius: 4px;
        background-color: var(--coop-border);
        transition: background-color 0.2s ease;
    }

    .coop-pwd-seg.level-1 { background-color: #DC2626; }
    .coop-pwd-seg.level-2 { background-color: #D97706; }
    .coop-pwd-seg.level-3 { background-color: #0284C7; }
    .coop-pwd-seg.level-4 { background-color: #157347; }

    .coop-rule-ok {
        color: var(--coop-green) !important;
        font-weight: 600;
    }
</style>
@endpush

@push('scripts')
<script>
    (function () {
        document.querySelectorAll('[data-pwd-card]').forEach(function (card) {
            var newInput = card.querySelector('[data-pwd-new]');
            var confirmInput = card.querySelector('[data-pwd-confirm]');
            var strengthLabel = card.querySelector('[data-pwd-strength-label]');
            var segments = Array.prototype.slice.call(card.querySelectorAll('[data-pwd-seg]'));
            var capsNotice = card.querySelector('[data-pwd-caps]');
            var genBtn = card.querySelector('[data-pwd-generate]');
            var copyBtn = card.querySelector('[data-pwd-copy]');
            var copyStatus = card.querySelector('[data-pwd-copy-status]');

            // 1. Toggle tampilkan / sembunyikan kata sandi
            card.querySelectorAll('[data-pwd-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var targetId = btn.getAttribute('data-pwd-toggle');
                    var input = document.getElementById(targetId);
                    if (!input) return;

                    var reveal = input.getAttribute('type') === 'password';
                    input.setAttribute('type', reveal ? 'text' : 'password');
                    btn.setAttribute('aria-pressed', reveal ? 'true' : 'false');

                    var eyeOpen = btn.querySelector('.icon-eye-open');
                    var eyeOff = btn.querySelector('.icon-eye-off');
                    if (eyeOpen && eyeOff) {
                        eyeOpen.classList.toggle('d-none', reveal);
                        eyeOff.classList.toggle('d-none', !reveal);
                    }
                });
            });

            // 2. Evaluasi kekuatan & daftar periksa kata sandi secara langsung
            function setRuleState(ruleName, passed) {
                var el = card.querySelector('[data-pwd-rule="' + ruleName + '"]');
                if (!el) return;
                el.classList.toggle('coop-rule-ok', passed);
                el.classList.toggle('text-muted-coop', !passed);
                var dot = el.querySelector('.coop-rule-dot');
                if (dot) {
                    dot.textContent = passed ? '\u2713' : '\u25CB';
                }
            }

            function evaluatePassword() {
                if (!newInput) return;
                var val = newInput.value || '';
                var confirmVal = confirmInput ? (confirmInput.value || '') : '';

                var hasLength = val.length >= 8;
                var hasCase = /[a-z]/.test(val) && /[A-Z]/.test(val);
                var hasNumber = /\d/.test(val);
                var hasSymbol = /[^A-Za-z0-9]/.test(val);
                var isMatched = val.length > 0 && confirmVal.length > 0 && val === confirmVal;

                setRuleState('length', hasLength);
                setRuleState('case', hasCase);
                setRuleState('number', hasNumber);
                setRuleState('match', isMatched);

                var score = 0;
                if (val.length > 0) {
                    if (hasLength) score += 1;
                    if (hasCase) score += 1;
                    if (hasNumber) score += 1;
                    if (hasSymbol || val.length >= 12) score += 1;
                    if (score === 0) score = 1;
                }

                segments.forEach(function (seg, idx) {
                    seg.className = 'coop-pwd-seg';
                    if (score > 0 && idx < score) {
                        seg.classList.add('level-' + score);
                    }
                });

                if (strengthLabel) {
                    var labels = {
                        0: ['Belum diisi', 'text-muted-coop'],
                        1: ['Lemah', 'text-danger'],
                        2: ['Cukup', 'text-warning-emphasis'],
                        3: ['Kuat', 'text-info-emphasis'],
                        4: ['Sangat Kuat', 'text-success']
                    };
                    var info = labels[score] || labels[0];
                    strengthLabel.textContent = info[0];
                    strengthLabel.className = 'fw-bold ' + info[1];
                }

                if (copyBtn) {
                    copyBtn.classList.toggle('d-none', val.length === 0);
                }
            }

            if (newInput) newInput.addEventListener('input', evaluatePassword);
            if (confirmInput) confirmInput.addEventListener('input', evaluatePassword);

            // 3. Deteksi tombol Caps Lock
            card.querySelectorAll('input[type="password"]').forEach(function (inp) {
                var checkCaps = function (event) {
                    if (!capsNotice || typeof event.getModifierState !== 'function') return;
                    capsNotice.classList.toggle('d-none', !event.getModifierState('CapsLock'));
                };
                inp.addEventListener('keydown', checkCaps);
                inp.addEventListener('keyup', checkCaps);
            });

            // 4. Generator sandi acak kuat (khusus halaman Admin Reset Password)
            if (genBtn && newInput && confirmInput) {
                genBtn.addEventListener('click', function () {
                    var upper = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
                    var lower = 'abcdefghijkmnopqrstuvwxyz';
                    var digits = '23456789';
                    var symbols = '@#$%&*';
                    var all = upper + lower + digits + symbols;
                    var chars = [
                        upper[Math.floor(Math.random() * upper.length)],
                        lower[Math.floor(Math.random() * lower.length)],
                        digits[Math.floor(Math.random() * digits.length)],
                        symbols[Math.floor(Math.random() * symbols.length)]
                    ];
                    for (var i = 0; i < 8; i++) {
                        chars.push(all[Math.floor(Math.random() * all.length)]);
                    }
                    chars.sort(function () { return Math.random() - 0.5; });
                    var generated = chars.join('');

                    newInput.value = generated;
                    confirmInput.value = generated;
                    newInput.setAttribute('type', 'text');
                    confirmInput.setAttribute('type', 'text');

                    if (copyStatus) copyStatus.classList.add('d-none');
                    evaluatePassword();
                });
            }

            if (copyBtn && newInput) {
                copyBtn.addEventListener('click', function () {
                    if (!newInput.value) return;
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(newInput.value).then(function () {
                            if (copyStatus) copyStatus.classList.remove('d-none');
                        });
                    }
                });
            }

            evaluatePassword();
        });
    })();
</script>
@endpush
@endonce
