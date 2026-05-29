<?php

namespace App\Actions\Auth;

use App\Exceptions\DomainError;
use App\Models\User;
use DB;

class VerifyEmailAction
{
    public function execute(string $userId): array
    {
        $user = User::find($userId);

        if (!$user) {
            throw DomainError::userNotFound();
        }

        if ($user->is_verified) {
            throw DomainError::accountAlreadyVerified();
        }

        DB::transaction(function () use ($user) {
            $user->update(['is_verified' => true]);
        });

        return [
            'email' => $user->email,
            'is_verified' => true,
        ];
    }
}