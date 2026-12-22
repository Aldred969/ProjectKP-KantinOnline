@extends('layouts.app')

@section('title', 'Reset Kata Sandi Pengguna: ' . $targetUser->name)

@section('content')
<div class="row justify-content-center py-2">
    <div class="col-lg-7">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <span class="badge bg-warning text-dark fw-semibold mb-1">Kewenangan Kepala Koperasi UMKM</span>
                <h1 class="h4 fw-bold mb-0">Setting / Reset Kata Sandi Pengguna</h1>
            </div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary px-3">
                Kembali ke Kelola User
            </a>
        </div>

        <!-- Kartu Identitas Akun Target -->
        <div class="card card-coop shadow-sm p-4 mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div
                        class="rounded-3 d-flex align-items-center justify-content-center fw-bold fs-4 flex-shrink-0"
                        style="width: 52px; height: 52px; background-color: var(--coop-navy); color: #FFFFFF;"
                        aria-hidden="true"
                    >
                        {{ strtoupper(substr($targetUser->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <h2 class="h6 fw-bold mb-0">{{ $targetUser->name }}</h2>
                            @if ($targetUser->isAdmin())
                                <span class="badge bg-dark">Kepala Koperasi</span>
                            @elseif ($targetUser->isPenjual())
                                <span class="badge bg-success">Penjual</span>
                            @else
                                <span class="badge bg-primary">Pembeli</span>
                            @endif
                        </div>
                        <div class="small text-muted-coop code-order mt-1">{{ $targetUser->email }}</div>
                        @if ($targetUser->booth)
                            <div class="small text-muted-coop">
                                Warung: <strong>{{ $targetUser->booth->name }}</strong>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="small text-muted-coop text-md-end">
                    <div>Kontak: <strong>{{ $targetUser->phone ?: '-' }}</strong></div>
                    <div>Terdaftar: {{ $targetUser->created_at?->format('d M Y') ?? '-' }}</div>
                </div>
            </div>
        </div>

        <!-- Komponen Profesional Setting / Reset Kata Sandi -->
        @include('partials.change-password-card', [
            'idPrefix' => 'adminResetUserPwd',
            'action' => route('admin.users.password.update', $targetUser),
            'title' => 'Atur Kata Sandi Baru untuk ' . $targetUser->name,
            'subtitle' => 'Tentukan kata sandi baru secara manual atau gunakan tombol Buat Sandi Acak, lalu serahkan kredensial baru kepada pemilik akun.',
            'requireCurrent' => false,
            'showGenerator' => true,
            'submitLabel' => 'Simpan & Reset Kata Sandi User',
        ])
    </div>
</div>
@endsection
