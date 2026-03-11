<?php

namespace App\Models;

use App\Core\Traits\HasBigIntId;
use Illuminate\Database\Eloquent\Model;

class UserWallet extends Model
{
    use HasBigIntId;
    protected $table = 'user_wallets';

    protected $fillable = [
        'user_id',
        'balance',
        'frozen_balance',
        'is_active',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactions()
    {
        return $this->hasMany(UserWalletTransaction::class, 'wallet_id');
    }
}
