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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    /**
     * Menampilkan Dashboard Monitoring Kepala Koperasi UMKM:
     * Rekapitulasi penjualan tiap warung dengan filter (warung, rentang tanggal, status, jenis penjualan),
     * tombol cetak rekapitulasi, dan daftar transaksi.
     */
    public function index(Request $request): View
    {
        $report = $this->buildSalesReportData($request, false);

        return view('admin.dashboard', $report);
    }

    /**
     * Menampilkan halaman Cetak Rekapitulasi Penjualan Tiap Warung (siap print / simpan PDF)
     * sesuai filter aktif (warung, periode tanggal, status pesanan, jenis penjualan).
     */
    public function printReport(Request $request): View
    {
        $report = $this->buildSalesReportData($request, true);
        $report['printedBy'] = Auth::user();
        $report['printedAt'] = now();
        $report['reportTitle'] = $report['selectedBooth']
            ? 'Laporan Rekapitulasi Penjualan Warung: '.$report['selectedBooth']->name
            : 'Laporan Rekapitulasi Penjualan Seluruh Warung UMKM';

        return view('admin.reports.print', $report);
    }

    /**
     * Menampilkan halaman Cetak Rekapitulasi khusus untuk 1 Warung tertentu.
     */
    public function printBooth(Request $request, Booth $booth): View
    {
        $report = $this->buildSalesReportData($request, true, $booth);
        $report['printedBy'] = Auth::user();
        $report['printedAt'] = now();
        $report['reportTitle'] = 'Laporan Rekapitulasi Penjualan Warung: '.$booth->name;

        return view('admin.reports.print', $report);
    }

    /**
     * Logika bersama untuk menyusun data rekapitulasi penjualan terfilter (dashboard maupun cetak).
     *
     * @return array<string, mixed>
     */
    protected function buildSalesReportData(Request $request, bool $forPrint = false, ?Booth $forcedBooth = null): array
    {
        $selectedBoothId = $forcedBooth
            ? (int) $forcedBooth->id
            : (int) $request->query('booth_id', 0);

        $statusFilter = trim((string) $request->query('status', ''));
        if (! in_array($statusFilter, [Order::STATUS_PESANAN, Order::STATUS_DIPROSES, Order::STATUS_SIAP], true)) {
            $statusFilter = '';
        }

        $salesType = trim((string) $request->query('sales_type', 'all'));
        if (! in_array($salesType, ['all', 'online', 'offline'], true)) {
            $salesType = 'all';
        }

        $startDate = trim((string) $request->query('start_date', ''));
        $endDate = trim((string) $request->query('end_date', ''));

        if ($startDate !== '' && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
            $startDate = '';
        }
        if ($endDate !== '' && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
            $endDate = '';
        }
        if ($startDate !== '' && $endDate !== '' && $startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $allBooths = Booth::query()->with('user')->orderBy('name')->get();
        $selectedBooth = $forcedBooth ?? ($selectedBoothId > 0 ? $allBooths->firstWhere('id', $selectedBoothId) : null);

        $applyOrderFilters = function ($query) use ($statusFilter, $startDate, $endDate) {
            if ($statusFilter !== '') {
                $query->where('status', $statusFilter);
            }
            if ($startDate !== '') {
                $query->whereDate('ordered_at', '>=', $startDate);
            }
            if ($endDate !== '') {
                $query->whereDate('ordered_at', '<=', $endDate);
            }
        };

        $applyOfflineFilters = function ($query) use ($startDate, $endDate) {
            if ($startDate !== '') {
                $query->whereDate('sold_at', '>=', $startDate);
            }
            if ($endDate !== '') {
                $query->whereDate('sold_at', '<=', $endDate);
            }
        };

        // Rekapitulasi Kinerja & Penjualan per Warung sesuai filter aktif
        $boothsQuery = Booth::query()
            ->with('user')
            ->withCount([
                'products',
                'orders as total_orders_count' => fn ($q) => $applyOrderFilters($q),
                'orders as pesanan_orders_count' => function ($q) use ($startDate, $endDate) {
                    $q->where('status', Order::STATUS_PESANAN);
                    if ($startDate !== '') {
                        $q->whereDate('ordered_at', '>=', $startDate);
                    }
                    if ($endDate !== '') {
                        $q->whereDate('ordered_at', '<=', $endDate);
                    }
                },
                'orders as diproses_orders_count' => function ($q) use ($startDate, $endDate) {
                    $q->where('status', Order::STATUS_DIPROSES);
                    if ($startDate !== '') {
                        $q->whereDate('ordered_at', '>=', $startDate);
                    }
                    if ($endDate !== '') {
                        $q->whereDate('ordered_at', '<=', $endDate);
                    }
                },
                'orders as siap_orders_count' => function ($q) use ($startDate, $endDate) {
                    $q->where('status', Order::STATUS_SIAP);
                    if ($startDate !== '') {
                        $q->whereDate('ordered_at', '>=', $startDate);
                    }
                    if ($endDate !== '') {
                        $q->whereDate('ordered_at', '<=', $endDate);
                    }
                },
                'offlineSales as offline_sales_count' => fn ($q) => $applyOfflineFilters($q),
            ])
            ->withSum(['orders as total_sales_sum' => fn ($q) => $applyOrderFilters($q)], 'total_price')
            ->withSum([
                'orders as completed_sales_sum' => function ($q) use ($startDate, $endDate) {
                    $q->where('status', Order::STATUS_SIAP);
                    if ($startDate !== '') {
                        $q->whereDate('ordered_at', '>=', $startDate);
                    }
                    if ($endDate !== '') {
                        $q->whereDate('ordered_at', '<=', $endDate);
                    }
                },
            ], 'total_price')
            ->withSum(['offlineSales as offline_sales_sum' => fn ($q) => $applyOfflineFilters($q)], 'total_price');

        if ($selectedBoothId > 0) {
            $boothsQuery->where('id', $selectedBoothId);
        }

        $boothsReport = $boothsQuery
            ->get()
            ->map(function (Booth $booth) use ($salesType) {
                $avgRating = Rating::query()
                    ->whereHas('product', fn ($q) => $q->withTrashed()->where('booth_id', $booth->id))
                    ->avg('stars');

                $ratingCount = Rating::query()
                    ->whereHas('product', fn ($q) => $q->withTrashed()->where('booth_id', $booth->id))
                    ->count();

                $onlineSum = (float) ($booth->total_sales_sum ?? 0);
                $offlineSum = (float) ($booth->offline_sales_sum ?? 0);

                $booth->avg_rating = $avgRating ? (float) $avgRating : null;
                $booth->rating_count = $ratingCount;
                $booth->filtered_online_sum = $salesType === 'offline' ? 0.0 : $onlineSum;
                $booth->filtered_offline_sum = $salesType === 'online' ? 0.0 : $offlineSum;
                $booth->combined_sales_sum = $booth->filtered_online_sum + $booth->filtered_offline_sum;

                return $booth;
            })
            ->sortByDesc('combined_sales_sum')
            ->values();

        // Statistik ringkasan sesuai filter aktif
        $totalBooths = $boothsReport->count();
        $openBooths = $boothsReport->where('is_open', true)->count();
        $totalProducts = (int) $boothsReport->sum('products_count');

        $totalOrders = $salesType === 'offline' ? 0 : (int) $boothsReport->sum('total_orders_count');
        $countPesanan = $salesType === 'offline' ? 0 : (int) $boothsReport->sum('pesanan_orders_count');
        $countDiproses = $salesType === 'offline' ? 0 : (int) $boothsReport->sum('diproses_orders_count');
        $countSiap = $salesType === 'offline' ? 0 : (int) $boothsReport->sum('siap_orders_count');

        $totalOmzetAll = (float) $boothsReport->sum('filtered_online_sum');
        $totalOmzetCompleted = $salesType === 'offline' ? 0.0 : (float) $boothsReport->sum(fn (Booth $b) => (float) ($b->completed_sales_sum ?? 0));

        $totalOfflineCount = $salesType === 'online' ? 0 : (int) $boothsReport->sum('offline_sales_count');
        $totalOfflineOmzet = (float) $boothsReport->sum('filtered_offline_sum');
        $totalCombinedOmzet = $totalOmzetAll + $totalOfflineOmzet;

        // Query transaksi online terfilter
        $ordersQuery = Order::query()
            ->with(['user', 'booth', 'details.product']);

        if ($selectedBoothId > 0) {
            $ordersQuery->where('booth_id', $selectedBoothId);
        }
        $applyOrderFilters($ordersQuery);

        // Query penjualan offline terfilter
        $offlineQuery = OfflineSale::query()
            ->with(['booth', 'product']);

        if ($selectedBoothId > 0) {
            $offlineQuery->where('booth_id', $selectedBoothId);
        }
        $applyOfflineFilters($offlineQuery);

        if ($forPrint) {
            $orders = $salesType === 'offline'
                ? collect()
                : $ordersQuery->latest('ordered_at')->get();

            $offlineSales = $salesType === 'online'
                ? collect()
                : $offlineQuery->latest('sold_at')->latest('id')->get();
        } else {
            $orders = $ordersQuery
                ->latest('ordered_at')
                ->paginate(10)
                ->withQueryString();

            $offlineSales = $offlineQuery
                ->latest('sold_at')
                ->latest('id')
                ->take(10)
                ->get();
        }

        return [
            'allBooths' => $allBooths,
            'selectedBooth' => $selectedBooth,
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
            'totalCombinedOmzet' => $totalCombinedOmzet,
            'boothsReport' => $boothsReport,
            'orders' => $orders,
            'offlineSales' => $offlineSales,
            'selectedBoothId' => $selectedBoothId,
            'statusFilter' => $statusFilter,
            'salesType' => $salesType,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ];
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

            $defaultBoothName = $newSeller->name;
            $baseSlug = Str::slug($defaultBoothName) ?: 'warung-umkm';
            $slug = $baseSlug.'-'.$newSeller->id;

            Booth::create([
                'user_id' => $newSeller->id,
                'name' => $defaultBoothName,
                'slug' => $slug,
                'description' => 'Profil outlet belum dilengkapi oleh penjual.',
                'location' => 'Belum diatur penjual',
                'phone' => null,
                'payment_info' => 'Tunai saat pengambilan di Warung',
                'is_open' => true,
            ]);

            return $newSeller;
        });

        return redirect()
            ->route('admin.dashboard')
            ->with(
                'success',
                'Akun login Penjual atas nama "'.$seller->name.'" ('.$seller->email.') berhasil dibuat! Penjual kini dapat login untuk melengkapi detail outlet online miliknya.'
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
