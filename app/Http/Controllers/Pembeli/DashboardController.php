<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman akun & dashboard ringkasan pesanan milik pembeli beserta notifikasi status interaktif.
     */
    public function index(): View
    {
        $user = Auth::user();

        $totalOrders = $user->orders()->count();
        $countPesanan = $user->orders()->where('status', Order::STATUS_PESANAN)->count();
        $countDiproses = $user->orders()->where('status', Order::STATUS_DIPROSES)->count();
        $countSiap = $user->orders()->where('status', Order::STATUS_SIAP)->count();

        $recentOrders = $user->orders()
            ->with(['booth', 'details.product', 'ratings'])
            ->latest('ordered_at')
            ->take(12)
            ->get();

        $allowedTypes = OrderNotification::allowedTypesForContext(OrderNotification::CONTEXT_PEMBELI);

        $notifications = OrderNotification::query()
            ->with('order')
            ->where('user_id', $user->id)
            ->where('role_context', OrderNotification::CONTEXT_PEMBELI)
            ->whereIn('order_status', $allowedTypes)
            ->latest()
            ->latest('id')
            ->take(12)
            ->get();

        $unreadNotificationsCount = OrderNotification::query()
            ->where('user_id', $user->id)
            ->where('role_context', OrderNotification::CONTEXT_PEMBELI)
            ->whereIn('order_status', $allowedTypes)
            ->where('is_read', false)
            ->count();

        return view('pembeli.dashboard', [
            'user' => $user,
            'totalOrders' => $totalOrders,
            'countPesanan' => $countPesanan,
            'countDiproses' => $countDiproses,
            'countSiap' => $countSiap,
            'recentOrders' => $recentOrders,
            'notifications' => $notifications,
            'unreadNotificationsCount' => $unreadNotificationsCount,
        ]);
    }
}
