<?php

namespace App\Actions\Auth;

use App\Exceptions\DomainError;
use App\Models\User;
use Hash;

class LoginAction
{
    public function execute(string $email, string $password): array
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            throw DomainError::invalidCredentials();
        }

        if (!$user->is_verified) {
            throw DomainError::invalidCredentials();
        }

        if (!Hash::check($password, $user->password)) {
            throw DomainError::invalidCredentials();
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'token' => $token,
            'role' => $user->role,
        ];
    }
}