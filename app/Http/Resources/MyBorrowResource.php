<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MyBorrowResource extends JsonResource
{
    use BuildsResourceUrls;

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'book_id' => $this->book_id,
            'book_title' => $this->whenLoaded('book')?->title,
            'book_cover' => self::buildCoverUrl($this->whenLoaded('book')?->cover),
            'status' => $this->status,
            'start_date' => $this->start_date?->toRfc3339String(),
            'due_date' => $this->due_date?->toRfc3339String(),
            'returned_date' => $this->returned_date?->toRfc3339String(),
        ];
    }
}