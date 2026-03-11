<?php

namespace App\Rules;

use App\Helper\Utils;
use Illuminate\Contracts\Validation\ValidationRule;
use Closure;

class PhoneRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $isPhone = Utils::validPhone($value);

        if (!$isPhone) {
            $fail(__('validation.phone.invalid'));
        }
    }
}
