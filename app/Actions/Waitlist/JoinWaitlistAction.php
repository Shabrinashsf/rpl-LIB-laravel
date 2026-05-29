<?php

namespace App\Actions\Waitlist;

use App\Exceptions\DomainError;
use App\Jobs\ProcessWaitlistQueue;
use App\Models\Book;
use App\Models\BorrowedBook;
use App\Models\Waitlist;
use DB;

class JoinWaitlistAction
{
    public function execute(string $userId, string $bookId): array
    {
        return DB::transaction(function () use ($userId, $bookId) {
            $book = Book::find($bookId);
            if (!$book) {
                throw DomainError::bookNotFound();
            }

            $exists = Waitlist::where('user_id', $userId)
                ->where('book_id', $bookId)
                ->whereIn('status', [Waitlist::STATUS_WAITING, Waitlist::STATUS_NOTIFIED])
                ->exists();

            if ($exists) {
                throw DomainError::alreadyInWaitlist();
            }

            $waitingCount = Waitlist::where('book_id', $bookId)
                ->where('status', Waitlist::STATUS_WAITING)
                ->count();

            if ($waitingCount === 0) {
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

                if ($availableSlots > 0) {
                    throw DomainError::bookSlotStillAvailable();
                }
            }

            Waitlist::create([
                'book_id' => $bookId,
                'user_id' => $userId,
                'joined_at' => now(),
                'status' => Waitlist::STATUS_WAITING,
            ]);

            ProcessWaitlistQueue::dispatch($bookId);

            return ['message' => 'Berhasil bergabung ke waitlist'];
        });
    }
}