<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ProdiSeeder::class,
            UserSeeder::class,
            TagSeeder::class,
            BookSeeder::class,
            BookTagSeeder::class,
            BorrowedBookSeeder::class,
            WaitlistSeeder::class,
        ]);
    }
}