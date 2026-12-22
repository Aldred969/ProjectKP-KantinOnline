@extends('layouts.app')

@section('title', 'Kelola Pengguna Sistem')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <span class="badge bg-warning text-dark fw-semibold mb-1">Portal Kepala Koperasi UMKM (Admin)</span>
        <h1 class="h3 fw-bold mb-1">Kelola Akun Pengguna</h1>
        <p class="small text-muted-coop mb-0">
            Pantau seluruh akun Pembeli, Penjual / Pemilik Warung, dan Pengelola Koperasi serta buat akun pengguna baru secara terpusat.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            Kembali ke Monitoring
        </a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-coop-primary px-3">
            + Buat Akun User Baru
        </a>
    </div>
</div>

<!-- Ringkasan Jumlah Pengguna per Role -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Total Pengguna</div>
            <div class="h3 fw-bold tabular-nums mb-0">{{ $totalUsers }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Pembeli</div>
            <div class="h3 fw-bold text-primary tabular-nums mb-0">{{ $totalPembeli }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Penjual / Warung</div>
            <div class="h3 fw-bold text-success tabular-nums mb-0">{{ $totalPenjual }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card card-coop shadow-sm p-3 h-100">
            <div class="small text-muted-coop mb-1">Kepala Koperasi (Admin)</div>
            <div class="h3 fw-bold text-warning-emphasis tabular-nums mb-0">{{ $totalAdmin }}</div>
        </div>
    </div>
</div>

<!-- Filter Role & Pencarian -->
<div class="card card-coop shadow-sm p-4">
    <div class="row g-3 align-items-center justify-content-between mb-4">
        <div class="col-lg-6">
            <div class="d-flex flex-wrap gap-2">
                <a
                    href="{{ route('admin.users.index', array_filter(['q' => $search !== '' ? $search : null])) }}"
                    class="btn btn-sm {{ $roleFilter === '' ? 'btn-coop-primary' : 'btn-outline-secondary' }}"
                >
                    Semua ({{ $totalUsers }})
                </a>
                <a
                    href="{{ route('admin.users.index', array_filter(['role' => 'pembeli', 'q' => $search !== '' ? $search : null])) }}"
                    class="btn btn-sm {{ $roleFilter === 'pembeli' ? 'btn-coop-primary' : 'btn-outline-secondary' }}"
                >
                    Pembeli ({{ $totalPembeli }})
                </a>
                <a
                    href="{{ route('admin.users.index', array_filter(['role' => 'penjual', 'q' => $search !== '' ? $search : null])) }}"
                    class="btn btn-sm {{ $roleFilter === 'penjual' ? 'btn-coop-primary' : 'btn-outline-secondary' }}"
                >
                    Penjual ({{ $totalPenjual }})
                </a>
                <a
                    href="{{ route('admin.users.index', array_filter(['role' => 'admin', 'q' => $search !== '' ? $search : null])) }}"
                    class="btn btn-sm {{ $roleFilter === 'admin' ? 'btn-coop-primary' : 'btn-outline-secondary' }}"
                >
                    Admin ({{ $totalAdmin }})
                </a>
            </div>
        </div>

        <div class="col-lg-6">
            <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex gap-2 justify-content-lg-end">
                @if ($roleFilter !== '')
                    <input type="hidden" name="role" value="{{ $roleFilter }}">
                @endif
                <label for="q" class="visually-hidden">Cari nama, email, atau nomor telepon pengguna</label>
                <input
                    type="search"
                    id="q"
                    name="q"
                    value="{{ $search }}"
                    class="form-control form-control-sm"
                    style="max-width: 280px;"
                    placeholder="Cari nama, email, atau telepon..."
                >
                <button type="submit" class="btn btn-sm btn-coop-primary px-3">Cari</button>
                @if ($search !== '' || $roleFilter !== '')
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
    </div>

    @if ($users->isEmpty())
        <div class="p-5 rounded bg-body-tertiary border text-center">
            <h2 class="h6 fw-bold mb-1">Tidak Ada Pengguna Ditemukan</h2>
            <p class="small text-muted-coop mb-3">
                Belum ada akun pengguna yang sesuai dengan filter atau kata kunci pencarian Anda.
            </p>
            <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-coop-primary px-4">
                + Buat Akun User Baru
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama & Email</th>
                        <th>Role</th>
                        <th>Kontak & Alamat</th>
                        <th>Warung Terhubung</th>
                        <th>Terdaftar</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $account)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $account->name }}</div>
                                <div class="small text-muted-coop code-order">{{ $account->email }}</div>
                            </td>
                            <td>
                                @if ($account->isAdmin())
                                    <span class="badge bg-dark">Kepala Koperasi</span>
                                @elseif ($account->isPenjual())
                                    <span class="badge bg-success">Penjual</span>
                                @else
                                    <span class="badge bg-primary">Pembeli</span>
                                @endif
                            </td>
                            <td class="small">
                                <div>{{ $account->phone ?: '-' }}</div>
                                <div class="text-muted-coop">{{ \Illuminate\Support\Str::limit($account->address ?: '-', 45) }}</div>
                            </td>
                            <td class="small">
                                @if ($account->booth)
                                    <div class="fw-semibold">{{ $account->booth->name }}</div>
                                    <div class="text-muted-coop">
                                        {{ $account->booth->location ?: 'Lokasi belum diatur' }}
                                        @if ($account->booth->is_open)
                                            <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle ms-1">Buka</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle ms-1">Tutup</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted-coop">-</span>
                                @endif
                            </td>
                            <td class="small text-muted-coop tabular-nums">
                                {{ $account->created_at?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap justify-content-end gap-2">
                                    @if ($account->id === auth()->id())
                                        <a href="{{ route('admin.profile.edit') }}" class="btn btn-sm btn-outline-secondary">
                                            Profil & Sandi Saya
                                        </a>
                                    @else
                                        <a href="{{ route('admin.users.password.edit', $account) }}" class="btn btn-sm btn-outline-warning text-warning-emphasis border-warning-subtle fw-semibold">
                                            Reset Sandi
                                        </a>
                                    @endif

                                    @if ($account->booth)
                                        <a href="{{ route('admin.booths.edit', $account->booth) }}" class="btn btn-sm btn-outline-primary">
                                            Edit Warung
                                        </a>
                                        <a href="{{ route('admin.booths.show', $account->booth) }}" class="btn btn-sm btn-coop-primary">
                                            Rincian
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
