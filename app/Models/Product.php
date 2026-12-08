<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'booth_id',
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'photo',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function booth(): BelongsTo
    {
        return $this->belongsTo(Booth::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    public function offlineSales(): HasMany
    {
        return $this->hasMany(OfflineSale::class);
    }

    /**
     * Scope untuk memuat rata-rata rating dan jumlah penilaian secara otomatis.
     */
    public function scopeWithRatingStats(Builder $query): Builder
    {
        return $query
            ->withAvg('ratings', 'stars')
            ->withCount('ratings');
    }

    public function canBeOrdered(): bool
    {
        return ! $this->trashed()
            && $this->is_available
            && $this->stock > 0
            && $this->booth !== null
            && $this->booth->is_open;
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
}
