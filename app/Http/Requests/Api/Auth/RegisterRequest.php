<?php

namespace App\Http\Requests\Api\Auth;

use App\Rules\EmailRule;
use App\Rules\PasswordRule;
use App\Rules\PhoneRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'name' => ['required', "string", "max:255"],
            'email' => ['required', "string", new EmailRule()],
            'phone' => ['required', "string", new PhoneRule()],
            'password' => ['required', "string", new PasswordRule()],
            'otp_method' => ['required', "string", 'in:email,phone'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('validation.name.required'),
            'name.string' => __('validation.name.string'),
            'name.max' => __('validation.name.max', ['max' => 255]),
            'email.required' => __('validation.email.invalid'),
            'email.string' => __('validation.email.invalid'),
            'phone.required' => __('validation.phone.invalid'),
            'phone.string' => __('validation.phone.invalid'),
            'password.required' => __('validation.password.invalid'),
            'password.string' => __('validation.password.invalid'),
            'otp_method.required' => __('validation.otp_method.invalid'),
            'otp_method.string' => __('validation.otp_method.invalid'),
            'otp_method.in' => __('validation.otp_method.invalid'),
        ];
    }
}
