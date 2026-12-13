<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Booth Online UMKM') | Koperasi UMKM UNSADA</title>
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
            width: 42px;
            height: 42px;
            object-fit: contain;
            flex-shrink: 0;
            filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.35));
        }

        .brand-title {
            color: #FFFFFF;
            font-weight: 700;
            font-size: 1.05rem;
            line-height: 1.2;
            display: block;
        }

        .brand-subtitle {
            color: #CBD5E1;
            font-size: 0.75rem;
            font-weight: 400;
            line-height: 1.2;
            display: block;
        }

        .navbar-coop .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            font-size: 0.925rem;
            padding: 0.5rem 0.85rem !important;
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

        .user-chip {
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            padding: 0.35rem 0.75rem;
            color: #FFFFFF;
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
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            display: inline-block;
            vertical-align: middle;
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

        <!-- Baris Utama: Brand, Menu Navigasi, dan Profil Pengguna -->
        <nav class="navbar navbar-expand-lg navbar-coop py-2" aria-label="Navigasi Utama">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2 py-1 me-3" href="{{ auth()->check() && auth()->user()->isPenjual() ? route('penjual.dashboard') : route('home') }}">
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

                <button
                    class="navbar-toggler border-light text-white px-2"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi"
                >
                    <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav me-auto my-2 my-lg-0 gap-1">
                        @if (! auth()->check() || ! auth()->user()->isPenjual())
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
                                    Daftar Booth
                                </a>
                            </li>
                        @endif

                        @auth
                            @if (auth()->user()->isAdmin())
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.booths.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                        Monitoring Koperasi
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.sellers.*') ? 'active' : '' }}" href="{{ route('admin.sellers.create') }}">
                                        + Buat Akun Outlet
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" href="{{ route('admin.profile.edit') }}">
                                        Profil Admin
                                    </a>
                                </li>
                            @elseif (auth()->user()->isPenjual())
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('penjual.dashboard') ? 'active' : '' }}" href="{{ route('penjual.dashboard') }}">
                                        Dashboard
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('penjual.booth.*') ? 'active' : '' }}" href="{{ route('penjual.booth.edit') }}">
                                        Profil Booth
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
                            @elseif (auth()->user()->isPembeli())
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('pembeli.dashboard') ? 'active' : '' }}" href="{{ route('pembeli.dashboard') }}">
                                        Dashboard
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
                        @endauth
                    </ul>

                    <!-- Panel Kanan: Aksi Login/Register atau Identitas Akun Aktif -->
                    <div class="d-flex flex-wrap align-items-center gap-2 pt-2 pt-lg-0 border-top border-secondary border-opacity-25 border-lg-0">
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light fw-semibold px-3">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-sm btn-warning text-dark fw-bold px-3">
                                Daftar Akun
                            </a>
                        @else
                            <div class="user-chip d-flex align-items-center gap-2">
                                <span class="user-avatar-initial" aria-hidden="true">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <div class="lh-sm">
                                    <span class="small fw-semibold user-name-truncate" title="{{ auth()->user()->name }}">
                                        {{ auth()->user()->name }}
                                    </span>
                                    <span class="badge bg-warning text-dark ms-1 text-uppercase" style="font-size: 0.68rem;">
                                        {{ auth()->user()->role === 'admin' ? 'Kepala Koperasi' : auth()->user()->role }}
                                    </span>
                                </div>
                            </div>

                            <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger fw-semibold px-3">
                                    Keluar
                                </button>
                            </form>
                        @endguest
                    </div>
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
                        <a href="{{ route('booths.index') }}" class="text-decoration-none text-muted-coop">Daftar Booth</a>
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
