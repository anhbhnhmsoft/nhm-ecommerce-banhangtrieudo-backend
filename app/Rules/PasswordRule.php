<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rules\Password;

class PasswordRule implements ValidationRule
{

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // 1️⃣ Kiểm tra trống
        if (empty($value) || trim($value) === '') {
            $fail(__('validation.password.invalid'));
            return;
        }

        if (strlen($value) < 8) {
            $fail(__('validation.password.min'));
        }
        // Kiểm tra thủ công nếu bạn muốn tùy chỉnh sâu hơn
        if (!preg_match('/[a-z]/', $value) ||
            !preg_match('/[A-Z]/', $value) ||
            !preg_match('/[0-9]/', $value)) {
            $fail(__('validation.password.regex'));
        }
    }
}
