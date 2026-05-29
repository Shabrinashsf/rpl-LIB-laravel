<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class WaitlistDetailResource extends JsonResource
{
    use BuildsResourceUrls;

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'book_id' => $this->book_id,
            'user_id' => $this->user_id,
            'user_email' => $this->whenLoaded('user')?->email,
            'book_title' => $this->whenLoaded('book')?->title,
            'book_cover' => self::buildCoverUrl($this->whenLoaded('book')?->cover),
            'status' => $this->status,
            'joined_at' => $this->joined_at?->toRfc3339String(),
            'expired_at' => $this->expired_at?->toRfc3339String(),
        ];
    }
}