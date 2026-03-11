<?php

namespace App\Models;

use App\Constants\FileDisk;
use App\Constants\FileType;
use App\Constants\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $table = 'users';

    protected $fillable = [
        'email',
        'phone',
        'verify_phone_at',
        'verify_email_at',
        'password',
        'role',
        'is_active',
    ];


    protected $hidden = [
        'password',
    ];


    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'verify_phone_at' => 'datetime',
            'verify_email_at' => 'datetime',
            'role' => UserRole::class,
        ];
    }

    public function devices()
    {
        return $this->hasMany(UserDevice::class);
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function avatar()
    {
        return $this->morphOne(File::class, 'fileable')
            ->where('disk', FileDisk::PUBLIC)
            ->where('type', FileType::USER_AVATAR);
    }

    public function wallet()
    {
        return $this->hasOne(UserWallet::class);
    }
}
