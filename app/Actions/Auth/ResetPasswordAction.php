<?php

namespace App\Actions\Auth;

use App\Exceptions\DomainError;
use App\Models\User;
use DB;
use Hash;

class ResetPasswordAction
{
    public function execute(string $userId, string $password): array
    {
        $user = User::find($userId);

        if (!$user) {
            throw DomainError::userNotFound();
        }

        DB::transaction(function () use ($user, $password) {
            $user->update([
                'password' => Hash::make($password),
            ]);
        });

        return [
            'email' => $user->email,
        ];
    }
}