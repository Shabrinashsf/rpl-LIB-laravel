<?php

namespace App\Actions\Auth;

use App\Jobs\SendResetPasswordJob;
use App\Models\User;
use Illuminate\Support\Facades\URL;

class ForgotPasswordAction
{
    public function execute(string $email): array
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            return [
                'message' => 'jika email terdaftar, instruksi reset password akan dikirim',
            ];
        }

        $resetUrl = URL::signedRoute(
            'password.reset',
            ['id' => $user->id],
            expiration: now()->addMinutes(120),
        );

        SendResetPasswordJob::dispatch($user, $resetUrl);

        return [
            'message' => 'jika email terdaftar, instruksi reset password akan dikirim',
        ];
    }
}