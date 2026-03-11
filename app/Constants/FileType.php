<?php

namespace App\Constants;

use App\Core\Traits\EnumHelper;

enum FileType: int
{
    use EnumHelper;

    case USER_AVATAR = 1;
}
