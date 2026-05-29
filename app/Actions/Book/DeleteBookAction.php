<?php

namespace App\Actions\Book;

use App\Exceptions\DomainError;
use App\Models\Book;
use App\Models\BookTag;
use DB;

class DeleteBookAction
{
    public function execute(string $bookId): array
    {
        $book = Book::find($bookId);

        if (!$book) {
            throw DomainError::bookNotFound();
        }

        return DB::transaction(function () use ($book) {
            BookTag::where('book_id', $book->id)->delete();

            $book->delete();

            return ['message' => 'berhasil menghapus buku'];
        });
    }
}