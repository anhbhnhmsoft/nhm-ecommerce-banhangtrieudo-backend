<?php

namespace App\Models;

use App\Constants\FileDisk;
use App\Constants\FileType;
use App\Core\Traits\HasBigIntId;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasBigIntId;

    protected $table = 'files';

    protected $fillable = [
        'name',
        'real_name',
        'path',
        'disk',
        'size',
        'type',
        'fileable_id',
        'fileable_type',
    ];

    protected function casts()
    {
        return [
            'type' => FileType::class,
            'disk' => FileDisk::class,
        ];
    }

    public function fileable()
    {
        return $this->morphTo();
    }
}
