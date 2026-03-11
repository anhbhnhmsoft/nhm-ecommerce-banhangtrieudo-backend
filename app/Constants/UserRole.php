<?php

namespace App\Constants;

use App\Core\Traits\EnumHelper;

enum UserRole: int
{
    use EnumHelper;

    case ADMIN = 1;
    case CUSTOMER = 2;
    case PARTNER = 3;
}
