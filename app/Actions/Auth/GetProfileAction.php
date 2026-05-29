<?php

namespace App\Actions\Auth;

use App\Exceptions\DomainError;
use App\Http\Resources\UserResource;
use App\Models\User;

class GetProfileAction
{
    public function execute(string $userId): UserResource
    {
        $user = User::with('prodi')->find($userId);

        if (!$user) {
            throw DomainError::userNotFound();
        }

        return new UserResource($user);
    }
}