<?php

namespace App\Actions\Book;

use App\Exceptions\DomainError;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Models\BorrowedBook;
use App\Models\Waitlist;

class GetBookAction
{
    public function execute(string $bookId): BookResource
    {
        $book = Book::with('tags')->find($bookId);

        if (!$book) {
            throw DomainError::bookNotFound();
        }

        $activeBorrows = BorrowedBook::where('book_id', $book->id)
            ->whereIn('status', [BorrowedBook::STATUS_PENDING, BorrowedBook::STATUS_BORROWED, BorrowedBook::STATUS_OVERDUE])
            ->count();

        $activeNotified = Waitlist::where('book_id', $book->id)
            ->where('status', Waitlist::STATUS_NOTIFIED)
            ->where(function ($q) {
                $q->whereNull('expired_at')
                    ->orWhere('expired_at', '>', now());
            })
            ->count();

        $waitingCount = Waitlist::where('book_id', $book->id)
            ->where('status', Waitlist::STATUS_WAITING)
            ->count();

        $availableSlots = max($book->quantity - ($activeBorrows + $activeNotified), 0);
        $canBorrow = $availableSlots > 0 && $waitingCount === 0;

        $book->setAttribute('available_slots', $availableSlots);
        $book->setAttribute('can_borrow', $canBorrow);
        $book->setAttribute('can_join_waitlist', !$canBorrow);

        return new BookResource($book);
    }
}