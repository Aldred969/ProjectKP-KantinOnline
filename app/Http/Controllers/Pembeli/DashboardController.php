<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman akun & dashboard ringkasan pesanan milik pembeli.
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

        return view('pembeli.dashboard', [
            'user' => $user,
            'totalOrders' => $totalOrders,
            'countPesanan' => $countPesanan,
            'countDiproses' => $countDiproses,
            'countSiap' => $countSiap,
            'recentOrders' => $recentOrders,
        ]);
    }
}
