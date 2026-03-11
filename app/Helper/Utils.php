<?php

namespace App\Helper;


use App\Constants\Language;

final class Utils
{
    public static function checkLanguage(?string $language = null): bool
    {
        return in_array($language, [Language::VIETNAMESE->value, Language::ENGLISH->value], true);
    }



    /**
     * Kiểm tra số điện thoại có hợp lệ không
     * @param string $value
     * @return bool
     */
    public static function validPhone(string $value): bool
    {
        return preg_match('/^(?:\+84|84|0)[3|5|7|8|9][0-9]{8}$/', $value);
    }

    /**
     * Kiểm tra email có hợp lệ không
     * @param string $value
     * @return bool
     */
    public static function validEmail(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL);
    }
}
