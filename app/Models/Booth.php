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
        'bank_account',
        'qris_image',
        'is_open',
    ];

    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
