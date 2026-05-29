<?php

namespace App\Actions\Borrow;

use App\Exceptions\DomainError;
use App\Http\Resources\BorrowDetailResource;
use App\Models\Book;
use App\Models\BorrowedBook;
use App\Models\Waitlist;
use DB;

class CreateBorrowAction
{
    public function execute(string $userId, string $bookId): BorrowDetailResource
    {
        return DB::transaction(function () use ($userId, $bookId) {
            $book = Book::find($bookId);
            if (!$book) {
                throw DomainError::bookNotFound();
            }

            $hasActiveBorrow = BorrowedBook::where('user_id', $userId)
                ->where('book_id', $bookId)
                ->whereIn('status', [
                    BorrowedBook::STATUS_PENDING,
                    BorrowedBook::STATUS_BORROWED,
                    BorrowedBook::STATUS_OVERDUE,
                ])
                ->exists();

            if ($hasActiveBorrow) {
                throw DomainError::borrowAlreadyActive();
            }

            $waitingCount = Waitlist::where('book_id', $bookId)
                ->where('status', Waitlist::STATUS_WAITING)
                ->count();

            if ($waitingCount > 0) {
                throw DomainError::borrowHasWaitlistQueue();
            }

            $activeBorrows = BorrowedBook::where('book_id', $bookId)
                ->whereIn('status', [
                    BorrowedBook::STATUS_PENDING,
                    BorrowedBook::STATUS_BORROWED,
                    BorrowedBook::STATUS_OVERDUE,
                ])
                ->count();

            $activeNotified = Waitlist::where('book_id', $bookId)
                ->where('status', Waitlist::STATUS_NOTIFIED)
                ->where(function ($q) {
                    $q->whereNull('expired_at')
                        ->orWhere('expired_at', '>', now());
                })
                ->count();

            $availableSlots = $book->quantity - ($activeBorrows + $activeNotified);

            if ($availableSlots <= 0) {
                throw DomainError::borrowQuotaUnavailable();
            }

            $borrow = BorrowedBook::create([
                'user_id' => $userId,
                'book_id' => $bookId,
                'status' => BorrowedBook::STATUS_PENDING,
                'start_date' => now(),
            ]);

            $borrow->load(['user', 'book', 'confirmedByAdmin']);

            return new BorrowDetailResource($borrow);
        });
    }
}