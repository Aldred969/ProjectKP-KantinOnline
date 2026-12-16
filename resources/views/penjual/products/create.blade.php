@extends('layouts.app')

@section('title', 'Tambah Produk Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-coop shadow-sm p-4">
            <div class="mb-3">
                <h1 class="h4 fw-bold mb-1">Tambah Produk Baru ke {{ $booth->name }}</h1>
                <p class="small text-muted-coop mb-0">
                    Isi rincian produk makanan atau minuman yang akan ditawarkan pada halaman warung Anda.
                </p>
            </div>

            <form action="{{ route('penjual.products.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf

                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="name" class="form-label fw-semibold">Nama Produk</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Contoh: Nasi Ayam Bakar Madu"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-5">
                        <label for="category_id" class="form-label fw-semibold">Kategori Produk</label>
                        <select
                            id="category_id"
                            name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (int) old('category_id') === $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="price" class="form-label fw-semibold">Harga Satuan (Rp)</label>
                        <input
                            type="number"
                            id="price"
                            name="price"
                            value="{{ old('price') }}"
                            min="500"
                            step="500"
                            class="form-control @error('price') is-invalid @enderror"
                            placeholder="15000"
                            required
                        >
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="stock" class="form-label fw-semibold">Jumlah Stok (Porsi)</label>
                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            value="{{ old('stock', 20) }}"
                            min="0"
                            class="form-control @error('stock') is-invalid @enderror"
                            required
                        >
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="photo" class="form-label fw-semibold">Foto Produk (Maks. 2MB)</label>
                        <input
                            type="file"
                            id="photo"
                            name="photo"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="form-control @error('photo') is-invalid @enderror"
                            aria-describedby="photoHelp photoPreviewError"
                        >
                        <div id="photoHelp" class="form-text small text-muted-coop">
                            Format JPG, JPEG, PNG, atau WEBP.
                        </div>
                        @error('photo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div id="photoPreviewError" class="small text-danger fw-semibold mt-1 d-none" role="alert"></div>
                    </div>

                    <div class="col-12">
                        <div class="p-3 rounded border bg-body-tertiary">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                <span class="small fw-semibold">Pratinjau Foto Produk</span>
                                <button
                                    type="button"
                                    id="resetPhotoBtn"
                                    class="btn btn-sm btn-outline-secondary d-none"
                                >
                                    Hapus Pilihan Foto
                                </button>
                            </div>
                            <div id="photoPreviewEmpty" class="rounded border bg-body-secondary text-muted-coop d-flex align-items-center justify-content-center small text-center p-3" style="min-height: 140px;">
                                Belum ada foto dipilih. Pilih berkas gambar di atas untuk melihat tampilan foto produk.
                            </div>
                            <div id="photoPreviewLoading" class="rounded border bg-body-secondary text-muted-coop d-none align-items-center justify-content-center small text-center p-3" style="min-height: 140px;">
                                Memuat pratinjau gambar...
                            </div>
                            <div id="photoPreviewContainer" class="d-none">
                                <img
                                    id="photoPreviewImg"
                                    src=""
                                    alt="Pratinjau foto produk yang dipilih"
                                    class="img-fluid rounded border object-fit-cover"
                                    style="max-height: 220px;"
                                >
                                <div id="photoPreviewMeta" class="small text-muted-coop mt-1"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">Deskripsi Lengkap Produk</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="3"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Jelaskan komposisi menu, ukuran porsi, atau keunggulan produk..."
                            required
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch p-3 rounded border bg-body-tertiary">
                            <input
                                class="form-check-input ms-0 me-2"
                                type="checkbox"
                                role="switch"
                                id="is_available"
                                name="is_available"
                                value="1"
                                {{ old('is_available', true) ? 'checked' : '' }}
                            >
                            <label class="form-check-label fw-semibold" for="is_available">
                                Aktifkan Ketersediaan Produk (Tampilkan untuk Dipesan Pembeli)
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('penjual.products.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-coop-primary px-4">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@pushOnce('scripts')
<script>
    (function () {
        var input = document.getElementById('photo');
        var resetBtn = document.getElementById('resetPhotoBtn');
        var emptyBox = document.getElementById('photoPreviewEmpty');
        var loadingBox = document.getElementById('photoPreviewLoading');
        var previewContainer = document.getElementById('photoPreviewContainer');
        var previewImg = document.getElementById('photoPreviewImg');
        var previewMeta = document.getElementById('photoPreviewMeta');
        var errorBox = document.getElementById('photoPreviewError');

        if (!input) {
            return;
        }

        var allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        var maxBytes = 2 * 1024 * 1024;

        function showEmptyState() {
            previewImg.removeAttribute('src');
            previewContainer.classList.add('d-none');
            loadingBox.classList.add('d-none');
            loadingBox.classList.remove('d-flex');
            emptyBox.classList.remove('d-none');
            emptyBox.classList.add('d-flex');
            resetBtn.classList.add('d-none');
        }

        function showError(message) {
            errorBox.textContent = message;
            errorBox.classList.remove('d-none');
            input.classList.add('is-invalid');
        }

        function clearError() {
            errorBox.textContent = '';
            errorBox.classList.add('d-none');
            input.classList.remove('is-invalid');
        }

        input.addEventListener('change', function () {
            clearError();

            var file = input.files && input.files[0] ? input.files[0] : null;
            if (!file) {
                showEmptyState();
                return;
            }

            if (allowedTypes.indexOf(file.type) === -1) {
                input.value = '';
                showEmptyState();
                showError('Format berkas tidak didukung. Pilih gambar berformat JPG, JPEG, PNG, atau WEBP.');
                return;
            }

            if (file.size > maxBytes) {
                input.value = '';
                showEmptyState();
                showError('Ukuran gambar melebihi batas 2 MB. Silakan pilih gambar dengan ukuran lebih kecil.');
                return;
            }

            emptyBox.classList.add('d-none');
            emptyBox.classList.remove('d-flex');
            previewContainer.classList.add('d-none');
            loadingBox.classList.remove('d-none');
            loadingBox.classList.add('d-flex');

            var reader = new FileReader();
            reader.onload = function (event) {
                loadingBox.classList.add('d-none');
                loadingBox.classList.remove('d-flex');
                previewImg.src = event.target.result;
                previewMeta.textContent = file.name + ' (' + Math.round(file.size / 1024) + ' KB)';
                previewContainer.classList.remove('d-none');
                resetBtn.classList.remove('d-none');
            };
            reader.onerror = function () {
                input.value = '';
                showEmptyState();
                showError('Gagal membaca berkas gambar. Silakan coba pilih ulang berkas.');
            };
            reader.readAsDataURL(file);
        });

        resetBtn.addEventListener('click', function () {
            input.value = '';
            clearError();
            showEmptyState();
        });
    })();
</script>
@endPushOnce
