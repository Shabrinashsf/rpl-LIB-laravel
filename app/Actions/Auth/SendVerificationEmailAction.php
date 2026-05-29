<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\URL;

class SendVerificationEmailAction
{
    public function execute(string $email): array
    {
        $user = User::where('email', $email)->first();

        if (!$user || $user->is_verified) {
            return [
                'message' => 'jika email terdaftar dan belum terverifikasi, email verifikasi akan dikirim',
            ];
        }

        $verificationUrl = URL::signedRoute(
            'verification.verify',
            ['id' => $user->id],
            expiration: now()->addMinutes(120),
        );

        $user->notify(new \App\Notifications\VerificationEmailNotification($verificationUrl));

        return [
            'message' => 'jika email terdaftar dan belum terverifikasi, email verifikasi akan dikirim',
        ];
    }
}