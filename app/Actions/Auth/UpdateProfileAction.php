<?php

namespace App\Actions\Auth;

use App\Exceptions\DomainError;
use App\Http\Resources\UserResource;
use App\Models\Prodi;
use App\Models\User;
use DB;

class UpdateProfileAction
{
    public function execute(string $userId, array $data, string $profilePath = ''): UserResource
    {
        return DB::transaction(function () use ($userId, $data, $profilePath) {
            $user = User::find($userId);

            if (!$user) {
                throw DomainError::userNotFound();
            }

            $updates = [];

            if (isset($data['name']) && $data['name'] !== $user->name) {
                $updates['name'] = $data['name'];
            }

            if (isset($data['phone_number']) && $data['phone_number'] !== $user->phone_number) {
                $updates['phone_number'] = $data['phone_number'];
            }

            if (isset($data['prodi_id']) && $data['prodi_id'] !== $user->prodi_id) {
                if (!Prodi::where('id', $data['prodi_id'])->exists()) {
                    throw DomainError::prodiNotFound();
                }
                $updates['prodi_id'] = $data['prodi_id'];
            }

            if (isset($data['batch']) && $data['batch'] !== $user->batch) {
                $updates['batch'] = $data['batch'];
            }

            if ($profilePath !== '') {
                $updates['profile_img'] = $profilePath;
            }

            if (empty($updates)) {
                throw DomainError::noChanges();
            }

            $user->update($updates);
            $user->load('prodi');

            return new UserResource($user);
        });
    }
}