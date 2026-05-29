<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    use BuildsResourceUrls;

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'prodi' => $this->prodi_name,
            'batch' => $this->batch,
            'profile_img' => self::buildProfileLink($this->profile_img),
            'role' => $this->role,
            'is_verified' => $this->is_verified,
        ];
    }
}