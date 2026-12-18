@extends('layouts.app')

@section('title', 'Daftar Warung UMKM')

@push('styles')
<style>
    .warung-directory-card {
        border-radius: 14px;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .warung-directory-card:hover {
        transform: translateY(-4px);
        border-color: rgba(27, 54, 93, 0.42);
        box-shadow: var(--coop-shadow-md) !important;
    }

    [data-bs-theme="dark"] .warung-directory-card:hover {
        border-color: rgba(245, 158, 11, 0.45);
    }

    .warung-media-frame {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 10;
        overflow: hidden;
        background: linear-gradient(135deg, #EEF2F6 0%, #E2E8F0 100%);
        border-bottom: 1px solid var(--coop-border);
    }

    [data-bs-theme="dark"] .warung-media-frame {
        background: linear-gradient(135deg, #1E293B 0%, #0F172A 100%);
    }

    .warung-media-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
        transition: transform 0.3s ease;
    }

    .warung-directory-card:hover .warung-media-frame img {
        transform: scale(1.04);
    }

    .warung-media-fallback {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 1.25rem;
        text-align: center;
        color: var(--coop-text-muted);
    }

    .warung-media-scrim {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        padding: 1.5rem 0.85rem 0.6rem;
        background: linear-gradient(180deg, rgba(15, 23, 42, 0) 0%, rgba(15, 23, 42, 0.78) 100%);
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 0.5rem;
        pointer-events: none;
    }

    .warung-media-scrim > * {
        pointer-events: auto;
    }

    .warung-status-pill {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        font-size: 0.73rem;
        font-weight: 700;
        padding: 0.28rem 0.65rem;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.24);
    }

    .warung-status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
    }

    .warung-zoom-btn {
        background-color: rgba(15, 23, 42, 0.78);
        color: #FFFFFF;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 8px;
        font-size: 0.73rem;
        font-weight: 600;
        padding: 0.28rem 0.6rem;
        min-height: 32px;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        backdrop-filter: blur(4px);
        transition: background-color 0.15s ease;
    }

    .warung-zoom-btn:hover {
        background-color: rgba(15, 23, 42, 0.94);
        color: #FFFFFF;
    }

    .warung-desc-clamp {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.5;
    }

    .warung-meta-box {
        background-color: var(--coop-surface);
        border: 1px solid var(--coop-border);
        border-radius: 10px;
        padding: 0.75rem 0.9rem;
    }
</style>
@endpush

