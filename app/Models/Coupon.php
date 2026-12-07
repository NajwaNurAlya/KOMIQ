<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    protected $table = 'coupon';

    protected $fillable = [
        'code',
        'description',
        'discount',
        'max_uses',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'discount' => 'decimal:2',
            'max_uses' => 'integer',
            'expires_at' => 'datetime',
        ];
    }

    public function isValid(): bool
    {
        return !$this->expires_at || $this->expires_at->isFuture();
    }

    public function pemakaian(): HasMany
    {
        return $this->hasMany(CoinTransaction::class)->where('status', CoinTransaction::STATUS_SUCCESS);
    }

    public function sudahDipakaiOleh(User $user): bool
    {
        return $this->pemakaian()->where('user_id', $user->id)->exists();
    }

    public function kuotaHabis(): bool
    {
        return $this->max_uses !== null && $this->pemakaian()->count() >= $this->max_uses;
    }

    public static function fetchCouponValid(): \Illuminate\Database\Eloquent\Collection
    {
        return self::where(function ($query) {
            $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
        })->get();
    }
}
