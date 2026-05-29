<?php

namespace App\Actions\Book;

use App\Exceptions\DomainError;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Models\Tag;
use DB;

class UpdateBookAction
{
    public function execute(string $bookId, array $data, string $coverPath = ''): BookResource
    {
        return DB::transaction(function () use ($bookId, $data, $coverPath) {
            $book = Book::find($bookId);

            if (!$book) {
                throw DomainError::bookNotFound();
            }

            $updates = [];

            if (isset($data['title']) && $data['title'] !== '' && $data['title'] !== $book->title) {
                $updates['title'] = $data['title'];
            }

            if (isset($data['author']) && $data['author'] !== '' && $data['author'] !== $book->author) {
                $updates['author'] = $data['author'];
            }

            if (isset($data['publisher']) && $data['publisher'] !== '' && $data['publisher'] !== $book->publisher) {
                $updates['publisher'] = $data['publisher'];
            }

            if (isset($data['isbn']) && $data['isbn'] !== '' && $data['isbn'] !== $book->isbn) {
                if (Book::where('isbn', $data['isbn'])->where('id', '!=', $bookId)->exists()) {
                    throw DomainError::bookAlreadyExists();
                }
                $updates['isbn'] = $data['isbn'];
            }

            if (isset($data['published_year']) && $data['published_year'] !== $book->published_year) {
                $updates['published_year'] = $data['published_year'];
            }

            if ($coverPath !== '' && $coverPath !== $book->cover) {
                $updates['cover'] = $coverPath;
            }

            if (isset($data['quantity']) && $data['quantity'] !== $book->quantity) {
                $updates['quantity'] = $data['quantity'];
            }

            $hasTagChange = array_key_exists('tag_ids', $data);
            if ($hasTagChange) {
                if (!empty($data['tag_ids'])) {
                    $validTagCount = Tag::whereIn('id', $data['tag_ids'])->count();
                    if ($validTagCount !== count(array_unique($data['tag_ids']))) {
                        throw DomainError::invalidTagId();
                    }
                }
            }

            if (empty($updates) && !$hasTagChange) {
                throw DomainError::noChangesBook();
            }

            if (!empty($updates)) {
                $book->update($updates);
            }

            if ($hasTagChange) {
                $book->tags()->sync(array_unique($data['tag_ids'] ?? []));
            }

            $book->load('tags');

            return new BookResource($book);
        });
    }
}