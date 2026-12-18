<?php

namespace App\Models;

use App\Notifications\ResetPasswordNotification;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_PENJUAL = 'penjual';

    public const ROLE_PEMBELI = 'pembeli';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (User $user): void {
            $user->syncRoleProfile();
        });
    }

    /**
     * Menyinkronkan data pengguna ke tabel relasi role terpisah (admins, penjuals, pembelis).
     */
    public function syncRoleProfile(): void
    {
        if ($this->isAdmin()) {
            Admin::updateOrCreate(
                ['user_id' => $this->id],
                [
                    'position' => 'Kepala Koperasi UMKM',
                    'phone' => $this->phone,
                    'address' => $this->address,
                ]
            );
        } elseif ($this->isPenjual()) {
            Penjual::updateOrCreate(
                ['user_id' => $this->id],
                [
                    'owner_name' => $this->name,
                    'phone' => $this->phone,
                    'address' => $this->address,
                    'status' => 'aktif',
                ]
            );
        } elseif ($this->isPembeli()) {
            Pembeli::updateOrCreate(
                ['user_id' => $this->id],
                [
                    'full_name' => $this->name,
                    'phone' => $this->phone,
                    'address' => $this->address,
                ]
            );
        }
    }

    public function adminProfile(): HasOne
    {
        return $this->hasOne(Admin::class);
    }

    public function penjualProfile(): HasOne
    {
        return $this->hasOne(Penjual::class);
    }

    public function pembeliProfile(): HasOne
    {
        return $this->hasOne(Pembeli::class);
    }

    public function booth(): HasOne
    {
        return $this->hasOne(Booth::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderNotifications(): HasMany
    {
        return $this->hasMany(OrderNotification::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPenjual(): bool
    {
        return $this->role === self::ROLE_PENJUAL;
    }

    public function isPembeli(): bool
    {
        return $this->role === self::ROLE_PEMBELI;
    }

    /**
     * Mengirim notifikasi reset kata sandi dalam Bahasa Indonesia.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
