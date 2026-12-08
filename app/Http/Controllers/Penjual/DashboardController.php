<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard ringkasan booth, produk, pesanan online, dan penjualan offline (terpisah).
     */
    public function index(): View
    {
        $user = Auth::user();

        $booth = Booth::firstOrCreate(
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

        $totalProducts = $booth->products()->count();
        $activeProducts = $booth->products()->where('is_available', true)->where('stock', '>', 0)->count();

        // Statistik Penjualan Online (dari pemesanan web)
        $countPesananBaru = $booth->orders()->where('status', Order::STATUS_PESANAN)->count();
        $countDiproses = $booth->orders()->where('status', Order::STATUS_DIPROSES)->count();
        $countSiap = $booth->orders()->where('status', Order::STATUS_SIAP)->count();
        $totalRevenueOnline = (float) $booth->orders()->sum('total_price');

        // Statistik Penjualan Offline (input manual penjual, terpisah dari online)
        $offlineSalesCount = $booth->offlineSales()->count();
        $offlineSalesQty = (int) $booth->offlineSales()->sum('quantity');
        $totalRevenueOffline = (float) $booth->offlineSales()->sum('total_price');

        $recentOrders = $booth->orders()
            ->with(['user', 'details.product'])
            ->latest('ordered_at')
            ->take(5)
            ->get();

        $recentOfflineSales = $booth->offlineSales()
            ->with('product')
            ->latest('sold_at')
            ->latest('id')
            ->take(5)
            ->get();

        return view('penjual.dashboard', [
            'booth' => $booth,
            'totalProducts' => $totalProducts,
            'activeProducts' => $activeProducts,
            'countPesananBaru' => $countPesananBaru,
            'countDiproses' => $countDiproses,
            'countSiap' => $countSiap,
            'totalRevenueOnline' => $totalRevenueOnline,
            'offlineSalesCount' => $offlineSalesCount,
            'offlineSalesQty' => $offlineSalesQty,
            'totalRevenueOffline' => $totalRevenueOffline,
            'recentOrders' => $recentOrders,
            'recentOfflineSales' => $recentOfflineSales,
        ]);
    }
}
