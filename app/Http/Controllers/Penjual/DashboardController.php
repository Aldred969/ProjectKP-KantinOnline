<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use App\Models\Order;
use App\Models\OrderNotification;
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
                'name' => 'Warung '.$user->name,
                'slug' => Str::slug('warung-'.$user->name.'-'.$user->id),
                'description' => 'Warung UMKM kuliner anggota Koperasi Universitas Darma Persada.',
                'location' => 'Area Koperasi Kampus UNSADA',
                'phone' => $user->phone,
                'payment_info' => 'Tunai saat pengambilan di Warung',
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

        $allowedTypes = OrderNotification::allowedTypesForContext(OrderNotification::CONTEXT_PENJUAL);

        $notifications = OrderNotification::query()
            ->with('order')
            ->where('user_id', $user->id)
            ->where('role_context', OrderNotification::CONTEXT_PENJUAL)
            ->whereIn('order_status', $allowedTypes)
            ->latest()
            ->latest('id')
            ->take(12)
            ->get();

        $unreadNotificationsCount = OrderNotification::query()
            ->where('user_id', $user->id)
            ->where('role_context', OrderNotification::CONTEXT_PENJUAL)
            ->whereIn('order_status', $allowedTypes)
            ->where('is_read', false)
            ->count();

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
            'notifications' => $notifications,
            'unreadNotificationsCount' => $unreadNotificationsCount,
        ]);
    }
}
