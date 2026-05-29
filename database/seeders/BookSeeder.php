<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $json = file_get_contents(database_path('json/books.json'));
        $books = json_decode($json, true);

        foreach ($books as $book) {
            Book::firstOrCreate(
                ['id' => $book['id']],
                [
                    'title' => $book['title'],
                    'author' => $book['author'],
                    'publisher' => $book['publisher'],
                    'isbn' => $book['isbn'],
                    'published_year' => $book['published_year'],
                    'cover' => $book['cover'],
                    'quantity' => $book['quantity'],
                ]
            );
        }
    }
}