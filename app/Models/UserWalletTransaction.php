<?php

namespace App\Models;

use App\Core\Traits\HasBigIntId;
use Illuminate\Database\Eloquent\Model;

class UserWalletTransaction extends Model
{
    use HasBigIntId;

    protected $table = 'user_wallet_transactions';
    protected $fillable = [
        'wallet_id',
        'foreign_key',
        'type',
        'transaction_code',
        'transaction_id',
        'metadata',
        'money_amount',
        'balance_after',
        'exchange_rate_point',
        'point_amount',
        'status',
        'description',
        'expired_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'expired_at' => 'datetime',
    ];

    public function wallet()
    {
        return $this->belongsTo(UserWallet::class, 'wallet_id');
    }
}
