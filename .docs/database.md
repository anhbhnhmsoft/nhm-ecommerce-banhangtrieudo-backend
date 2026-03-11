# Database của dự án

    - Sử dụng: Postgres 16

# các bảng mặc định của laravel

- sessions
- cache
- cache_locks
- jobs
- job_batches
- failed_jobs
- personal_access_tokens
- notifications

# Bảng chi tiết

## configs
```
    # note
    - Bảng configs lưu trữ thông tin cấu hình hệ thống.

    # cấu trúc
    - id (unsigned bigint auto increment)
    - key (varchar(255) , unique) -- khóa cấu hình
    - type (unsigned smallint) -- kiểu cấu hình (trong enum ConfigType)
    - value (text) -- giá trị cấu hình
    
    - timestamps
```

## files
```
    # note
    - Bảng files lưu trữ thông tin các tệp tin được quản lý bởi hệ thống.

    # cấu trúc
    - id (unsigned bigint auto increment)
    - name (varchar(255)) -- tên tệp tin
    - real_name (varchar(255)) -- tên tệp tin gốc
    - path (varchar(255)) -- đường dẫn tệp tin
    - disk (unsigned smallint) -- đĩa lưu trữ (trong enum FileDisk)
    - size (unsigned bigint) -- kích thước tệp tin (byte)
    - type (unsigned smallint) -- loại tệp tin (trong enum FileType)
    - fileable (morphs) -- polymorphic quan hệ với các module khác (ví dụ: user, product, ...)
    - created_at (timestamp) - Thời gian tạo
    - updated_at (timestamp) - Thời gian cập nhật

    # index
    - index (disk) -- index cho đĩa lưu trữ
    - index(fileable_type, fileable_id) -- index cho polymorphic relation
    - index (type) -- index cho loại tệp tin
```

## users
```
    # note
    -  Quản lý tài khoản, vai trò, phân quyền

    # cấu trúc
    - id (unsigned bigint auto increment)
    - email (varchar(255) unique) - Email, phải là duy nhất
    - phone (varchar(255) unique) - Số điện thoại, phải là duy nhất
    - verify_phone_at (timestamp, nullable) - Thời gian xác thực số điện thoại
    - verify_email_at (timestamp, nullable) - Thời gian xác thực email
    - password (varchar(255)) - Mật khẩu, phải được mã hóa
    - role (unsigned tinyint) - Vai trò, lưu trữ trong UserRole
    - is_active (boolean default true) - Trạng thái hoạt động
    - language (unsigned tinyint) - Ngôn ngữ, lưu trữ trong Language
    - created_at (timestamp) - Thời gian tạo
    - updated_at (timestamp) - Thời gian cập nhật
    
    # index 
    - index(role)
```

## user_devices
```
    # note
    - Bảng user_devices lưu trữ thông tin các thiết bị của người dùng.

    # cấu trúc
    - id (unsigned bigint auto increment)   
    - user_id (bigint, foreign key to users.id) -- id người dùng
    - token (varchar(255)) -- token của thiết bị
    - device_id (varchar(255)) -- id thiết bị
    - device_type (varchar(255), nullable) -- loại thiết bị
    - device_name (varchar(255), nullable) -- tên thiết bị

    - timestamps

    # index
    - unique(device_id, user_id) -- token và device_id phải là duy nhất
```

## user_otp
```
    # note
    - Bảng user_otp lưu trữ thông tin OTP (mã xác thực) của người dùng.

    # cấu trúc
    - id (unsigned bigint auto increment)
    - send_to (varchar(255)) - OTP cho SĐT hoặc Email, phải là duy nhất
    - otp_hash (varchar(255)) - Mã OTP đã được mã hóa
    - type_send (unsigned smallint) - Xác định xem OTP có phải là OTP cho SĐT hay Email (trong enum UserOtpTypeSend)
    - type (unsigned smallint) - Loại OTP (trong enum UserOtpType)
    - attempts (unsigned tinyint, default 0) -- số lần thử lại     
    - expired_at (timestamp) -- thời gian hết hạn
    - verified_at (timestamp, nullable) -- thời gian xác thực
    - last_sent_at (timestamp, nullable) -- thời gian gửi OTP cuối cùng
    - send_count (unsigned tinyint, default 1) -- số lần gửi OTP
    - ip_address (varchar, nullable) -- địa chỉ IP
    - timestamps
    
    # index
    - unique(send_to, type_send)
```

## profiles
```
    # note
    - Quản lý thông tin khách hàng (quan hệ 1-1 với bảng users)
    
    # cấu trúc
    - id (unsigned bigint auto increment)
    - user_id (unsigned bigint) - Liên kết với bảng users
    - name (varchar(255)) - Tên khách hàng
    - address (varchar(255)) - Địa chỉ
    - dob (date, nullable) - Ngày sinh
    - gender (unsigned tinyint) - Giới tính (trong enum Gender)
    
    - created_at (timestamp) - Thời gian tạo
    - updated_at (timestamp) - Thời gian cập nhật
    
```

## user_wallets
```
    # note
    - Bảng wallets lưu trữ thông tin ví tiền của người dùng.

    # cấu trúc
    - id
    - user_id (unsigned bigint, foreign key to users.id) -- id người dùng
    - balance (decimal(15,2), default 0) -- số dư ví tiền -> là tiền riêng của hệ thống
    - frozen_balance (decimal(15,2), default 0) -- số dư đóng băng -> là tiền bị tạm khóa khi người dùng rút tiền (hoặc khi có giao dịch khác bổ sung sau này)
    - is_active (boolean, default true) -- trạng thái hoạt động của ví tiền
    
    - timestamps
```


## user_wallet_transactions
```
    # note
    - Bảng user_wallet_transactions lưu trữ thông tin giao dịch ví tiền của người dùng (như nạp tiền, rút tiền, chuyển tiền, affiliate).

    # cấu trúc
    - id 
    - wallet_id (unsigned bigint, foreign key to user_wallets.id) -- id ví tiền
    - foreign_key (unsigned bigint, nullable) -- khóa ngoại liên kết với bảng khác (ví dụ: order_id, payment_id)
    - type (unsigned smallint) -- loại giao dịch (trong enum TransactionType)
    - transaction_code (varchar(255)) -- mã giao dịch
    - transaction_id (varchar(255), nullable) -- id giao dịch bên thứ 3
    - metadata (jsonb, nullable) -- Dữ liệu bổ sung liên quan đến giao dịch, có thể là thông tin bổ sung từ hệ thống thanh toán

    - money_amount (decimal(15,2), nullable) -- số tiền thực tế (số tiền người dùng nạp, rút)
    - balance_after (decimal(15,2), nullable) -- số dư ví sau giao dịch (số tiền point sau khi giao dịch)
    - exchange_rate_point (decimal(15,2), nullable) -- tỷ giá đổi tiền (số tiền point đổi thành 1 unit tiền)
    - point_amount (decimal(15,2), nullable) -- số tiền point (số tiền point sau khi đổi tiền)

    - status (unsigned smallint) -- trạng thái giao dịch (trong enum TransactionStatus)
    - description (varchar, nullable) -- mô tả giao dịch
    - expired_at (timestamp, nullable) -- thời gian hết hạn (nếu có)
    - timestamps

    # index
    - index(wallet_id) -- index cho wallet_id
    - index(transaction_id) -- index cho transaction_id
    - index(type, foreign_key) 
```





    
