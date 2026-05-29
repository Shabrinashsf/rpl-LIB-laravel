<?php

namespace Database\Seeders;

use App\Models\Waitlist;
use Illuminate\Database\Seeder;

class WaitlistSeeder extends Seeder
{
    public function run(): void
    {
        $json = file_get_contents(database_path('json/waitlists.json'));
        $waitlists = json_decode($json, true);

        foreach ($waitlists as $item) {
            Waitlist::firstOrCreate(
                ['id' => $item['id']],
                [
                    'book_id' => $item['book_id'],
                    'user_id' => $item['user_id'],
                    'joined_at' => $item['joined_at'],
                    'status' => $item['status'],
                    'expired_at' => $item['expired_at'],
                ]
            );
        }
    }
}