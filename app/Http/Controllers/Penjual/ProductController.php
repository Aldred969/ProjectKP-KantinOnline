<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk milik booth penjual yang sedang login.
     */
    public function index(): View
    {
        $booth = $this->getOwnedBooth();

        $products = Product::query()
            ->with('category')
            ->withRatingStats()
            ->where('booth_id', $booth->id)
            ->latest()
            ->get();

        return view('penjual.products.index', [
            'booth' => $booth,
            'products' => $products,
        ]);
    }

    /**
     * Menampilkan formulir tambah produk baru.
     */
    public function create(): View
    {
        $booth = $this->getOwnedBooth();
        $categories = Category::orderBy('name')->get();

        return view('penjual.products.create', [
            'booth' => $booth,
            'categories' => $categories,
        ]);
    }

    /**
     * Menyimpan produk baru milik booth penjual ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $booth = $this->getOwnedBooth();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:500', 'max:10000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:10000'],
            'description' => ['required', 'string', 'max:2000'],
            'is_available' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.min' => 'Harga produk minimal Rp 500.',
            'stock.required' => 'Stok produk wajib diisi.',
            'stock.min' => 'Stok produk tidak boleh bernilai negatif.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'photo.image' => 'File yang diunggah harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto produk maksimal 2 MB (2048 KB).',
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'produk-umkm';
        $slug = $baseSlug;
        $counter = 1;
        while (Product::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter++;
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('products', 'public');
        }

        Product::create([
            'booth_id' => $booth->id,
            'category_id' => (int) $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => (int) $validated['stock'],
            'photo' => $photoPath,
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()
            ->route('penjual.products.index')
            ->with('success', 'Produk "'.$validated['name'].'" berhasil ditambahkan ke warung Anda.');
    }

    /**
     * Menampilkan formulir ubah produk (dengan pemeriksaan kepemilikan di sisi server).
     */
    public function edit(Product $product): View
    {
        $booth = $this->getOwnedBooth();
        $this->authorizeProductOwnership($product, $booth);

        $categories = Category::orderBy('name')->get();

        return view('penjual.products.edit', [
            'booth' => $booth,
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    /**
     * Memperbarui data produk milik penjual (dengan pemeriksaan kepemilikan di sisi server).
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $booth = $this->getOwnedBooth();
        $this->authorizeProductOwnership($product, $booth);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:500', 'max:10000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:10000'],
            'description' => ['required', 'string', 'max:2000'],
            'is_available' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.min' => 'Harga produk minimal Rp 500.',
            'stock.required' => 'Stok produk wajib diisi.',
            'stock.min' => 'Stok produk tidak boleh bernilai negatif.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'photo.image' => 'File yang diunggah harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto produk maksimal 2 MB (2048 KB).',
        ]);

        if ($product->name !== $validated['name']) {
            $baseSlug = Str::slug($validated['name']) ?: 'produk-umkm';
            $slug = $baseSlug;
            $counter = 1;
            while (Product::withTrashed()->where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = $baseSlug.'-'.$counter++;
            }
            $product->slug = $slug;
        }

        if ($request->hasFile('photo')) {
            if ($product->photo && Storage::disk('public')->exists($product->photo)) {
                Storage::disk('public')->delete($product->photo);
            }
            $product->photo = $request->file('photo')->store('products', 'public');
        }

        $product->category_id = (int) $validated['category_id'];
        $product->name = $validated['name'];
        $product->description = $validated['description'];
        $product->price = $validated['price'];
        $product->stock = (int) $validated['stock'];
        $product->is_available = $request->boolean('is_available');
        $product->save();

        return redirect()
            ->route('penjual.products.index')
            ->with('success', 'Data produk "'.$product->name.'" berhasil diperbarui.');
    }

    /**
     * Menghapus produk milik penjual dari katalog booth dengan tetap menjaga keutuhan histori transaksi pembeli.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $booth = $this->getOwnedBooth();
        $this->authorizeProductOwnership($product, $booth);

        $productName = $product->name;
        $hasTransactionHistory = $product->orderDetails()->exists()
            || $product->ratings()->exists()
            || $product->offlineSales()->exists();

        if ($product->photo && Storage::disk('public')->exists($product->photo)) {
            Storage::disk('public')->delete($product->photo);
        }

        if ($hasTransactionHistory) {
            $product->photo = null;
            $product->stock = 0;
            $product->is_available = false;
            $product->save();
            $product->delete();

            return redirect()
                ->route('penjual.products.index')
                ->with('success', 'Produk "'.$productName.'" berhasil dihapus dari daftar menu warung. Data riwayat pesanan pembeli tetap tersimpan dengan aman.');
        }

        $product->forceDelete();

        return redirect()
            ->route('penjual.products.index')
            ->with('success', 'Produk "'.$productName.'" beserta fotonya berhasil dihapus.');
    }

    /**
     * Memastikan produk benar-benar milik warung penjual yang sedang login.
     */
    protected function authorizeProductOwnership(Product $product, Booth $booth): void
    {
        if ((int) $product->booth_id !== (int) $booth->id) {
            abort(403, 'Akses ditolak. Anda tidak memiliki hak untuk mengakses atau mengubah produk milik warung lain.');
        }
    }

    protected function getOwnedBooth(): Booth
    {
        $user = Auth::user();

        return Booth::firstOrCreate(
            ['user_id' => $user->id],
            [
                'name' => 'Warung '.$user->name,
                'slug' => Str::slug('warung-'.$user->name.'-'.$user->id),
                'description' => 'Warung UMKM kuliner anggota Koperasi Universitas Darma Persada.',
                'location' => 'Area Koperasi Kampus UNSADA',
                'phone' => $user->phone,
                'payment_info' => 'Tunai saat pengambilan di Warung',
                'is_open' => true,
            ]
        );
    }
}
