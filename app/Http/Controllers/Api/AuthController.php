<?php

namespace App\Http\Controllers\Api;

use App\Core\Controller\BaseController;
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Requests\Api\Auth\RegisterRequest;
use App\Http\Resources\Api\Auth\AuthUserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends BaseController
{
    public function __construct(
        protected AuthService $authService
    )
    {
    }

    /**
     *
     * @param LoginRequest $request
     * @return JsonResponse
     * @throws \Throwable
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $data = $request->validated();
        // Đăng nhập tài khoản
        $resService = $this->authService->handleLogin(
            username: $data['username'],
            password: $data['password'],
        );
        if ($resService->isError()) {
            return $this->sendError(
                message: $resService->getMessage(),
            );
        }
        $dataService = $resService->getData();
        return $this->sendSuccess(
            data: [
                'token' => $dataService['token'],
                'user' => new AuthUserResource($dataService['user']),
            ],
            message: __('auth.success.login'),
        );
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $data = $request->validated();
        // Đăng ký tài khoản
        $resService = $this->authService->handleRegister(
            data: $data,
        );
        if ($resService->isError()) {
            return $this->sendError(
                message: $resService->getMessage(),
            );
        }

        return $this->sendSuccess();
    }


}
