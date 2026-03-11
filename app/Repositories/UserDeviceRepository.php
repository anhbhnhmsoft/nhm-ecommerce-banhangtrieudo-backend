<?php

namespace App\Repositories;

use App\Core\Repository\BaseRepository;
use App\Models\UserDevice;
use Illuminate\Database\Eloquent\Builder;

class UserDeviceRepository extends BaseRepository
{
    protected function getModel(): string
    {
        return UserDevice::class;
    }


    /**
     * Xóa tất cả các thiết bị đã đăng nhập của user.
     * @param int $userId
     * @return void
     */
    public function deleteAllDevicesByUserId(int $userId)
    {
        $this->query()->where('user_id', $userId)->delete();
    }
}
