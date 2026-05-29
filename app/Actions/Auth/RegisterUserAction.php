<?php

namespace App\Actions\Auth;

use App\Exceptions\DomainError;
use App\Http\Resources\UserResource;
use App\Jobs\SendVerificationEmailJob;
use App\Models\Prodi;
use App\Models\User;
use DB;
use Illuminate\Support\Facades\URL;

class RegisterUserAction
{
    public function execute(array $data, string $profilePath = ''): UserResource
    {
        if (User::where('email', $data['email'])->exists()) {
            throw DomainError::emailAlreadyExists();
        }

        return DB::transaction(function () use ($data, $profilePath) {
            if (isset($data['prodi_id'])) {
                if (!Prodi::where('id', $data['prodi_id'])->exists()) {
                    throw DomainError::prodiNotFound();
                }
            }

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'phone_number' => $data['phone_number'],
                'prodi_id' => $data['prodi_id'] ?? null,
                'batch' => $data['batch'],
                'profile_img' => $profilePath ?: null,
                'role' => User::ROLE_USER,
                'is_verified' => false,
            ]);

            $verificationUrl = URL::signedRoute(
                'verification.verify',
                ['id' => $user->id],
                expiration: now()->addMinutes(120),
            );

            SendVerificationEmailJob::dispatch($user, $verificationUrl);

            $user->load('prodi');

            return new UserResource($user);
        });
    }
}