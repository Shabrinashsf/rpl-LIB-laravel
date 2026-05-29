<?php

namespace App\Actions\Scheduler;

use App\Models\Book;
use App\Models\BorrowedBook;
use App\Models\Waitlist;
use App\Notifications\WaitlistNotification;
use DB;

class ProcessWaitlistQueueAction
{
    public function execute(): void
    {
        DB::transaction(function () {
            Waitlist::where('status', Waitlist::STATUS_NOTIFIED)
                ->whereNotNull('expired_at')
                ->where('expired_at', '<', now())
                ->update(['status' => Waitlist::STATUS_EXPIRED]);
        });

        $bookIds = Waitlist::where('status', Waitlist::STATUS_WAITING)
            ->distinct()
            ->pluck('book_id');

        foreach ($bookIds as $bookId) {
            $this->processBookQueue($bookId);
        }
    }

    public function processBookQueue(string $bookId): void
    {
        $notifications = [];

        DB::transaction(function () use ($bookId, &$notifications) {
            $book = Book::find($bookId);
            if (!$book) {
                return;
            }

            while (true) {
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
                    break;
                }

                $nextWaiter = Waitlist::where('book_id', $bookId)
                    ->where('status', Waitlist::STATUS_WAITING)
                    ->orderBy('joined_at', 'asc')
                    ->first();

                if (!$nextWaiter) {
                    break;
                }

                $nextWaiter->update([
                    'status' => Waitlist::STATUS_NOTIFIED,
                    'expired_at' => now()->addMinutes(30),
                ]);

                $notifications[] = [
                    'user_id' => $nextWaiter->user_id,
                    'book_title' => $book->title,
                ];
            }
        });

        foreach ($notifications as $payload) {
            $user = \App\Models\User::find($payload['user_id']);
            if ($user) {
                try {
                    $user->notify(new WaitlistNotification($payload['book_title']));
                } catch (\Throwable $e) {
                    \Log::error("failed sending waitlist notification email to {$user->email}: {$e->getMessage()}");
                }
            }
        }
    }
}