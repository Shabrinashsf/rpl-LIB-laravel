<?php

namespace App\Actions\Book;

use App\Exceptions\DomainError;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Models\Tag;
use DB;

class CreateBookAction
{
    public function execute(array $data, string $coverPath): BookResource
    {
        if (Book::where('isbn', $data['isbn'])->exists()) {
            throw DomainError::bookAlreadyExists();
        }

        if (!empty($data['tag_ids'])) {
            $validTagCount = Tag::whereIn('id', $data['tag_ids'])->count();
            if ($validTagCount !== count(array_unique($data['tag_ids']))) {
                throw DomainError::invalidTagId();
            }
        }

        return DB::transaction(function () use ($data, $coverPath) {
            $book = Book::create([
                'title' => $data['title'],
                'author' => $data['author'],
                'publisher' => $data['publisher'],
                'isbn' => $data['isbn'],
                'published_year' => $data['published_year'],
                'cover' => $coverPath,
                'quantity' => $data['quantity'],
            ]);

            if (!empty($data['tag_ids'])) {
                $book->tags()->sync(array_unique($data['tag_ids']));
            }

            $book->load('tags');

            return new BookResource($book);
        });
    }
}