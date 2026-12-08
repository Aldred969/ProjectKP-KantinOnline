@extends('layouts.app')

@section('title', 'Kelola Produk Booth')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h1 class="h4 fw-bold mb-1">Daftar Produk: {{ $booth->name }}</h1>
        <p class="small text-muted-coop mb-0">
            Kelola menu makanan dan minuman, harga, stok, foto, serta status ketersediaan produk milik booth Anda.
        </p>
    </div>
    <a href="{{ route('penjual.products.create') }}" class="btn btn-coop-primary">
        + Tambah Produk Baru
    </a>
</div>

<div class="card card-coop shadow-sm p-4">
    @if ($products->isEmpty())
        <div class="p-5 rounded bg-body-tertiary border text-center">
            <h2 class="h6 fw-bold mb-1">Belum Ada Produk</h2>
            <p class="small text-muted-coop mb-3">
                Anda belum menambahkan produk untuk dijual pada booth ini.
            </p>
            <a href="{{ route('penjual.products.create') }}" class="btn btn-sm btn-coop-primary px-4">
                Tambah Produk Pertama
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Produk & Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Rating</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td style="width: 90px;">
                                @if ($product->photoUrl())
                                    <img
                                        src="{{ $product->photoUrl() }}"
                                        alt="Foto {{ $product->name }}"
                                        class="rounded border object-fit-cover"
                                        style="width: 72px; height: 56px;"
                                    >
                                @else
                                    <div class="rounded border bg-body-secondary text-muted-coop d-flex align-items-center justify-content-center small text-center" style="width: 72px; height: 56px; font-size: 10px;">
                                        [TANPA FOTO]
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold">
                                    <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-reset">
                                        {{ $product->name }}
                                    </a>
                                </div>
                                <div class="small text-muted-coop">{{ $product->category->name ?? '-' }}</div>
                            </td>
                            <td class="fw-bold text-success">
                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="fw-semibold">{{ $product->stock }}</span> porsi
                            </td>
                            <td>
                                @if ($product->is_available && $product->stock > 0)
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif / Habis</span>
                                @endif
                            </td>
                            <td class="small">
                                @if ((int) $product->ratings_count > 0)
                                    <span class="fw-semibold text-warning-emphasis">
                                        ★ {{ number_format((float) $product->ratings_avg_stars, 1, ',', '.') }}
                                    </span>
                                    <span class="text-muted-coop">({{ $product->ratings_count }})</span>
                                @else
                                    <span class="text-muted-coop fst-italic">Belum dinilai</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('penjual.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                                        Ubah
                                    </a>
                                    <form action="{{ route('penjual.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini dari daftar menu booth?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
