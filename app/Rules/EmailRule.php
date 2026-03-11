<?php

namespace App\Rules;

use App\Helper\Utils;
use Illuminate\Contracts\Validation\ValidationRule;
use Closure;

class EmailRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $isEmail = Utils::validEmail($value);

        if (!$isEmail) {
            $fail(__('validation.email.invalid'));
        }
    }
}
