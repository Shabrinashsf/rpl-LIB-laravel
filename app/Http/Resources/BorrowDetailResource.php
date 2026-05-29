<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BorrowDetailResource extends JsonResource
{
    public function toArray($request): array
    {
        $confirmedBy = null;
        if ($this->relationLoaded('confirmedByAdmin') && $this->confirmedByAdmin) {
            $confirmedBy = $this->confirmedByAdmin->email;
        }

        return [
            'id' => $this->id,
            'user_email' => $this->whenLoaded('user')?->email,
            'book_title' => $this->whenLoaded('book')?->title,
            'start_date' => $this->start_date?->toRfc3339String(),
            'due_date' => $this->due_date?->toRfc3339String(),
            'returned_date' => $this->returned_date?->toRfc3339String(),
            'status' => $this->status,
            'confirmed_by' => $confirmedBy,
            'notes' => $this->notes,
        ];
    }
}