<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VerifyEmailResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'email' => $this->resource['email'],
            'is_verified' => $this->resource['is_verified'],
        ];
    }
}