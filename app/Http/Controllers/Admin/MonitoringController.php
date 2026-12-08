<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use App\Models\OfflineSale;
use App\Models\Order;
use App\Models\Product;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    /**
     * Menampilkan Dashboard Monitoring Kepala Koperasi UMKM:
     * Rekapitulasi penjualan tiap outlet/booth, statistik transaksi, dan daftar pesanan seluruh booth.
     */
    public function index(Request $request): View
    {
        $selectedBoothId = (int) $request->query('booth_id', 0);
        $statusFilter = trim((string) $request->query('status', ''));

        // Statistik Global Seluruh Outlet Koperasi
        $totalBooths = Booth::count();
        $openBooths = Booth::where('is_open', true)->count();
        $totalProducts = Product::count();

        $totalOrders = Order::count();
        $countPesanan = Order::where('status', Order::STATUS_PESANAN)->count();
        $countDiproses = Order::where('status', Order::STATUS_DIPROSES)->count();
        $countSiap = Order::where('status', Order::STATUS_SIAP)->count();

        $totalOmzetAll = (float) Order::sum('total_price');
        $totalOmzetCompleted = (float) Order::where('status', Order::STATUS_SIAP)->sum('total_price');

        // Statistik Global Penjualan Offline (Terpisah dari Online)
        $totalOfflineCount = OfflineSale::count();
        $totalOfflineOmzet = (float) OfflineSale::sum('total_price');

        // Rekapitulasi Kinerja & Penjualan per Outlet / Booth (Online vs Offline Terpisah)
        $boothsReport = Booth::query()
            ->with('user')
            ->withCount([
                'products',
                'orders as total_orders_count',
                'orders as pesanan_orders_count' => fn ($q) => $q->where('status', Order::STATUS_PESANAN),
                'orders as diproses_orders_count' => fn ($q) => $q->where('status', Order::STATUS_DIPROSES),
                'orders as siap_orders_count' => fn ($q) => $q->where('status', Order::STATUS_SIAP),
                'offlineSales as offline_sales_count',
            ])
            ->withSum('orders as total_sales_sum', 'total_price')
            ->withSum([
                'orders as completed_sales_sum' => fn ($q) => $q->where('status', Order::STATUS_SIAP),
            ], 'total_price')
            ->withSum('offlineSales as offline_sales_sum', 'total_price')
            ->orderByDesc('total_sales_sum')
            ->get()
            ->map(function (Booth $booth) {
                $avgRating = Rating::query()
                    ->whereHas('product', fn ($q) => $q->withTrashed()->where('booth_id', $booth->id))
                    ->avg('stars');

                $ratingCount = Rating::query()
                    ->whereHas('product', fn ($q) => $q->withTrashed()->where('booth_id', $booth->id))
                    ->count();

                $booth->avg_rating = $avgRating ? (float) $avgRating : null;
                $booth->rating_count = $ratingCount;

                return $booth;
            });

        // Daftar Transaksi Lintas Booth dengan Filter
        $ordersQuery = Order::query()
            ->with(['user', 'booth', 'details.product']);

        if ($selectedBoothId > 0) {
            $ordersQuery->where('booth_id', $selectedBoothId);
        }

        if (in_array($statusFilter, [Order::STATUS_PESANAN, Order::STATUS_DIPROSES, Order::STATUS_SIAP], true)) {
            $ordersQuery->where('status', $statusFilter);
        }

        $orders = $ordersQuery
            ->latest('ordered_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.dashboard', [
            'totalBooths' => $totalBooths,
            'openBooths' => $openBooths,
            'totalProducts' => $totalProducts,
            'totalOrders' => $totalOrders,
            'countPesanan' => $countPesanan,
            'countDiproses' => $countDiproses,
            'countSiap' => $countSiap,
            'totalOmzetAll' => $totalOmzetAll,
            'totalOmzetCompleted' => $totalOmzetCompleted,
            'totalOfflineCount' => $totalOfflineCount,
            'totalOfflineOmzet' => $totalOfflineOmzet,
            'boothsReport' => $boothsReport,
            'orders' => $orders,
            'selectedBoothId' => $selectedBoothId,
            'statusFilter' => $statusFilter,
        ]);
    }

    /**
     * Menampilkan formulir pembuatan akun login Penjual baru oleh Kepala Koperasi UMKM.
     */
    public function createSeller(): View
    {
        return view('admin.create-seller');
    }

    /**
     * Menyimpan akun login Penjual baru ke database.
     * Detail lengkap outlet/booth online selanjutnya dikelola mandiri oleh Penjual.
     */
    public function storeSeller(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama pemilik atau penanggung jawab outlet wajib diisi.',
            'email.required' => 'Alamat email login penjual wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah digunakan oleh akun lain.',
            'password.required' => 'Kata sandi awal untuk akun penjual wajib diisi.',
            'password.min' => 'Kata sandi minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $seller = DB::transaction(function () use ($validated) {
            $newSeller = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => User::ROLE_PENJUAL,
            ]);

            $defaultBoothName = 'Outlet ' . $newSeller->name;
            $baseSlug = Str::slug($defaultBoothName) ?: 'outlet-umkm';
            $slug = $baseSlug . '-' . $newSeller->id;

            Booth::create([
                'user_id' => $newSeller->id,
                'name' => $defaultBoothName,
                'slug' => $slug,
                'description' => 'Profil outlet belum dilengkapi oleh penjual.',
                'location' => 'Belum diatur penjual',
                'phone' => null,
                'payment_info' => 'Tunai saat pengambilan di Booth',
                'is_open' => true,
            ]);

            return $newSeller;
        });

        return redirect()
            ->route('admin.dashboard')
            ->with(
                'success',
                'Akun login Penjual atas nama "' . $seller->name . '" (' . $seller->email . ') berhasil dibuat! Penjual kini dapat login untuk melengkapi detail outlet online miliknya.'
            );
    }

    /**
     * Menampilkan laporan detail penjualan, performa produk, dan riwayat pesanan untuk 1 outlet/booth.
     */
    public function showBooth(Booth $booth): View
    {
        $booth->load('user');

        $totalOrders = $booth->orders()->count();
        $countPesanan = $booth->orders()->where('status', Order::STATUS_PESANAN)->count();
        $countDiproses = $booth->orders()->where('status', Order::STATUS_DIPROSES)->count();
        $countSiap = $booth->orders()->where('status', Order::STATUS_SIAP)->count();

        $totalSales = (float) $booth->orders()->sum('total_price');
        $completedSales = (float) $booth->orders()->where('status', Order::STATUS_SIAP)->sum('total_price');

        $offlineSalesCount = $booth->offlineSales()->count();
        $offlineSalesQty = (int) $booth->offlineSales()->sum('quantity');
        $offlineTotalSales = (float) $booth->offlineSales()->sum('total_price');

        $productsReport = Product::withTrashed()
            ->with('category')
            ->withRatingStats()
            ->withSum('orderDetails as total_qty_sold', 'quantity')
            ->withSum('orderDetails as total_product_revenue', 'subtotal')
            ->withSum('offlineSales as offline_qty_sold', 'quantity')
            ->withSum('offlineSales as offline_product_revenue', 'total_price')
            ->where('booth_id', $booth->id)
            ->where(function ($query) {
                $query->whereNull('deleted_at')
                    ->orWhereHas('orderDetails')
                    ->orWhereHas('offlineSales');
            })
            ->orderByDesc('total_product_revenue')
            ->get();

        $boothOrders = Order::query()
            ->with(['user', 'details.product'])
            ->where('booth_id', $booth->id)
            ->latest('ordered_at')
            ->paginate(10, ['*'], 'online_page');

        $boothOfflineSales = OfflineSale::query()
            ->with('product')
            ->where('booth_id', $booth->id)
            ->latest('sold_at')
            ->latest('id')
            ->paginate(10, ['*'], 'offline_page');

        return view('admin.booth-show', [
            'booth' => $booth,
            'totalOrders' => $totalOrders,
            'countPesanan' => $countPesanan,
            'countDiproses' => $countDiproses,
            'countSiap' => $countSiap,
            'totalSales' => $totalSales,
            'completedSales' => $completedSales,
            'offlineSalesCount' => $offlineSalesCount,
            'offlineSalesQty' => $offlineSalesQty,
            'offlineTotalSales' => $offlineTotalSales,
            'productsReport' => $productsReport,
            'boothOrders' => $boothOrders,
            'boothOfflineSales' => $boothOfflineSales,
        ]);
    }
}
