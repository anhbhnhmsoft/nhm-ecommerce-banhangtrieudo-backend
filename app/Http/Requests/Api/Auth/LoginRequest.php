<?php

namespace App\Http\Requests\Api\Auth;

use App\Rules\EmailOrPhoneRule;
use App\Rules\PasswordRule;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'username' => ['required', "string", new EmailOrPhoneRule()],
            'password' => ['required', "string", new PasswordRule()],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => __('validation.username.required'),
            'username.string' => __('validation.username.string'),
            'password.required' => __('validation.password.invalid'),
            'password.string' => __('validation.password.invalid'),
        ];
    }
}
