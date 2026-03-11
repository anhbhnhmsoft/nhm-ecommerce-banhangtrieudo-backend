<?php

namespace App\Helper;

use Illuminate\Support\Facades\Storage;

final class FileHelper
{
    public static function getPublicUrl(string $path): string
    {
        return Storage::disk('public')->url($path);
    }
}
