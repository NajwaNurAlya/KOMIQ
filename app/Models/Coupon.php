<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $table = 'coupon';

    protected $fillable = [
        'code',
        'description',
        'discount',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'discount' => 'decimal:2',
            'expires_at' => 'datetime',
        ];
    }

    public function isValid(): bool
    {
        return !$this->expires_at || $this->expires_at->isFuture();
    }

    public static function fetchCouponValid(): \Illuminate\Database\Eloquent\Collection
    {
        return self::where(function ($query) {
            $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
        })->get();
    }
}
