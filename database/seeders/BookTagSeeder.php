<?php

namespace Database\Seeders;

use App\Models\BookTag;
use Illuminate\Database\Seeder;

class BookTagSeeder extends Seeder
{
    public function run(): void
    {
        $json = file_get_contents(database_path('json/book_tags.json'));
        $bookTags = json_decode($json, true);

        foreach ($bookTags as $bookTag) {
            BookTag::firstOrCreate(
                ['id' => $bookTag['id']],
                [
                    'book_id' => $bookTag['book_id'],
                    'tag_id' => $bookTag['tag_id'],
                ]
            );
        }
    }
}