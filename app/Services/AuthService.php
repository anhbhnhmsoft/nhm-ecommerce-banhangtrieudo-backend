<?php

namespace App\Services;

use App\Constants\Gender;
use App\Constants\IdentifierUserName;
use App\Constants\UserRole;
use App\Core\Services\BaseService;
use App\Core\Services\ServiceException;
use App\Core\Services\ServiceReturn;
use App\Helper\Utils;
use App\Models\User;
use App\Repositories\UserDeviceRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

class AuthService extends BaseService
{
    public function __construct(
        protected UserRepository       $userRepository,
        protected UserDeviceRepository $userDeviceRepository,
    )
    {
    }

    /**
     * Đăng nhập tài khoản
     * @param string $username
     * @param string $password
     * @return ServiceReturn
     * @throws \Throwable
     */
    public function handleLogin(
        string $username,
        string $password,
    ): ServiceReturn
    {
        return $this->execute(
            callback: function () use ($username, $password) {
                $typeUserName = $this->identifyUsername($username);
                if ($typeUserName === IdentifierUserName::EMAIL) {
                    $user = $this->userRepository->findByEmail($username);
                    if (!$user) {
                        throw new ServiceException(message: __('auth.error.invalid_login'));
                    }
                    if ($user->email_verified_at === null) {
                        return [
                            'case' => 'need_verify'
                        ];
                    }
                } else {
                    $user = $this->userRepository->findByPhone($username);
                    if (!$user) {
                        throw new ServiceException(message: __('auth.error.invalid_login'));
                    }
                    if ($user->phone_verified_at === null) {
                        return [
                            'case' => 'need_verify'
                        ];
                    }
                }

                // Kiểm tra password
                if (!Hash::check($password, $user->password)) {
                    throw new ServiceException(message: __('auth.error.invalid_login'));
                }
                // Kiểm tra user có bị khóa không
                if (!$user->is_active) {
                    throw new ServiceException(message: __('auth.error.account_is_disabled'));
                }
                // Admin ko được đăng nhập vào hệ thống
                if ($user->role === UserRole::ADMIN) {
                    throw new ServiceException(message: __('common_error.unauthorized'));
                }
                // Xóa token cũ, các thiết bị khác sẽ bị đăng xuất
                $this->logoutAllDevices($user);

                // Tải thông tin hồ sơ và địa chỉ mặc định của người dùng
                $user->load(['profile', 'avatar']);

                // Tạo token đăng nhập
                $token = $this->createTokenAuth($user);

                return [
                    'token' => $token,
                    'user' => $user,
                ];
            },
            useTransaction: true
        );
    }

    /**
     * Đăng ký tài khoản
     * @param array $data - Dựa vào RegisterRequest
     * @return ServiceReturn
     * @throws \Throwable
     */
    public function handleRegister(array $data): ServiceReturn
    {
        return $this->execute(
            callback: function () use ($data) {
                $user = $this->userRepository->getAccountByEmailOrPhone($data['email'], $data['phone']);
                if ($user) {
                    // Trường hợp tài khoản này đã được xác thực
                    if ($user->verify_email_at !== null || $user->verify_phone_at !== null) {
                        throw new ServiceException(message: __('auth.error.account_already_exists'));
                    }else{
                        // Trường hợp email hoặc số điện thoại chưa được xác thực

                    }
                }
                // Tạo user mới
                $user = $this->userRepository->create([
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'password' => Hash::make($data['password']),
                    'role' => UserRole::CUSTOMER, // Mặc định đăng ký là khách hàng
                    'is_active' => true,
                ]);
                // Tạo hồ sơ mới
                $user->profile()->create([
                    'name' => $data['name'],
                    'gender' => Gender::OTHER,
                    'dob' => null,
                ]);
                // Tạo ví mới
                $user->wallet()->create([
                    'balance' => 0,
                    'is_active' => true,
                ]);

                // Gửi OTP xác thực lại số điện thoại
                $this->sendOtp($user, UserOtpType::REGISTER);

                return $user;
            },
            useTransaction: true
        );
    }



    // --------------- Protected methods ----------------- //

    /**
     * Xác định người dùng dựa trên tên đăng nhập
     * @param string $username
     * @return IdentifierUserName
     * @throws ServiceException
     */
    protected function identifyUsername(string $username): IdentifierUserName
    {
        // Regex kiểm tra email
        if (Utils::validEmail($username)) {
            return IdentifierUserName::EMAIL;
        }
        // Regex kiểm tra số điện thoại
        if (Utils::validPhone($username)) {
            return IdentifierUserName::PHONE;
        }
        throw new ServiceException(message: __('auth.error.invalid_login'));
    }

    /**
     * Tạo token đăng nhập cho user.
     * @param User $user
     * @return string
     */
    protected function createTokenAuth(User $user): string
    {
        return $user->createToken(
            name: 'api-token',
            abilities: ['*'],
            expiresAt: now()->addDays(30),
        )->plainTextToken;
    }

    /**
     * Xóa tất cả các thiết bị đã đăng nhập của user.
     * @param User $user
     * @return void
     */
    protected function logoutAllDevices(User $user): void
    {
        // Xóa token cũ, các thiết bị khác sẽ bị đăng xuất
        $user->tokens()->delete();
        // Xóa tất cả các thiết bị đã đăng nhập của user
        $this->userDeviceRepository->deleteAllDevicesByUserId($user->id);
    }
}
