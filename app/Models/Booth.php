<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Booth extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'photo',
        'location',
        'phone',
        'payment_info',
        'delivery_fee',
        'allow_cash_on_site',
        'bank_account',
        'qris_image',
        'is_open',
    ];

    protected function casts(): array
    {
        return [
            'delivery_fee' => 'decimal:2',
            'allow_cash_on_site' => 'boolean',
            'is_open' => 'boolean',
        ];
    }

    public function deliveryFeeAmount(): float
    {
        return max(0.0, (float) ($this->delivery_fee ?? Order::DELIVERY_FEE));
    }

    public function allowsCashOnSite(): bool
    {
        return $this->allow_cash_on_site === null ? true : (bool) $this->allow_cash_on_site;
    }

    /**
     * Daftar metode pembayaran yang diizinkan pada warung ini.
     *
     * @return array<int, string>
     */
    public function allowedPaymentMethods(): array
    {
        $methods = [
            Order::PAYMENT_TRANSFER,
            Order::PAYMENT_DELIVERY,
        ];

        if ($this->allowsCashOnSite()) {
            $methods[] = Order::PAYMENT_TUNAI;
        }

        return $methods;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function penjualProfile(): BelongsTo
    {
        return $this->belongsTo(Penjual::class, 'user_id', 'user_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function offlineSales(): HasMany
    {
        return $this->hasMany(OfflineSale::class);
    }

    public function photoUrl(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        $normalizedPath = ltrim(str_replace('\\', '/', $this->photo), '/');

        if (! Storage::disk('public')->exists($normalizedPath)) {
            return null;
        }

        return route('media.show', ['path' => $normalizedPath]);
    }

    public function qrisImageUrl(): ?string
    {
        if (! $this->qris_image) {
            return null;
        }

        $normalizedPath = ltrim(str_replace('\\', '/', $this->qris_image), '/');

        if (! Storage::disk('public')->exists($normalizedPath)) {
            return null;
        }

        return route('media.show', ['path' => $normalizedPath]);
    }
}
