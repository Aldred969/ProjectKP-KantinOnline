<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use App\Models\OfflineSale;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OfflineSaleController extends Controller
{
    /**
     * Menampilkan halaman Pencatatan Penjualan Offline (manual) yang terpisah dari pesanan online web.
     */
    public function index(Request $request): View
    {
        $booth = $this->getOwnedBooth();

        $dateFrom = trim((string) $request->query('date_from', ''));
        $dateTo = trim((string) $request->query('date_to', ''));
        $productFilter = (int) $request->query('product_id', 0);
        $paymentFilter = trim((string) $request->query('payment_method', ''));

        // Daftar produk aktif milik booth untuk pilihan input pencatatan offline
        $products = Product::query()
            ->where('booth_id', $booth->id)
            ->orderBy('name')
            ->get();

        // Daftar seluruh produk (termasuk yang diarsipkan) untuk filter riwayat
        $filterProducts = Product::withTrashed()
            ->where('booth_id', $booth->id)
            ->where(function ($query) {
                $query->whereNull('deleted_at')
                    ->orWhereHas('offlineSales');
            })
            ->orderBy('name')
            ->get();

        // Statistik khusus Penjualan Offline milik booth ini
        $offlineCountAll = $booth->offlineSales()->count();
        $offlineQtyAll = (int) $booth->offlineSales()->sum('quantity');
        $offlineRevenueAll = (float) $booth->offlineSales()->sum('total_price');
        $offlineRevenueToday = (float) $booth->offlineSales()
            ->whereDate('sold_at', now()->toDateString())
            ->sum('total_price');

        // Pembanding terpisah: Statistik Penjualan Online (dari pemesanan web)
        $onlineOrdersCount = $booth->orders()->count();
        $onlineRevenueAll = (float) $booth->orders()->sum('total_price');

        // Query Riwayat Penjualan Offline dengan filter
        $salesQuery = OfflineSale::query()
            ->with('product')
            ->where('booth_id', $booth->id);

        if ($dateFrom !== '') {
            $salesQuery->whereDate('sold_at', '>=', $dateFrom);
        }

        if ($dateTo !== '') {
            $salesQuery->whereDate('sold_at', '<=', $dateTo);
        }

        if ($productFilter > 0) {
            $salesQuery->where('product_id', $productFilter);
        }

        if (in_array($paymentFilter, OfflineSale::allowedPaymentMethods(), true)) {
            $salesQuery->where('payment_method', $paymentFilter);
        }

        $filteredRevenue = (float) (clone $salesQuery)->sum('total_price');
        $filteredQty = (int) (clone $salesQuery)->sum('quantity');

        $offlineSales = $salesQuery
            ->latest('sold_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('penjual.offline-sales.index', [
            'booth' => $booth,
            'products' => $products,
            'filterProducts' => $filterProducts,
            'offlineSales' => $offlineSales,
            'offlineCountAll' => $offlineCountAll,
            'offlineQtyAll' => $offlineQtyAll,
            'offlineRevenueAll' => $offlineRevenueAll,
            'offlineRevenueToday' => $offlineRevenueToday,
            'onlineOrdersCount' => $onlineOrdersCount,
            'onlineRevenueAll' => $onlineRevenueAll,
            'filteredRevenue' => $filteredRevenue,
            'filteredQty' => $filteredQty,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'productFilter' => $productFilter,
            'paymentFilter' => $paymentFilter,
            'paymentMethods' => OfflineSale::allowedPaymentMethods(),
        ]);
    }

    /**
     * Menyimpan catatan penjualan offline secara manual oleh Penjual.
     */
    public function store(Request $request): RedirectResponse
    {
        $booth = $this->getOwnedBooth();

        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'payment_method' => ['required', 'string', Rule::in(OfflineSale::allowedPaymentMethods())],
            'sold_at' => ['nullable', 'date'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:500'],
            'deduct_stock' => ['nullable', 'boolean'],
        ], [
            'product_id.required' => 'Silakan pilih produk yang terjual.',
            'product_id.exists' => 'Produk yang dipilih tidak ditemukan.',
            'quantity.required' => 'Jumlah terjual wajib diisi.',
            'quantity.integer' => 'Jumlah terjual harus berupa angka bulat.',
            'quantity.min' => 'Jumlah terjual minimal 1 porsi.',
            'quantity.max' => 'Jumlah terjual maksimal 1000 porsi per catatan.',
            'payment_method.required' => 'Metode pembayaran offline wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran offline tidak valid.',
            'sold_at.date' => 'Format tanggal dan waktu penjualan tidak valid.',
        ]);

        $deductStock = $request->boolean('deduct_stock');
        $quantity = (int) $validated['quantity'];
        $soldAt = ! empty($validated['sold_at'])
            ? Carbon::parse($validated['sold_at'])
            : now();

        try {
            $sale = DB::transaction(function () use ($booth, $validated, $quantity, $deductStock, $soldAt) {
                $product = Product::query()
                    ->where('id', (int) $validated['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                // Pemeriksaan kepemilikan produk di sisi server
                if ((int) $product->booth_id !== (int) $booth->id) {
                    abort(403, 'Akses ditolak. Anda hanya dapat mencatat penjualan offline untuk produk milik booth Anda sendiri.');
                }

                if ($deductStock && $quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Jumlah terjual (' . $quantity . ' porsi) melebihi sisa stok produk "' . $product->name . '" (' . $product->stock . ' porsi). Sesuaikan stok atau nonaktifkan opsi pengurangan stok otomatis.',
                    ]);
                }

                // Harga satuan diambil dari database sebagai snapshot saat transaksi dicatat
                $unitPrice = (float) $product->price;
                $totalPrice = $unitPrice * $quantity;

                $newSale = OfflineSale::create([
                    'sale_code' => $this->generateUniqueSaleCode(),
                    'booth_id' => $booth->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                    'payment_method' => $validated['payment_method'],
                    'customer_name' => ! empty($validated['customer_name']) ? trim((string) $validated['customer_name']) : null,
                    'notes' => ! empty($validated['notes']) ? trim((string) $validated['notes']) : null,
                    'deduct_stock' => $deductStock,
                    'sold_at' => $soldAt,
                ]);

                if ($deductStock) {
                    $product->decrement('stock', $quantity);
                }

                return $newSale;
            });
        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', collect($e->errors())->flatten()->first() ?? 'Gagal menyimpan catatan penjualan offline.');
        }

        return redirect()
            ->route('penjual.offline-sales.index')
            ->with(
                'success',
                'Penjualan offline ' . $sale->sale_code . ' (' . $sale->product_name . ' x' . $sale->quantity . ' = Rp ' . number_format((float) $sale->total_price, 0, ',', '.') . ') berhasil dicatat.'
            );
    }

    /**
     * Menghapus catatan penjualan offline milik booth penjual (misal jika salah input).
     * Apabila sebelumnya mengurangi stok otomatis, stok produk dikembalikan secara aman.
     */
    public function destroy(OfflineSale $offlineSale): RedirectResponse
    {
        $booth = $this->getOwnedBooth();
        $this->authorizeOfflineSaleOwnership($offlineSale, $booth);

        $saleCode = $offlineSale->sale_code;
        $restoredStock = false;

        DB::transaction(function () use ($offlineSale, &$restoredStock) {
            if ($offlineSale->deduct_stock) {
                $product = Product::query()
                    ->where('id', $offlineSale->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($product) {
                    $product->increment('stock', $offlineSale->quantity);
                    $restoredStock = true;
                }
            }

            $offlineSale->delete();
        });

        $message = 'Catatan penjualan offline ' . $saleCode . ' berhasil dihapus.';
        if ($restoredStock) {
            $message .= ' Stok produk telah dikembalikan secara otomatis.';
        }

        return redirect()
            ->route('penjual.offline-sales.index')
            ->with('success', $message);
    }

    /**
     * Memastikan catatan penjualan offline benar-benar milik booth penjual yang sedang login.
     */
    protected function authorizeOfflineSaleOwnership(OfflineSale $offlineSale, Booth $booth): void
    {
        if ((int) $offlineSale->booth_id !== (int) $booth->id) {
            abort(403, 'Akses ditolak. Anda tidak berhak menghapus catatan penjualan offline milik booth lain.');
        }
    }

    protected function generateUniqueSaleCode(): string
    {
        do {
            $code = 'OFF-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (OfflineSale::where('sale_code', $code)->exists());

        return $code;
    }

    protected function getOwnedBooth(): Booth
    {
        $user = Auth::user();

        return Booth::firstOrCreate(
            ['user_id' => $user->id],
            [
                'name' => 'Booth ' . $user->name,
                'slug' => Str::slug('booth-' . $user->name . '-' . $user->id),
                'description' => 'Booth UMKM kuliner anggota Koperasi Universitas Darma Persada.',
                'location' => 'Area Koperasi Kampus UNSADA',
                'phone' => $user->phone,
                'payment_info' => 'Tunai saat pengambilan di Booth',
                'is_open' => true,
            ]
        );
    }
}
