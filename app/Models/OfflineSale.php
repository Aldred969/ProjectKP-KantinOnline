<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfflineSale extends Model
{
    public const PAYMENT_TUNAI = 'Tunai';

    public const PAYMENT_QRIS = 'QRIS di Booth';

    public const PAYMENT_TRANSFER = 'Transfer';

    protected $fillable = [
        'sale_code',
        'booth_id',
        'product_id',
        'product_name',
        'quantity',
        'unit_price',
        'total_price',
        'payment_method',
        'customer_name',
        'notes',
        'deduct_stock',
        'sold_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
            'deduct_stock' => 'boolean',
            'sold_at' => 'datetime',
        ];
    }

    public static function allowedPaymentMethods(): array
    {
        return [
            self::PAYMENT_TUNAI,
            self::PAYMENT_QRIS,
            self::PAYMENT_TRANSFER,
        ];
    }

    public static function formatPaymentMethod(?string $method): string
    {
        return match ($method) {
            self::PAYMENT_QRIS => 'QRIS di Warung',
            default => (string) ($method ?? '-'),
        };
    }

    public function paymentMethodLabel(): string
    {
        return self::formatPaymentMethod($this->payment_method);
    }

    public function booth(): BelongsTo
    {
        return $this->belongsTo(Booth::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }
}
