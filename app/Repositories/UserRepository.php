<?php

namespace App\Repositories;

use App\Core\Repository\BaseRepository;
use App\Models\User;

class UserRepository extends BaseRepository
{
    protected function getModel()
    {
        return User::class;
    }


    /**
     * Tìm kiếm user theo email
     * @param string $email
     * @return User|null
     */
    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)
            ->first();
    }

    /**
     * Tìm kiếm user theo số điện thoại
     * @param string $phone
     * @return User|null
     */
    public function findByPhone(string $phone): ?User
    {
        return $this->model->where('phone', $phone)
            ->first();
    }

    /**
     * Kiểm tra xem email đã tồn tại hay chưa
     * @param string $email
     * @param string $phone
     * @return User|null
     */
    public function getAccountByEmailOrPhone(string $email, string $phone): ?User
    {
        return $this->model->where('email', $email)
            ->orWhere('phone', $phone)
            ->first();
    }

    /**
     * Kiểm tra xem số điện thoại đã tồn tại hay chưa
     * @param string $phone
     * @return bool
     */
    public function existsByPhone(string $phone): bool
    {
        return $this->model->where('phone', $phone)
            ->exists();
    }
}
