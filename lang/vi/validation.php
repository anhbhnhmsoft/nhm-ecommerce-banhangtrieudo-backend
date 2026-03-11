<?php

return [
    'name' => [
        'required' => 'Tên không hợp lệ.',
        'string' => 'Tên phải là chuỗi ký tự.',
        'max' => 'Tên không được vượt quá :max ký tự.',
    ],
    'username' => [
        'required' => 'Tên đăng nhập không hợp lệ.',
        'string' => 'Tên đăng nhập phải là chuỗi ký tự.',
        'email_or_phone' => 'Tên đăng nhập phải là email hoặc số điện thoại hợp lệ.',
    ],
    'email' => [
        'invalid' => 'Email không hợp lệ.',
    ],
    'phone' => [
        'invalid' => 'Số điện thoại không hợp lệ.',
    ],
    'password' => [
        'invalid' => 'Mật khẩu không hợp lệ.',
        'min' => 'Mật khẩu phải có ít nhất :min ký tự.',
        'regex' => 'Mật khẩu phải chứa ít nhất một chữ hoa, một chữ thường và một số.',
    ],
    'otp_method' => [
        'invalid' => 'Phương thức xác thực OTP không hợp lệ.',
    ],
];
