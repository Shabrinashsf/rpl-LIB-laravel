<?php

namespace App\Actions\Waitlist;

use App\Exceptions\DomainError;
use App\Http\Resources\WaitlistDetailResource;
use App\Models\Waitlist;

class GetWaitlistByIdAction
{
    public function execute(string $waitlistId): WaitlistDetailResource
    {
        $waitlist = Waitlist::with(['user', 'book'])->find($waitlistId);

        if (!$waitlist) {
            throw DomainError::waitlistNotFound();
        }

        return new WaitlistDetailResource($waitlist);
    }
}