@extends('layouts.app')

@section('title', 'Ubah Produk: ' . $product->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-coop shadow-sm p-4">
            <div class="mb-3">
                <h1 class="h4 fw-bold mb-1">Perbarui Informasi Produk</h1>
                <p class="small text-muted-coop mb-0">
                    Perubahan harga produk hanya berlaku untuk pesanan berikutnya dan tidak mengubah nilai transaksi lama.
                </p>
            </div>

            <form action="{{ route('penjual.products.update', $product) }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="name" class="form-label fw-semibold">Nama Produk</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $product->name) }}"
                            class="form-control @error('name') is-invalid @enderror"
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
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (int) old('category_id', $product->category_id) === $category->id ? 'selected' : '' }}>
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
                            value="{{ old('price', (int) $product->price) }}"
                            min="500"
                            step="500"
                            class="form-control @error('price') is-invalid @enderror"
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
                            value="{{ old('stock', $product->stock) }}"
                            min="0"
                            class="form-control @error('stock') is-invalid @enderror"
                            required
                        >
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="photo" class="form-label fw-semibold">Ganti Foto Produk (Maks. 2MB)</label>
                        <input
                            type="file"
                            id="photo"
                            name="photo"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="form-control @error('photo') is-invalid @enderror"
                            aria-describedby="photoHelp photoPreviewError"
                        >
                        <div id="photoHelp" class="form-text small text-muted-coop">
                            Kosongkan jika tidak ingin mengganti foto.
                        </div>
                        @error('photo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div id="photoPreviewError" class="small text-danger fw-semibold mt-1 d-none" role="alert"></div>
                    </div>

                    <div class="col-12">
                        <div class="p-3 rounded border bg-body-tertiary">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                <span id="photoPreviewLabel" class="small fw-semibold">
                                    {{ $product->photoUrl() ? 'Foto Produk Saat Ini' : 'Pratinjau Foto Produk' }}
                                </span>
                                <button
                                    type="button"
                                    id="resetPhotoBtn"
                                    class="btn btn-sm btn-outline-secondary d-none"
                                >
                                    Batalkan Foto Baru
                                </button>
                            </div>
                            <div
                                id="photoPreviewEmpty"
                                class="rounded border bg-body-secondary text-muted-coop {{ $product->photoUrl() ? 'd-none' : 'd-flex' }} align-items-center justify-content-center small text-center p-3"
                                style="min-height: 140px;"
                            >
                                Produk ini belum memiliki foto. Pilih berkas gambar di atas untuk menambahkan foto produk.
                            </div>
                            <div id="photoPreviewLoading" class="rounded border bg-body-secondary text-muted-coop d-none align-items-center justify-content-center small text-center p-3" style="min-height: 140px;">
                                Memuat pratinjau gambar...
                            </div>
                            <div id="photoPreviewContainer" class="{{ $product->photoUrl() ? '' : 'd-none' }}">
                                <img
                                    id="photoPreviewImg"
                                    src="{{ $product->photoUrl() ?? '' }}"
                                    data-initial-src="{{ $product->photoUrl() ?? '' }}"
                                    alt="Foto {{ $product->name }}"
                                    class="img-fluid rounded border object-fit-cover"
                                    style="max-height: 220px;"
                                >
                                <div id="photoPreviewMeta" class="small text-muted-coop mt-1">
                                    {{ $product->photoUrl() ? 'Foto tersimpan pada menu warung.' : '' }}
                                </div>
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
                            required
                        >{{ old('description', $product->description) }}</textarea>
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
                                {{ old('is_available', $product->is_available) ? 'checked' : '' }}
                            >
                            <label class="form-check-label fw-semibold" for="is_available">
                                Status Produk Tersedia untuk Dipesan
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('penjual.products.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-coop-primary px-4">Simpan Perubahan</button>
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
        var label = document.getElementById('photoPreviewLabel');
        var emptyBox = document.getElementById('photoPreviewEmpty');
        var loadingBox = document.getElementById('photoPreviewLoading');
        var previewContainer = document.getElementById('photoPreviewContainer');
        var previewImg = document.getElementById('photoPreviewImg');
        var previewMeta = document.getElementById('photoPreviewMeta');
        var errorBox = document.getElementById('photoPreviewError');

        if (!input || !previewImg) {
            return;
        }

        var initialSrc = previewImg.getAttribute('data-initial-src') || '';
        var allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        var maxBytes = 2 * 1024 * 1024;

        function restoreInitialState() {
            loadingBox.classList.add('d-none');
            loadingBox.classList.remove('d-flex');
            resetBtn.classList.add('d-none');

            if (initialSrc) {
                previewImg.src = initialSrc;
                previewMeta.textContent = 'Foto tersimpan pada menu warung.';
                label.textContent = 'Foto Produk Saat Ini';
                emptyBox.classList.add('d-none');
                emptyBox.classList.remove('d-flex');
                previewContainer.classList.remove('d-none');
            } else {
                previewImg.removeAttribute('src');
                previewMeta.textContent = '';
                label.textContent = 'Pratinjau Foto Produk';
                previewContainer.classList.add('d-none');
                emptyBox.classList.remove('d-none');
                emptyBox.classList.add('d-flex');
            }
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
                restoreInitialState();
                return;
            }

            if (allowedTypes.indexOf(file.type) === -1) {
                input.value = '';
                restoreInitialState();
                showError('Format berkas tidak didukung. Pilih gambar berformat JPG, JPEG, PNG, atau WEBP.');
                return;
            }

            if (file.size > maxBytes) {
                input.value = '';
                restoreInitialState();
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
                previewMeta.textContent = 'Foto baru dipilih: ' + file.name + ' (' + Math.round(file.size / 1024) + ' KB)';
                label.textContent = 'Pratinjau Foto Baru (Belum Disimpan)';
                previewContainer.classList.remove('d-none');
                resetBtn.classList.remove('d-none');
            };
            reader.onerror = function () {
                input.value = '';
                restoreInitialState();
                showError('Gagal membaca berkas gambar. Silakan coba pilih ulang berkas.');
            };
            reader.readAsDataURL(file);
        });

        resetBtn.addEventListener('click', function () {
            input.value = '';
            clearError();
            restoreInitialState();
        });
    })();
</script>
@endPushOnce
