<?php

namespace App\Models;

use App\Core\Traits\HasBigIntId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDevice extends Model
{
    use HasBigIntId;

    protected $table = 'user_devices';
    protected $fillable = [
        'user_id',
        'token',
        'device_id',
        'device_type',
        'device_name',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
