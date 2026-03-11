<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserOtp extends Model
{

    protected $table = 'user_otp';

    protected $fillable = [
        'send_to',
        'otp_hash',
        'type_send',
        'type',
        'attempts',
        'expired_at',
        'verified_at',
        'last_sent_at',
        'send_count',
        'ip_address',
    ];

    protected $casts = [
        'expired_at' => 'datetime',
        'verified_at' => 'datetime',
        'last_sent_at' => 'datetime',
    ];
}
