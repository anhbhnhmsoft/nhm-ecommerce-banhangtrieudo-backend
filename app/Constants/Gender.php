<?php

namespace App\Constants;

use App\Core\Traits\EnumHelper;

enum Gender: int
{
    use EnumHelper;

    case MALE = 1;
    case FEMALE = 2;
    case OTHER = 3;
}
