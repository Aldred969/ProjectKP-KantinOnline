<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use App\Models\Order;
use App\Models\OrderNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar pesanan masuk khusus untuk booth milik penjual yang sedang login.
     */
    public function index(Request $request): View
    {
        $booth = $this->getOwnedBooth();
        $statusFilter = trim((string) $request->query('status', ''));

        $ordersQuery = Order::query()
            ->with(['user', 'details.product'])
            ->where('booth_id', $booth->id);

        if (in_array($statusFilter, [Order::STATUS_PESANAN, Order::STATUS_DIPROSES, Order::STATUS_SIAP], true)) {
            $ordersQuery->where('status', $statusFilter);
        }

        $orders = $ordersQuery
            ->latest('ordered_at')
            ->paginate(10)
            ->withQueryString();

        return view('penjual.orders.index', [
            'booth' => $booth,
            'orders' => $orders,
            'statusFilter' => $statusFilter,
        ]);
    }

    /**
     * Menampilkan detail pesanan masuk (dengan pemeriksaan kepemilikan booth di sisi server).
     */
    public function show(Order $order): View
    {
        $booth = $this->getOwnedBooth();
        $this->authorizeOrderOwnership($order, $booth);

        $order->load(['user', 'details.product', 'ratings.user']);

        return view('penjual.orders.show', [
            'booth' => $booth,
            'order' => $order,
        ]);
    }

    /**
     * Memperbarui status pesanan secara berurutan: Pesanan -> Diproses -> Siap.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $booth = $this->getOwnedBooth();
        $this->authorizeOrderOwnership($order, $booth);

        $validated = $request->validate([
            'status' => ['required', 'in:pesanan,diproses,siap'],
        ], [
            'status.required' => 'Status baru pesanan wajib dipilih.',
            'status.in' => 'Nilai status pesanan tidak dikenali oleh sistem.',
        ]);

        $newStatus = $validated['status'];

        if (! $order->canTransitionTo($newStatus)) {
            return back()->with(
                'error',
                'Perubahan status ditolak. Status pesanan harus diperbarui secara berurutan dari Pesanan ke Diproses, lalu ke Siap (Status saat ini: '.$order->statusLabel().').'
            );
        }

        $order->status = $newStatus;
        $order->save();

        // Kirim notifikasi perubahan status secara interaktif ke dashboard Pembeli & Penjual
        OrderNotification::notifyOrderStatusChanged($order);

        return back()->with(
            'success',
            'Status pesanan '.$order->order_code.' berhasil diperbarui menjadi "'.$order->statusLabel().'".'
        );
    }

    /**
     * Memastikan pesanan benar-benar ditujukan untuk booth milik penjual yang sedang login.
     */
    protected function authorizeOrderOwnership(Order $order, Booth $booth): void
    {
        if ((int) $order->booth_id !== (int) $booth->id) {
            abort(403, 'Akses ditolak. Anda tidak berhak melihat atau mengubah pesanan milik warung penjual lain.');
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
