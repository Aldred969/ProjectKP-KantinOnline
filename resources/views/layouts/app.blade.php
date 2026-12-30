<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Warung Online UMKM') | Koperasi UMKM UNSADA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-unsada.png') }}">
    <script>
        (function () {
            var savedTheme = localStorage.getItem('booth_umkm_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --coop-navy: #1B365D;
            --coop-navy-dark: #11233E;
            --coop-navy-hover: #122644;
            --coop-green: #157347;
            --coop-amber: #B45309;
            --coop-amber-bright: #F59E0B;
            --coop-amber-bg: #FEF3C7;
            --coop-surface: #F6F8FB;
            --coop-card-bg: #FFFFFF;
            --coop-text-main: #0F172A;
            --coop-text-muted: #475569;
            --coop-border: #E2E8F0;
            --coop-shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.04);
            --coop-shadow-md: 0 6px 16px rgba(15, 23, 42, 0.07), 0 12px 28px rgba(15, 23, 42, 0.07);
        }

        [data-bs-theme="dark"] {
            --coop-navy: #162B49;
            --coop-navy-dark: #0D1B2E;
            --coop-navy-hover: #23426D;
            --coop-green: #198754;
            --coop-amber: #F59E0B;
            --coop-amber-bright: #FBBF24;
            --coop-amber-bg: #3B2806;
            --coop-surface: #0B1322;
            --coop-card-bg: #162033;
            --coop-text-main: #F8FAFC;
            --coop-text-muted: #CBD5E1;
            --coop-border: #2B3950;
            --coop-shadow-sm: 0 2px 6px rgba(0, 0, 0, 0.22);
            --coop-shadow-md: 0 8px 22px rgba(0, 0, 0, 0.34);
        }

        body {
            background-color: var(--coop-surface);
            color: var(--coop-text-main);
            font-family: "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .h1, .h2, .h3, .h4 {
            letter-spacing: -0.02em;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        .min-w-0 {
            min-width: 0 !important;
        }

        main {
            flex: 1 0 auto;
        }

        /* Header Top Utility Bar */
        .header-topbar {
            background-color: var(--coop-navy-dark);
            color: #E2E8F0;
            font-size: 0.8125rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .topbar-logo {
            width: 22px;
            height: 22px;
            object-fit: contain;
            flex-shrink: 0;
        }

        /* Main Navbar */
        .navbar-coop {
            background-color: var(--coop-navy);
            border-bottom: 3px solid #D97706;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.12);
        }

        .brand-logo {
            width: 38px;
            height: 38px;
            object-fit: contain;
            flex-shrink: 0;
            filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.35));
        }

        .brand-title {
            color: #FFFFFF;
            font-weight: 700;
            font-size: 1rem;
            line-height: 1.2;
            display: block;
            white-space: nowrap;
        }

        .brand-subtitle {
            color: #CBD5E1;
            font-size: 0.72rem;
            font-weight: 400;
            line-height: 1.2;
            display: block;
            white-space: nowrap;
        }

        .navbar-coop .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            font-size: 0.875rem;
            padding: 0.5rem 0.65rem !important;
            border-radius: 6px;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .navbar-coop .nav-link:hover {
            color: #FFFFFF !important;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .navbar-coop .nav-link.active {
            color: #FFFFFF !important;
            background-color: rgba(255, 255, 255, 0.16);
            font-weight: 600;
            box-shadow: inset 0 -2px 0 var(--coop-amber-bright);
        }

        .navbar-account-panel {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            flex-wrap: nowrap;
            gap: 0.5rem;
            flex-shrink: 0;
            padding-top: 0.75rem;
            margin-top: 0.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
        }

        .user-chip {
            background-color: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 8px;
            padding: 0.3rem 0.65rem;
            min-height: 44px;
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            min-width: 0;
            max-width: 100%;
        }

        .user-chip-meta {
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 0;
            line-height: 1.15;
        }

        .user-avatar-initial {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            background-color: var(--coop-amber-bright);
            color: #0F172A;
            font-weight: 700;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .user-name-truncate {
            max-width: 180px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            display: block;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #FFFFFF;
        }

        .user-role-label {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #FCD34D;
            white-space: nowrap;
            margin-top: 2px;
        }

        .btn-coop-logout {
            background-color: #B91C1C;
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #FFFFFF;
            font-weight: 600;
            font-size: 0.85rem;
            min-height: 44px;
            padding: 0 0.9rem;
            border-radius: 8px;
            white-space: nowrap;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-coop-logout:hover,
        .btn-coop-logout:focus {
            background-color: #991B1B;
            border-color: rgba(255, 255, 255, 0.28);
            color: #FFFFFF;
        }

        .btn-coop-logout:active {
            background-color: #7F1D1D;
            border-color: rgba(255, 255, 255, 0.28);
            color: #FFFFFF;
        }

        @media (max-width: 1199.98px) {
            .user-chip {
                flex: 1 1 auto;
            }
        }

        @media (min-width: 1200px) {
            .navbar-account-panel {
                justify-content: flex-end;
                padding-top: 0;
                margin-top: 0;
                margin-left: 0.5rem;
                border-top: 0;
            }
        }

        @media (min-width: 1200px) and (max-width: 1399.98px) {
            .navbar-coop .nav-link {
                font-size: 0.8125rem;
                padding: 0.45rem 0.5rem !important;
            }

            .user-name-truncate {
                max-width: 108px;
            }
        }

        @media (min-width: 1400px) {
            .brand-logo {
                width: 42px;
                height: 42px;
            }

            .brand-title {
                font-size: 1.05rem;
            }

            .brand-subtitle {
                font-size: 0.75rem;
            }

            .navbar-coop .nav-link {
                font-size: 0.9rem;
                padding: 0.5rem 0.75rem !important;
            }

            .user-name-truncate {
                max-width: 144px;
            }
        }

        .card-coop {
            background-color: var(--coop-card-bg);
            border: 1px solid var(--coop-border);
            border-radius: 12px;
            box-shadow: var(--coop-shadow-sm);
        }

        .btn-coop-primary {
            background-color: var(--coop-navy);
            border-color: var(--coop-navy);
            color: #FFFFFF;
            font-weight: 600;
        }

        .btn-coop-primary:hover,
        .btn-coop-primary:focus {
            background-color: var(--coop-navy-hover);
            border-color: var(--coop-navy-hover);
            color: #FFFFFF;
        }

        .btn-coop-amber {
            background-color: #B45309;
            border-color: #B45309;
            color: #FFFFFF;
            font-weight: 600;
        }

        .btn-coop-amber:hover,
        .btn-coop-amber:focus {
            background-color: #92400E;
            border-color: #92400E;
            color: #FFFFFF;
        }

        .badge-featured {
            background-color: var(--coop-amber-bg);
            color: var(--coop-amber);
            border: 1px solid var(--coop-amber);
            font-weight: 700;
        }

        .code-order {
            font-family: "JetBrains Mono", Consolas, monospace;
            letter-spacing: 0.02em;
        }

        .text-muted-coop {
            color: var(--coop-text-muted) !important;
        }

        .btn {
            min-height: 44px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
        }

        .btn-sm {
            min-height: 38px;
            border-radius: 8px;
        }

        .form-control,
        .form-select {
            min-height: 44px;
        }

        .form-control-sm,
        .form-select-sm {
            min-height: 38px;
        }

        textarea.form-control {
            min-height: 96px;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 3px solid #D97706 !important;
            outline-offset: 2px !important;
        }

        .footer-coop {
            background-color: var(--coop-card-bg);
            border-top: 1px solid var(--coop-border);
        }

        /* Header Notification Bell Dropdown */
        .notif-bell-dropdown {
            position: relative;
        }

        .notif-bell-btn {
            position: relative;
            width: 44px;
            height: 44px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background-color: rgba(255, 255, 255, 0.09);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.16s ease, border-color 0.16s ease, transform 0.15s ease;
        }

        .notif-bell-btn:hover,
        .notif-bell-btn[aria-expanded="true"] {
            background-color: rgba(255, 255, 255, 0.18);
            border-color: rgba(252, 211, 77, 0.55);
            color: #FCD34D;
        }

        .notif-bell-svg.is-ringing {
            animation: notifBellRing 0.72s ease;
            transform-origin: top center;
        }

        @keyframes notifBellRing {
            0%, 100% { transform: rotate(0deg); }
            15% { transform: rotate(15deg); }
            30% { transform: rotate(-13deg); }
            45% { transform: rotate(10deg); }
            60% { transform: rotate(-7deg); }
            75% { transform: rotate(4deg); }
        }

        .notif-bell-dot {
            position: absolute;
            top: 8px;
            right: 9px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: #EF4444;
            border: 2px solid var(--coop-navy);
            box-shadow: 0 0 0 1px rgba(239, 68, 68, 0.35);
        }

        .notif-bell-dot::after {
            content: "";
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            background-color: rgba(239, 68, 68, 0.55);
            animation: notifDotPulse 2s cubic-bezier(0.24, 0, 0.38, 1) infinite;
        }

        @keyframes notifDotPulse {
            0% { transform: scale(0.75); opacity: 0.85; }
            75%, 100% { transform: scale(1.9); opacity: 0; }
        }

        .notif-dropdown-menu {
            width: 390px;
            max-width: calc(100vw - 1.25rem);
            margin-top: 0.6rem !important;
            border: 1px solid var(--coop-border);
            border-radius: 14px;
            background-color: var(--coop-card-bg);
            box-shadow: 0 18px 42px rgba(15, 23, 42, 0.22);
            overflow: hidden;
            z-index: 1060;
        }

        .notif-dropdown-accent {
            height: 3px;
            background: linear-gradient(90deg, var(--coop-navy) 0%, #D97706 100%);
        }

        .notif-dropdown-header {
            padding: 0.9rem 1rem 0.75rem;
            border-bottom: 1px solid var(--coop-border);
            background-color: var(--coop-surface);
        }

        .notif-icon-action {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            border: 1px solid var(--coop-border);
            background-color: var(--coop-card-bg);
            color: var(--coop-text-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: border-color 0.15s ease, color 0.15s ease;
        }

        .notif-icon-action:hover {
            border-color: var(--coop-navy);
            color: var(--coop-text-main);
        }

        .notif-icon-action.is-spinning .notif-refresh-icon {
            animation: notifSpin 0.55s linear infinite;
        }

        @keyframes notifSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .notif-mark-all-btn {
            border: 1px solid var(--coop-border);
            background-color: var(--coop-card-bg);
            color: var(--coop-text-main);
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.28rem 0.55rem;
            border-radius: 7px;
            min-height: 30px;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .notif-mark-all-btn:hover:not(:disabled) {
            border-color: var(--coop-navy);
            background-color: var(--coop-amber-bg);
        }

        .notif-mark-all-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .notif-filter-strip {
            display: flex;
            flex-wrap: nowrap;
            gap: 0.35rem;
            overflow-x: auto;
            padding-bottom: 2px;
            scrollbar-width: none;
        }

        .notif-filter-strip::-webkit-scrollbar {
            display: none;
        }

        .notif-filter-pill {
            border: 1px solid var(--coop-border);
            background-color: var(--coop-card-bg);
            color: var(--coop-text-muted);
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.26rem 0.6rem;
            border-radius: 999px;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .notif-filter-pill:hover {
            color: var(--coop-text-main);
            border-color: var(--coop-navy);
        }

        .notif-filter-pill.is-active {
            background-color: var(--coop-navy);
            border-color: var(--coop-navy);
            color: #FFFFFF;
        }

        .notif-feed-scroll {
            max-height: 350px;
            overflow-y: auto;
            overscroll-behavior: contain;
        }

        .notif-feed-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--coop-border);
            transition: background-color 0.15s ease;
        }

        .notif-feed-item:last-child {
            border-bottom: 0;
        }

        .notif-feed-item.is-unread {
            background-color: var(--coop-amber-bg);
            box-shadow: inset 3px 0 0 #D97706;
        }

        .notif-feed-item.is-read {
            background-color: var(--coop-card-bg);
        }

        .notif-feed-item:hover {
            background-color: var(--coop-surface);
        }

        .notif-item-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 2px;
        }

        .notif-item-icon.is-amber {
            background-color: rgba(217, 119, 6, 0.16);
            color: #B45309;
        }

        [data-bs-theme="dark"] .notif-item-icon.is-amber { color: #FBBF24; }

        .notif-item-icon.is-sky {
            background-color: rgba(2, 132, 199, 0.16);
            color: #0369A1;
        }

        [data-bs-theme="dark"] .notif-item-icon.is-sky { color: #38BDF8; }

        .notif-item-icon.is-green {
            background-color: rgba(21, 115, 71, 0.15);
            color: #157347;
        }

        [data-bs-theme="dark"] .notif-item-icon.is-green { color: #4ADE80; }

        .notif-item-icon.is-gold {
            background-color: rgba(27, 54, 93, 0.14);
            color: var(--coop-navy);
        }

        [data-bs-theme="dark"] .notif-item-icon.is-gold { color: #93C5FD; }

        .notif-item-icon.is-muted {
            background-color: rgba(100, 116, 139, 0.15);
            color: var(--coop-text-muted);
        }

        .notif-item-body {
            flex: 1 1 auto;
            min-width: 0;
        }

        .notif-item-unread-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #EF4444;
            flex-shrink: 0;
        }

        .notif-item-title {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--coop-text-main);
            line-height: 1.3;
            margin-bottom: 0.2rem;
            word-break: break-word;
        }

        .notif-item-msg {
            font-size: 0.76rem;
            color: var(--coop-text-muted);
            line-height: 1.42;
            word-break: break-word;
        }

        .notif-item-time {
            font-size: 0.7rem;
            color: var(--coop-text-muted);
        }

        .notif-item-ghost-btn {
            border: 1px solid var(--coop-border);
            background-color: var(--coop-card-bg);
            color: var(--coop-text-muted);
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.2rem 0.5rem;
            border-radius: 6px;
            cursor: pointer;
        }

        .notif-item-ghost-btn:hover {
            color: var(--coop-text-main);
            border-color: var(--coop-navy);
        }

        .notif-item-open-btn {
            border: 0;
            background-color: var(--coop-navy);
            color: #FFFFFF;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.22rem 0.6rem;
            border-radius: 6px;
            cursor: pointer;
        }

        .notif-item-open-btn:hover {
            background-color: var(--coop-navy-hover);
        }

        .notif-empty-state {
            padding: 2rem 1.25rem;
            text-align: center;
            color: var(--coop-text-muted);
        }

        .notif-dropdown-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.65rem 1rem;
            border-top: 1px solid var(--coop-border);
            background-color: var(--coop-surface);
        }

        .notif-live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: #22C55E;
            display: inline-block;
        }

        @media (max-width: 575.98px) {
            .notif-bell-dropdown {
                position: static;
            }

            .notif-dropdown-menu {
                left: 0.75rem !important;
                right: 0.75rem !important;
                width: auto !important;
                max-width: none !important;
                transform: none !important;
                top: calc(100% + 0.35rem) !important;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .notif-bell-dot::after,
            .notif-bell-svg.is-ringing,
            .notif-icon-action.is-spinning .notif-refresh-icon {
                animation: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="sticky-top">
        <!-- Baris Atas: Identitas Unit Koperasi & Pengaturan Tema -->
        <div class="header-topbar py-1">
            <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <img
                        src="{{ asset('images/logo-unsada.png') }}"
                        alt="Logo Universitas Darma Persada"
                        class="topbar-logo"
                    >
                    <span class="fw-semibold text-warning">Koperasi UMKM UNSADA</span>
                    <span class="d-none d-sm-inline text-white-50">|</span>
                    <span class="d-none d-sm-inline">Sistem Informasi Pemasaran & Pemesanan Produk UMKM</span>
                </div>

                <div class="d-flex align-items-center gap-2 ms-auto">
                    <button
                        type="button"
                        id="themeToggleBtn"
                        class="btn btn-sm btn-link text-light text-decoration-none py-0 px-2"
                        style="min-height: 30px; font-size: 0.8rem;"
                        aria-label="Ganti tema tampilan terang atau gelap"
                    >
                        Tema: <strong id="themeToggleText" class="ms-1 text-warning">Mode Gelap</strong>
                    </button>
                </div>
            </div>
        </div>

        <!-- Baris Utama: Brand, Menu Navigasi, Lonceng Notifikasi, dan Profil Pengguna -->
        <nav class="navbar navbar-expand-xl navbar-coop py-2" aria-label="Navigasi Utama">
            <div class="container position-relative">
                @php
                    $navUser = auth()->user();
                    $showHeaderBell = $navUser && ($navUser->isPembeli() || $navUser->isPenjual());
                    $navCartCount = $navUser && $navUser->isPembeli()
                        ? (int) \App\Models\CartItem::where('user_id', $navUser->id)->sum('quantity')
                        : 0;
                @endphp

                <a class="navbar-brand d-flex align-items-center gap-2 py-1 me-2 me-xxl-3 order-0" href="{{ $navUser && $navUser->isPenjual() ? route('penjual.dashboard') : route('home') }}">
                    <img
                        src="{{ asset('images/logo-unsada.png') }}"
                        alt="Logo Universitas Darma Persada"
                        class="brand-logo"
                    >
                    <span>
                        <span class="brand-title">Kantin Online</span>
                        <span class="brand-subtitle">Universitas Darma Persada</span>
                    </span>
                </a>

                @if ($showHeaderBell)
                    @include('partials.notification-bell-dropdown')
                @endif

                <button
                    class="navbar-toggler border-light text-white px-2 order-2 {{ $showHeaderBell ? '' : 'ms-auto' }}"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi"
                >
                    <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
                </button>

                <div class="collapse navbar-collapse order-4 order-xl-1 flex-xl-grow-1" id="mainNavbar">
                    <ul class="navbar-nav me-auto my-2 my-xl-0 gap-1 gap-xl-0 gap-xxl-1">
                        @if (! $navUser || ! $navUser->isPenjual())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                                    Beranda
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('products.search') || request()->routeIs('categories.show') ? 'active' : '' }}" href="{{ route('products.search') }}">
                                    Cari Menu
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('booths.*') ? 'active' : '' }}" href="{{ route('booths.index') }}">
                                    Daftar Warung
                                </a>
                            </li>
                        @endif

                        @if ($navUser)
                            @if ($navUser->isAdmin())
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.booths.*') || request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                        Monitoring Koperasi
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.sellers.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                                        Kelola User
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" href="{{ route('admin.profile.edit') }}">
                                        Profil Admin
                                    </a>
                                </li>
                            @elseif ($navUser->isPenjual())
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('penjual.dashboard') ? 'active' : '' }}" href="{{ route('penjual.dashboard') }}">
                                        Dashboard
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('penjual.booth.*') ? 'active' : '' }}" href="{{ route('penjual.booth.edit') }}">
                                        Profil Warung
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('penjual.products.*') ? 'active' : '' }}" href="{{ route('penjual.products.index') }}">
                                        Produk
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('penjual.orders.*') ? 'active' : '' }}" href="{{ route('penjual.orders.index') }}">
                                        Pesanan Online
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('penjual.offline-sales.*') ? 'active' : '' }}" href="{{ route('penjual.offline-sales.index') }}">
                                        Penjualan Offline
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('penjual.account.*') ? 'active' : '' }}" href="{{ route('penjual.account.edit') }}">
                                        Akun & Keamanan
                                    </a>
                                </li>
                            @elseif ($navUser->isPembeli())
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('pembeli.dashboard') ? 'active' : '' }}" href="{{ route('pembeli.dashboard') }}">
                                        Dashboard
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('pembeli.cart.*') ? 'active' : '' }}" href="{{ route('pembeli.cart.index') }}">
                                        Keranjang
                                        @if ($navCartCount > 0)
                                            <span class="badge bg-warning text-dark ms-1">{{ $navCartCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('pembeli.orders.*') ? 'active' : '' }}" href="{{ route('pembeli.orders.index') }}">
                                        Pesanan Saya
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('pembeli.profile.*') ? 'active' : '' }}" href="{{ route('pembeli.profile.edit') }}">
                                        Profil Saya
                                    </a>
                                </li>
                            @endif
                        @endif
                    </ul>

                    <!-- Panel Akun Versi Mobile (Di dalam menu collapse) -->
                    <div class="navbar-account-panel d-xl-none">
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light fw-semibold px-3 text-nowrap">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-sm btn-warning text-dark fw-bold px-3 text-nowrap">
                                Daftar Akun
                            </a>
                        @else
                            <div class="user-chip">
                                <span class="user-avatar-initial" aria-hidden="true">
                                    {{ strtoupper(substr($navUser->name, 0, 1)) }}
                                </span>
                                <div class="user-chip-meta">
                                    <span class="user-name-truncate" title="{{ $navUser->name }}">
                                        {{ $navUser->name }}
                                    </span>
                                    <span class="user-role-label">
                                        {{ $navUser->role === 'admin' ? 'Kepala Koperasi' : $navUser->role }}
                                    </span>
                                </div>
                            </div>

                            <form action="{{ route('logout') }}" method="POST" class="d-inline-flex m-0 flex-shrink-0">
                                @csrf
                                <button type="submit" class="btn btn-coop-logout">
                                    Keluar
                                </button>
                            </form>
                        @endguest
                    </div>
                </div>

                <!-- Panel Kanan Versi Desktop: Identitas Akun & Keluar (Di samping Lonceng Notifikasi) -->
                <div class="navbar-account-panel d-none d-xl-flex order-xl-3 ms-xl-0">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light fw-semibold px-3 text-nowrap">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-warning text-dark fw-bold px-3 text-nowrap">
                            Daftar Akun
                        </a>
                    @else
                        <div class="user-chip">
                            <span class="user-avatar-initial" aria-hidden="true">
                                {{ strtoupper(substr($navUser->name, 0, 1)) }}
                            </span>
                            <div class="user-chip-meta">
                                <span class="user-name-truncate" title="{{ $navUser->name }}">
                                    {{ $navUser->name }}
                                </span>
                                <span class="user-role-label">
                                    {{ $navUser->role === 'admin' ? 'Kepala Koperasi' : $navUser->role }}
                                </span>
                            </div>
                        </div>

                        <form action="{{ route('logout') }}" method="POST" class="d-inline-flex m-0 flex-shrink-0">
                            @csrf
                            <button type="submit" class="btn btn-coop-logout">
                                Keluar
                            </button>
                        </form>
                    @endguest
                </div>
            </div>
        </nav>
    </header>

    @yield('hero')

    <main class="py-4">
        <div class="container">
            @include('layouts.alerts')
            @yield('content')
        </div>
    </main>

    <footer class="footer-coop py-4 mt-5">
        <div class="container">
            <div class="row gy-3 align-items-center justify-content-between">
                <div class="col-md-7 d-flex align-items-center gap-3">
                    <img
                        src="{{ asset('images/logo-unsada.png') }}"
                        alt="Logo Universitas Darma Persada"
                        width="34"
                        height="34"
                        style="object-fit: contain; flex-shrink: 0;"
                    >
                    <div>
                        <div class="fw-bold small">Kantin Online UMKM | Unit Koperasi Universitas Darma Persada</div>
                        <p class="small text-muted-coop mb-0">
                            Sistem Informasi Pemasaran dan Pemesanan Produk Kuliner UMKM Berbasis Web.
                        </p>
                    </div>
                </div>
                <div class="col-md-5 text-md-end small text-muted-coop">
                    @if (! auth()->check() || ! auth()->user()->isPenjual())
                        <a href="{{ route('home') }}" class="text-decoration-none text-muted-coop me-3">Beranda</a>
                        <a href="{{ route('products.search') }}" class="text-decoration-none text-muted-coop me-3">Cari Menu</a>
                        <a href="{{ route('booths.index') }}" class="text-decoration-none text-muted-coop">Daftar Warung</a>
                    @else
                        <span>Portal Pengelolaan Outlet UMKM UNSADA</span>
                    @endif
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            var btn = document.getElementById('themeToggleBtn');
            var txt = document.getElementById('themeToggleText');

            function syncButtonLabel() {
                var current = document.documentElement.getAttribute('data-bs-theme') || 'light';
                if (txt) {
                    txt.textContent = current === 'dark' ? 'Mode Terang' : 'Mode Gelap';
                }
            }

            syncButtonLabel();

            if (btn) {
                btn.addEventListener('click', function () {
                    var current = document.documentElement.getAttribute('data-bs-theme') || 'light';
                    var next = current === 'dark' ? 'light' : 'dark';
                    document.documentElement.setAttribute('data-bs-theme', next);
                    localStorage.setItem('booth_umkm_theme', next);
                    syncButtonLabel();
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
