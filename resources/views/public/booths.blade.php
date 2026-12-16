@extends('layouts.app')

@section('title', 'Daftar Warung UMKM')

@section('content')
<div class="card card-coop shadow-sm p-4 mb-4">
    <div class="row g-3 align-items-center justify-content-between">
        <div class="col-md-7">
            <h1 class="h4 fw-bold mb-1">Direktori Warung Online UMKM</h1>
            <p class="small text-muted-coop mb-0">
                Daftar seluruh outlet penjual makanan dan minuman yang berada di bawah koordinasi Koperasi UMKM Universitas Darma Persada.
            </p>
        </div>
        <div class="col-md-5">
            <form action="{{ route('booths.index') }}" method="GET" class="d-flex gap-2">
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    class="form-control"
                    placeholder="Cari nama warung atau lokasi blok..."
                    aria-label="Cari nama warung atau lokasi blok"
                >
                <button type="submit" class="btn btn-coop-primary px-3">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('booths.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
    </div>
</div>

@if ($booths->isEmpty())
    <div class="card card-coop p-5 text-center">
        <h2 class="h6 fw-bold mb-2">Warung Tidak Ditemukan</h2>
        <p class="small text-muted-coop mb-3">
            Tidak ada warung UMKM yang sesuai dengan kata kunci pencarian Anda.
        </p>
        <div>
            <a href="{{ route('booths.index') }}" class="btn btn-sm btn-coop-primary px-4">Tampilkan Semua Warung</a>
        </div>
    </div>
@else
    <div class="row g-4">
        @foreach ($booths as $booth)
            <div class="col-md-6 col-lg-4">
                <div class="card card-coop h-100 shadow-sm">
                    @if ($booth->photoUrl())
                        <img
                            src="{{ $booth->photoUrl() }}"
                            alt="Foto Warung {{ $booth->name }}"
                            class="card-img-top object-fit-cover"
                            style="height: 180px;"
                        >
                    @else
                        <div class="d-flex flex-column justify-content-center align-items-center bg-body-secondary text-muted-coop border-bottom" style="height: 180px;">
                            <span class="small fw-semibold">[LOGO / FOTO WARUNG BELUM DIUNGGAH]</span>
                            <span class="small">{{ $booth->location ?: 'Area Koperasi UNSADA' }}</span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <h2 class="h5 fw-bold mb-0">{{ $booth->name }}</h2>
                            @if ($booth->is_open)
                                <span class="badge bg-success">Sedang Buka</span>
                            @else
                                <span class="badge bg-secondary">Sedang Tutup</span>
                            @endif
                        </div>

                        <p class="small text-muted-coop mb-3 flex-grow-1">
                            {{ $booth->description ?: 'Belum ada deskripsi warung.' }}
                        </p>

                        <div class="p-3 rounded bg-body-tertiary border small mb-3">
                            <div class="mb-1"><strong>Pemilik UMKM:</strong> {{ $booth->user->name ?? '-' }}</div>
                            <div class="mb-1"><strong>Lokasi Outlet:</strong> {{ $booth->location ?: '-' }}</div>
                            <div class="mb-1"><strong>Kontak Penjual:</strong> {{ $booth->phone ?: ($booth->user->phone ?? '-') }}</div>
                            <div><strong>Jumlah Produk:</strong> {{ $booth->products_count }} menu</div>
                        </div>

                        <a href="{{ route('booths.show', $booth->slug) }}" class="btn btn-coop-primary w-100 justify-content-center">
                            Lihat Produk Warung Ini
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
