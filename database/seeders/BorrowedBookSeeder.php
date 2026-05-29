<?php

namespace Database\Seeders;

use App\Models\BorrowedBook;
use Illuminate\Database\Seeder;

class BorrowedBookSeeder extends Seeder
{
    public function run(): void
    {
        $json = file_get_contents(database_path('json/borrowed_books.json'));
        $borrowedBooks = json_decode($json, true);

        foreach ($borrowedBooks as $item) {
            BorrowedBook::firstOrCreate(
                ['id' => $item['id']],
                [
                    'user_id' => $item['user_id'],
                    'book_id' => $item['book_id'],
                    'status' => $item['status'],
                    'confirmed_by' => $item['confirmed_by'],
                    'start_date' => $item['start_date'],
                    'due_date' => $item['due_date'],
                    'returned_date' => $item['returned_date'],
                    'notes' => $item['notes'] ?? null,
                ]
            );
        }
    }
}