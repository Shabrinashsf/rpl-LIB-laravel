<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class WaitlistResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'user_email' => $this->whenLoaded('user')?->email,
            'status' => $this->status,
            'joined_at' => $this->joined_at?->toRfc3339String(),
            'expired_at' => $this->expired_at?->toRfc3339String(),
        ];
    }
}