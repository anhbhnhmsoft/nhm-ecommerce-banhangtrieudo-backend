<?php

namespace App\Http\Resources\Api\Auth;

use App\Core\Helper;
use App\Helper\FileHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $profile = $this->profile;
        $avatar = $this->avatar;
        return [
            'id' => (string)$this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'role' => $this->role,
            'language' => $this->language,
            'avatar' => $avatar ? FileHelper::getPublicUrl($avatar->path) : null,
            'profile' => [
                'dob' => $profile?->dob ?? null,
                'gender' => $profile?->gender ?? null,
                'address' => $profile?->address ?? null,
            ],

        ];
    }
}
