<?php

namespace App\Constants;

use App\Core\Traits\EnumHelper;

enum Language: string
{
    use EnumHelper;

    case ENGLISH = 'en';
    case VIETNAMESE = 'vi';

}
