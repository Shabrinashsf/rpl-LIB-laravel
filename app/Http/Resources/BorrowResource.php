<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BorrowResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'book_id' => $this->book_id,
            'user_email' => $this->whenLoaded('user')?->email,
            'book_title' => $this->whenLoaded('book')?->title,
            'start_date' => $this->start_date?->toRfc3339String(),
            'due_date' => $this->due_date?->toRfc3339String(),
            'status' => $this->status,
        ];
    }
}