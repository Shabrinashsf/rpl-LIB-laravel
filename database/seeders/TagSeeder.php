<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $json = file_get_contents(database_path('json/tags.json'));
        $tags = json_decode($json, true);

        foreach ($tags as $tag) {
            Tag::firstOrCreate(
                ['id' => $tag['id']],
                ['name' => $tag['name']]
            );
        }
    }
}