@section('content')
<div class="card card-coop shadow-sm p-4 mb-4">
    <div class="row g-3 align-items-center justify-content-between">
        <div class="col-md-7">
            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle mb-1">
                Mitra Kuliner Koperasi Kampus
            </span>
            <h1 class="h4 fw-bold mb-1">Direktori Warung Online UMKM</h1>
            <p class="small text-muted-coop mb-0">
                Daftar seluruh warung penjual makanan dan minuman di bawah koordinasi Koperasi UMKM Universitas Darma Persada.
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
            @php
                $boothPhotoUrl = $booth->photoUrl();
                $boothDeliveryFee = $booth->deliveryFeeAmount();
            @endphp
            <div class="col-md-6 col-lg-4">
                <article class="card card-coop warung-directory-card h-100 shadow-sm">
                    <!-- Bingkai Foto Warung Proporsional (16:10) + Pratinjau Penuh -->
                    <div class="warung-media-frame">
                        @if ($boothPhotoUrl)
                            <a href="{{ route('booths.show', $booth->slug) }}" class="d-block w-100 h-100 text-decoration-none">
                                <img
                                    src="{{ $boothPhotoUrl }}"
                                    alt="Foto Warung {{ $booth->name }}"
                                    loading="lazy"
                                >
                            </a>
                        @else
                            <a href="{{ route('booths.show', $booth->slug) }}" class="warung-media-fallback text-decoration-none">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 9l2-5h14l2 5"/>
                                    <path d="M3 9v10a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V9"/>
                                    <path d="M9 20v-6h6v6"/>
                                </svg>
                                <span class="small fw-semibold">Foto warung belum tersedia</span>
                                <span class="small">{{ $booth->location ?: 'Area Koperasi UNSADA' }}</span>
                            </a>
                        @endif

                        @if ($booth->is_open)
                            <span class="warung-status-pill bg-success text-white">
                                <span class="warung-status-dot bg-white" aria-hidden="true"></span>
                                Sedang Buka
                            </span>
                        @else
                            <span class="warung-status-pill bg-secondary text-white">
                                <span class="warung-status-dot bg-warning" aria-hidden="true"></span>
                                Sedang Tutup
                            </span>
                        @endif

                        @if ($boothPhotoUrl)
                            <div class="warung-media-scrim">
                                <span class="small text-white fw-semibold text-truncate">
                                    {{ $booth->location ?: 'Area Koperasi UNSADA' }}
                                </span>
                                <button
                                    type="button"
                                    class="warung-zoom-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#boothPhotoModal"
                                    data-photo-url="{{ $boothPhotoUrl }}"
                                    data-booth-name="{{ $booth->name }}"
                                    data-booth-location="{{ $booth->location ?: 'Area Koperasi UNSADA' }}"
                                    aria-label="Lihat foto penuh {{ $booth->name }}"
                                >
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="11" cy="11" r="7"/>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                        <line x1="11" y1="8" x2="11" y2="14"/>
                                        <line x1="8" y1="11" x2="14" y2="11"/>
                                    </svg>
                                    Perbesar
                                </button>
                            </div>
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column p-3">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <h2 class="h5 fw-bold mb-0">
                                <a href="{{ route('booths.show', $booth->slug) }}" class="text-decoration-none text-reset">
                                    {{ $booth->name }}
                                </a>
                            </h2>
                            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle tabular-nums flex-shrink-0">
                                {{ $booth->products_count }} menu
                            </span>
                        </div>

                        <p class="small text-muted-coop warung-desc-clamp mb-3 flex-grow-1">
                            {{ $booth->description ?: 'Belum ada deskripsi warung.' }}
                        </p>

                        <div class="warung-meta-box small mb-3">
                            <div class="d-flex justify-content-between gap-2 mb-1">
                                <span class="text-muted-coop">Pemilik UMKM</span>
                                <strong class="text-end text-truncate">{{ $booth->user->name ?? '-' }}</strong>
                            </div>
                            <div class="d-flex justify-content-between gap-2 mb-1">
                                <span class="text-muted-coop">Lokasi Warung</span>
                                <strong class="text-end text-truncate">{{ $booth->location ?: '-' }}</strong>
                            </div>
                            <div class="d-flex justify-content-between gap-2 mb-1">
                                <span class="text-muted-coop">Kontak Penjual</span>
                                <strong class="text-end tabular-nums">{{ $booth->phone ?: ($booth->user->phone ?? '-') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between gap-2">
                                <span class="text-muted-coop">Tarif Delivery</span>
                                <strong class="text-end text-success tabular-nums">
                                    {{ $boothDeliveryFee > 0 ? 'Rp ' . number_format($boothDeliveryFee, 0, ',', '.') : 'Gratis Ongkir' }}
                                </strong>
                            </div>
                        </div>

                        <a href="{{ route('booths.show', $booth->slug) }}" class="btn btn-coop-primary w-100 justify-content-center">
                            Lihat Produk Warung Ini
                        </a>
                    </div>
                </article>
            </div>
        @endforeach
    </div>

    <!-- Modal Pratinjau Foto Warung Ukuran Penuh (Tanpa Terpotong) -->
    <div class="modal fade" id="boothPhotoModal" tabindex="-1" aria-labelledby="boothPhotoModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content card-coop overflow-hidden" style="border-radius: 14px;">
                <div class="modal-header border-bottom py-3 px-4">
                    <div>
                        <h2 class="modal-title h5 fw-bold mb-0" id="boothPhotoModalTitle">Foto Warung</h2>
                        <div class="small text-muted-coop" id="boothPhotoModalLocation">-</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup pratinjau foto warung"></button>
                </div>
                <div class="modal-body p-3 text-center bg-body-tertiary">
                    <img
                        id="boothPhotoModalImg"
                        src=""
                        alt="Foto Warung Ukuran Penuh"
                        class="img-fluid rounded border shadow-sm"
                        style="max-height: 72vh; object-fit: contain;"
                    >
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    (function () {
        var photoModal = document.getElementById('boothPhotoModal');
        if (!photoModal) {
            return;
        }

        var modalTitle = document.getElementById('boothPhotoModalTitle');
        var modalLocation = document.getElementById('boothPhotoModalLocation');
        var modalImg = document.getElementById('boothPhotoModalImg');

        photoModal.addEventListener('show.bs.modal', function (event) {
            var trigger = event.relatedTarget;
            if (!trigger) {
                return;
            }

            var name = trigger.getAttribute('data-booth-name') || 'Foto Warung';
            var location = trigger.getAttribute('data-booth-location') || 'Area Koperasi UNSADA';
            var photoUrl = trigger.getAttribute('data-photo-url') || '';

            if (modalTitle) modalTitle.textContent = name;
            if (modalLocation) modalLocation.textContent = location;
            if (modalImg) {
                modalImg.setAttribute('src', photoUrl);
                modalImg.setAttribute('alt', 'Foto penuh ' + name);
            }
        });
    })();
</script>
@endpush
