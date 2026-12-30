<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class OrderNotification extends Model
{
    public const CONTEXT_PEMBELI = 'pembeli';

    public const CONTEXT_PENJUAL = 'penjual';

    public const TYPE_RATING = 'rating';

    protected $fillable = [
        'user_id',
        'order_id',
        'role_context',
        'order_status',
        'title',
        'message',
        'action_url',
        'is_read',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Daftar tipe notifikasi yang diizinkan untuk tiap peran:
     * - Penjual: hanya pesanan masuk ('pesanan') dan pemberian rating ('rating').
     * - Pembeli: notifikasi proses pesanan ('pesanan', 'diproses', 'siap').
     *
     * @return array<int, string>
     */
    public static function allowedTypesForContext(string $context): array
    {
        if ($context === self::CONTEXT_PENJUAL) {
            return [
                Order::STATUS_PESANAN,
                self::TYPE_RATING,
            ];
        }

        return [
            Order::STATUS_PESANAN,
            Order::STATUS_DIPROSES,
            Order::STATUS_SIAP,
        ];
    }

    /**
     * Mengambil daftar notifikasi terbaru yang relevan untuk pengguna sesuai peran.
     *
     * @return Collection<int, OrderNotification>
     */
    public static function recentForUser(User $user, string $context, int $limit = 15): Collection
    {
        return self::query()
            ->with('order')
            ->where('user_id', $user->id)
            ->where('role_context', $context)
            ->whereIn('order_status', self::allowedTypesForContext($context))
            ->latest()
            ->latest('id')
            ->take($limit)
            ->get();
    }

    /**
     * Menghitung jumlah notifikasi yang belum dibaca untuk pengguna sesuai peran.
     */
    public static function unreadCountForUser(User $user, string $context): int
    {
        return self::query()
            ->where('user_id', $user->id)
            ->where('role_context', $context)
            ->whereIn('order_status', self::allowedTypesForContext($context))
            ->where('is_read', false)
            ->count();
    }

    public function statusLabel(): string
    {
        return match ($this->order_status) {
            Order::STATUS_PESANAN => $this->role_context === self::CONTEXT_PENJUAL ? 'Pesanan Masuk' : 'Pesanan Baru',
            Order::STATUS_DIPROSES => 'Diproses',
            Order::STATUS_SIAP => 'Siap',
            self::TYPE_RATING => 'Rating & Ulasan',
            default => ucfirst((string) $this->order_status),
        };
    }

    /**
     * Membuat notifikasi saat pesanan baru dibuat oleh Pembeli:
     * - Penjual menerima notifikasi Pesanan Masuk.
     * - Pembeli menerima notifikasi awal proses pesanan (Pesanan Baru).
     */
    public static function notifyOrderCreated(Order $order): void
    {
        $order->loadMissing(['user', 'booth', 'details']);

        $totalQty = (int) $order->details->sum('quantity');
        $formattedTotal = 'Rp '.number_format((float) $order->total_price, 0, ',', '.');
        $buyerName = $order->user?->name ?? 'Pembeli';
        $boothName = $order->booth?->name ?? 'Warung UMKM';

        // 1. Notifikasi Pesanan Masuk untuk Penjual
        if ($order->booth && $order->booth->user_id) {
            $verificationHint = $order->usesIdentityProof()
                ? 'Segera periksa foto bukti diri penerima (selfie) dan proses pesanan untuk pengantaran tunai.'
                : ($order->isCashPayment()
                    ? 'Pembayaran dilakukan tunai langsung di warung saat pesanan diambil.'
                    : 'Segera periksa bukti pembayaran dan proses pesanan.');

            self::create([
                'user_id' => $order->booth->user_id,
                'order_id' => $order->id,
                'role_context' => self::CONTEXT_PENJUAL,
                'order_status' => Order::STATUS_PESANAN,
                'title' => 'Pesanan Masuk: '.$order->order_code,
                'message' => $buyerName.' memesan '.$totalQty.' item ('.$formattedTotal.') via '.$order->paymentSummaryLabel().'. '.$verificationHint,
                'action_url' => route('penjual.orders.show', $order),
                'is_read' => false,
            ]);
        }

        // 2. Notifikasi Proses Pesanan (Tahap 1: Pesanan Baru) untuk Pembeli
        if ($order->user_id) {
            self::create([
                'user_id' => $order->user_id,
                'order_id' => $order->id,
                'role_context' => self::CONTEXT_PEMBELI,
                'order_status' => Order::STATUS_PESANAN,
                'title' => 'Pesanan Dibuat: '.$order->order_code,
                'message' => 'Pesanan Anda di '.$boothName.' ('.$totalQty.' item, '.$formattedTotal.') berhasil dikirim dan menunggu diproses penjual.',
                'action_url' => route('pembeli.orders.show', $order),
                'is_read' => false,
            ]);
        }
    }

    /**
     * Membuat notifikasi proses pesanan saat Penjual memperbarui status (Diproses / Siap).
     * Notifikasi proses perubahan status hanya dikirim kepada Pembeli.
     */
    public static function notifyOrderStatusChanged(Order $order): void
    {
        $order->loadMissing(['user', 'booth']);

        $boothName = $order->booth?->name ?? 'Warung UMKM';

        if ($order->status === Order::STATUS_DIPROSES) {
            $buyerTitle = 'Pesanan Sedang Diproses: '.$order->order_code;
            $buyerMessage = $boothName.' sedang menyiapkan pesanan Anda. Mohon tunggu hingga status berubah menjadi Siap.';
        } else {
            $buyerTitle = 'Pesanan Sudah Siap: '.$order->order_code;
            $buyerMessage = $order->isDelivery()
                ? 'Pesanan Anda siap diantarkan oleh penjual. Setelah diterima, Anda dapat memberikan rating dan ulasan.'
                : 'Pesanan Anda sudah siap diambil di '.$boothName.'. Setelah selesai, Anda dapat memberikan rating dan ulasan.';
        }

        // 1. Kirim notifikasi proses terbaru ke Pembeli
        if ($order->user_id) {
            self::create([
                'user_id' => $order->user_id,
                'order_id' => $order->id,
                'role_context' => self::CONTEXT_PEMBELI,
                'order_status' => $order->status,
                'title' => $buyerTitle,
                'message' => $buyerMessage,
                'action_url' => route('pembeli.orders.show', $order),
                'is_read' => false,
            ]);
        }

        // 2. Tandai notifikasi "Pesanan Masuk" penjual untuk pesanan ini sebagai sudah dibaca (tanpa membuat notifikasi proses baru untuk penjual)
        if ($order->booth && $order->booth->user_id) {
            self::where('user_id', $order->booth->user_id)
                ->where('order_id', $order->id)
                ->where('role_context', self::CONTEXT_PENJUAL)
                ->where('order_status', Order::STATUS_PESANAN)
                ->where('is_read', false)
                ->update([
                    'is_read' => true,
                    'read_at' => now(),
                ]);
        }
    }

    /**
     * Membuat notifikasi pemberian rating & ulasan baru khusus untuk Penjual pemilik warung.
     */
    public static function notifyRatingReceived(Rating $rating): void
    {
        $rating->loadMissing(['order.booth', 'product', 'user']);

        $order = $rating->order;
        $booth = $order?->booth;

        if (! $order || ! $booth || ! $booth->user_id) {
            return;
        }

        $buyerName = $rating->user?->name ?? 'Pembeli';
        $productName = $rating->product?->name ?? 'Produk Warung';
        $commentText = $rating->comment
            ? ' Ulasan: "'.Str::limit($rating->comment, 120).'"'
            : ' Pembeli memberikan penilaian bintang tanpa komentar tertulis.';

        self::create([
            'user_id' => $booth->user_id,
            'order_id' => $order->id,
            'role_context' => self::CONTEXT_PENJUAL,
            'order_status' => self::TYPE_RATING,
            'title' => 'Rating Baru ('.$rating->stars.'/5 Bintang): '.$productName,
            'message' => $buyerName.' memberikan rating '.$rating->stars.' bintang pada pesanan '.$order->order_code.'.'.$commentText,
            'action_url' => route('penjual.orders.show', $order),
            'is_read' => false,
        ]);
    }
}
