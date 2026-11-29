<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Withdrawal extends Model
{
    // Paket koin termurah dijual Rp67-100/koin, jadi kreator dibayar Rp50/koin (sisanya bagian platform).
    public const RUPIAH_PER_KOIN = 50;
    public const MINIMAL_KOIN = 100;

    protected $fillable = [
        'user_id',
        'amount',
        'rupiah',
        'bank_name',
        'account_number',
        'account_name',
        'status',
        'processed_by',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'rupiah' => 'integer',
            'processed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
