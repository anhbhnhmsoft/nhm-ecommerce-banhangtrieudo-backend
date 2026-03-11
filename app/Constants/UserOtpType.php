<?php

namespace App\Constants;


use App\Core\Traits\EnumHelper;

enum UserOtpType: int
{
    use EnumHelper;

    // Xác thực lại số điện thoại khi đăng ký
    case REGISTER = 1;

    // Xác thực lại số điện thoại khi quên mật khẩu
    case FORGOT_PASSWORD = 2;

}
