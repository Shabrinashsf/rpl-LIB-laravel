<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $json = file_get_contents(database_path('json/users.json'));
        $users = json_decode($json, true);

        foreach ($users as $user) {
            User::firstOrCreate(
                ['id' => $user['id']],
                [
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'password' => $user['password'],
                    'phone_number' => $user['phone_number'],
                    'prodi_id' => $user['prodi_id'],
                    'batch' => $user['batch'],
                    'role' => strtolower($user['role']),
                    'profile_img' => $user['profile_img'] ?: null,
                    'is_verified' => $user['is_verified'],
                ]
            );
        }
    }
}