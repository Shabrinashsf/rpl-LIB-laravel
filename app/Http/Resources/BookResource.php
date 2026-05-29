<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    use BuildsResourceUrls;

    public int $availableSlots = 0;
    public bool $canBorrow = false;
    public bool $canJoinWaitlist = false;

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'author' => $this->author,
            'publisher' => $this->publisher,
            'isbn' => $this->isbn,
            'published_year' => $this->published_year,
            'cover' => self::buildCoverUrl($this->cover),
            'quantity' => $this->quantity,
            'available_slots' => $this->resource->available_slots ?? $this->availableSlots,
            'can_borrow' => $this->resource->can_borrow ?? $this->canBorrow,
            'can_join_waitlist' => $this->resource->can_join_waitlist ?? $this->canJoinWaitlist,
            'tags' => BookTagResource::collection($this->whenLoaded('tags')),
        ];
    }
}