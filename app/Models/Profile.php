<?php

namespace App\Models;

use App\Constants\Gender;
use App\Core\Traits\HasBigIntId;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasBigIntId;

    protected $table = 'profiles';

    protected $fillable = [
        'user_id',
        'name',
        'address',
        'dob',
        'gender',
    ];

    protected function casts()
    {
        return [
            'dob' => 'date',
            'gender' => Gender::class,
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
