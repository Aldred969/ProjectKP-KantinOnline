<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Order extends Model
{
    public const STATUS_PESANAN = 'pesanan';

    public const STATUS_DIPROSES = 'diproses';

    public const STATUS_SIAP = 'siap';

    public const PAYMENT_TUNAI = 'Tunai di Booth';

    public const PAYMENT_TRANSFER = 'Transfer Manual';

    public const PAYMENT_DELIVERY = 'Delivery / Diantarkan';

    public const DELIVERY_PICKUP = 'pickup';

    public const DELIVERY_DIANTARKAN = 'delivery';

    public const DELIVERY_FEE = 1500.0;

    protected $fillable = [
        'order_code',
        'user_id',
        'booth_id',
        'delivery_fee',
        'total_price',
        'status',
        'payment_method',
        'delivery_method',
        'payment_proof',
        'notes',
        'ordered_at',
    ];

    protected function casts(): array
    {
        return [
            'delivery_fee' => 'decimal:2',
            'total_price' => 'decimal:2',
            'ordered_at' => 'datetime',
        ];
    }

    public static function allowedPaymentMethods(): array
    {
        return [
            self::PAYMENT_TUNAI,
            self::PAYMENT_TRANSFER,
            self::PAYMENT_DELIVERY,
        ];
    }

    public static function allowedDeliveryMethods(): array
    {
        return [
            self::DELIVERY_PICKUP,
            self::DELIVERY_DIANTARKAN,
        ];
    }

    /**
     * Menormalkan kombinasi metode pembayaran dan pengantaran,
     * termasuk kompatibilitas mundur jika payload lama mengirim PAYMENT_DELIVERY.
     *
     * @return array{0: string, 1: string}
     */
    public static function normalizePaymentAndDelivery(string $paymentMethod, ?string $deliveryMethod = null): array
    {
        $normalizedDelivery = in_array($deliveryMethod, self::allowedDeliveryMethods(), true)
            ? $deliveryMethod
            : self::DELIVERY_PICKUP;

        if ($paymentMethod === self::PAYMENT_DELIVERY) {
            return [self::PAYMENT_TRANSFER, self::DELIVERY_DIANTARKAN];
        }

        return [$paymentMethod, $normalizedDelivery];
    }

    /**
     * Menentukan apakah kombinasi pembayaran dan pengambilan wajib mengunggah lampiran gambar:
     * - QRIS / Transfer (Ambil di Tempat / Delivery): wajib Bukti Pembayaran / Transfer.
     * - Bayar Tunai + Delivery: wajib Foto Bukti Diri Penerima (Selfie).
     * - Bayar Tunai + Ambil di Tempat: tidak wajib mengunggah bukti.
     */
    public static function requiresProof(string $paymentMethod, string $deliveryMethod): bool
    {
        if ($paymentMethod === self::PAYMENT_TUNAI && $deliveryMethod === self::DELIVERY_PICKUP) {
            return false;
        }

        return true;
    }

    /**
     * Menentukan apakah lampiran yang diminta berupa Foto Bukti Diri (Selfie) penerima pesanan.
     */
    public static function requiresIdentitySelfie(string $paymentMethod, string $deliveryMethod): bool
    {
        return $paymentMethod === self::PAYMENT_TUNAI && $deliveryMethod === self::DELIVERY_DIANTARKAN;
    }

    public static function formatPaymentMethod(?string $method): string
    {
        return match ($method) {
            self::PAYMENT_TUNAI => 'Bayar Tunai',
            self::PAYMENT_TRANSFER => 'QRIS / Transfer',
            self::PAYMENT_DELIVERY => 'QRIS / Transfer',
            default => (string) ($method ?? '-'),
        };
    }

    public static function formatDeliveryMethod(?string $method): string
    {
        return $method === self::DELIVERY_DIANTARKAN
            ? 'Delivery / Diantarkan'
            : 'Ambil di Tempat';
    }

    public function paymentMethodLabel(): string
    {
        return self::formatPaymentMethod($this->payment_method);
    }

    public function deliveryMethodLabel(): string
    {
        return $this->isDelivery() ? 'Delivery / Diantarkan' : 'Ambil di Tempat';
    }

    public function paymentSummaryLabel(): string
    {
        return $this->paymentMethodLabel().' ('.$this->deliveryMethodLabel().')';
    }

    public static function resolveDeliveryFee(string $paymentMethod, ?Booth $booth = null, ?string $deliveryMethod = null): float
    {
        $isDelivery = $deliveryMethod === self::DELIVERY_DIANTARKAN
            || $paymentMethod === self::PAYMENT_DELIVERY;

        if (! $isDelivery) {
            return 0.0;
        }

        if ($booth !== null) {
            return $booth->deliveryFeeAmount();
        }

        return self::DELIVERY_FEE;
    }

    public function isDelivery(): bool
    {
        return $this->delivery_method === self::DELIVERY_DIANTARKAN
            || $this->payment_method === self::PAYMENT_DELIVERY
            || (float) $this->delivery_fee > 0;
    }

    public function isCashPayment(): bool
    {
        return $this->payment_method === self::PAYMENT_TUNAI;
    }

    public function usesIdentityProof(): bool
    {
        return $this->isCashPayment() && $this->isDelivery();
    }

    public function proofTitleLabel(): string
    {
        return $this->usesIdentityProof()
            ? 'Foto Bukti Diri Penerima (Selfie)'
            : 'Bukti Pembayaran / Transfer';
    }

    public function productsSubtotal(): float
    {
        return max(0.0, (float) $this->total_price - (float) $this->delivery_fee);
    }

    public function paymentProofUrl(): ?string
    {
        if (! $this->payment_proof) {
            return null;
        }

        $normalizedPath = ltrim(str_replace('\\', '/', $this->payment_proof), '/');

        if (! Storage::disk('public')->exists($normalizedPath)) {
            return null;
        }

        return route('media.show', ['path' => $normalizedPath]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function booth(): BelongsTo
    {
        return $this->belongsTo(Booth::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(OrderNotification::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PESANAN => 'Pesanan',
            self::STATUS_DIPROSES => 'Diproses',
            self::STATUS_SIAP => 'Siap',
            default => ucfirst((string) $this->status),
        };
    }

    public function nextAllowedStatus(): ?string
    {
        return match ($this->status) {
            self::STATUS_PESANAN => self::STATUS_DIPROSES,
            self::STATUS_DIPROSES => self::STATUS_SIAP,
            default => null,
        };
    }

    public function canTransitionTo(string $newStatus): bool
    {
        return $this->nextAllowedStatus() === $newStatus;
    }

    public function isCompletedForRating(): bool
    {
        return $this->status === self::STATUS_SIAP;
    }
}
