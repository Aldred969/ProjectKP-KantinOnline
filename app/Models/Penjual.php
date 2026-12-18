<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penjual extends Model
{
    protected $fillable = [
        'user_id',
        'owner_name',
        'phone',
        'address',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function booth(): HasOne
    {
        return $this->hasOne(Booth::class, 'user_id', 'user_id');
    }
}
