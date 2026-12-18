<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Endpoint polling interaktif untuk mengambil notifikasi pesanan terbaru
     * dan ringkasan perubahan status pada dashboard Pembeli maupun Penjual.
     */
    public function poll(Request $request): JsonResponse
    {
        $user = Auth::user();
        $requestedContext = trim((string) $request->query('context', ''));
        $context = $this->resolveAllowedContext($requestedContext);

        $allowedTypes = OrderNotification::allowedTypesForContext($context);

        $notifications = OrderNotification::query()
            ->with('order')
            ->where('user_id', $user->id)
            ->where('role_context', $context)
            ->whereIn('order_status', $allowedTypes)
            ->latest()
            ->latest('id')
            ->take(15)
            ->get();

        $unreadCount = OrderNotification::query()
            ->where('user_id', $user->id)
            ->where('role_context', $context)
            ->whereIn('order_status', $allowedTypes)
            ->where('is_read', false)
            ->count();

        // Hitung ringkasan status pesanan terkini untuk pembaruan otomatis kartu dashboard
        if ($context === OrderNotification::CONTEXT_PENJUAL && $user->booth) {
            $statusCounts = [
                'pesanan' => $user->booth->orders()->where('status', Order::STATUS_PESANAN)->count(),
                'diproses' => $user->booth->orders()->where('status', Order::STATUS_DIPROSES)->count(),
                'siap' => $user->booth->orders()->where('status', Order::STATUS_SIAP)->count(),
            ];
        } else {
            $statusCounts = [
                'pesanan' => $user->orders()->where('status', Order::STATUS_PESANAN)->count(),
                'diproses' => $user->orders()->where('status', Order::STATUS_DIPROSES)->count(),
                'siap' => $user->orders()->where('status', Order::STATUS_SIAP)->count(),
            ];
        }

        return response()->json([
            'context' => $context,
            'unread_count' => $unreadCount,
            'status_counts' => $statusCounts,
            'notifications' => $notifications->map(function (OrderNotification $item) {
                return [
                    'id' => $item->id,
                    'order_id' => $item->order_id,
                    'order_code' => $item->order?->order_code ?? '-',
                    'order_status' => $item->order_status,
                    'status_label' => $item->statusLabel(),
                    'title' => $item->title,
                    'message' => $item->message,
                    'action_url' => $item->action_url,
                    'read_url' => route('notifications.read', $item),
                    'is_read' => (bool) $item->is_read,
                    'created_at_formatted' => $item->created_at?->format('d M Y, H:i') ?? '-',
                ];
            })->values(),
        ]);
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca (dengan verifikasi kepemilikan server-side).
     */
    public function markRead(Request $request, OrderNotification $notification): JsonResponse|RedirectResponse
    {
        if ((int) $notification->user_id !== (int) Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak berhak mengubah status notifikasi milik pengguna lain.');
        }

        if (! $notification->is_read) {
            $notification->is_read = true;
            $notification->read_at = now();
            $notification->save();
        }

        if ($request->expectsJson() || $request->ajax()) {
            $unreadCount = OrderNotification::query()
                ->where('user_id', Auth::id())
                ->where('role_context', $notification->role_context)
                ->whereIn('order_status', OrderNotification::allowedTypesForContext($notification->role_context))
                ->where('is_read', false)
                ->count();

            return response()->json([
                'ok' => true,
                'id' => $notification->id,
                'unread_count' => $unreadCount,
            ]);
        }

        return redirect($notification->action_url ?: route('home'));
    }

    /**
     * Menandai seluruh notifikasi pada konteks dashboard aktif sebagai sudah dibaca.
     */
    public function markAllRead(Request $request): JsonResponse|RedirectResponse
    {
        $requestedContext = trim((string) $request->input('context', ''));
        $context = $this->resolveAllowedContext($requestedContext);

        OrderNotification::query()
            ->where('user_id', Auth::id())
            ->where('role_context', $context)
            ->whereIn('order_status', OrderNotification::allowedTypesForContext($context))
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'unread_count' => 0,
            ]);
        }

        return back()->with('success', 'Seluruh notifikasi pesanan telah ditandai sudah dibaca.');
    }

    protected function resolveAllowedContext(string $requestedContext): string
    {
        $user = Auth::user();

        if ($requestedContext === OrderNotification::CONTEXT_PENJUAL && $user->isPenjual()) {
            return OrderNotification::CONTEXT_PENJUAL;
        }

        if ($requestedContext === OrderNotification::CONTEXT_PEMBELI && $user->isPembeli()) {
            return OrderNotification::CONTEXT_PEMBELI;
        }

        return $user->isPenjual()
            ? OrderNotification::CONTEXT_PENJUAL
            : OrderNotification::CONTEXT_PEMBELI;
    }
}
