<?php

namespace App\Actions\Waitlist;

use App\Exceptions\DomainError;
use App\Jobs\ProcessWaitlistQueue;
use App\Models\BorrowedBook;
use App\Models\Waitlist;
use DB;

class ClaimBookWaitlistAction
{
    public function execute(string $userId, string $waitlistId): array
    {
        return DB::transaction(function () use ($userId, $waitlistId) {
            $waitlist = Waitlist::lockForUpdate()->find($waitlistId);

            if (!$waitlist) {
                throw DomainError::waitlistNotFound();
            }

            if ($waitlist->user_id !== $userId) {
                throw DomainError::deniedAccess();
            }

            if ($waitlist->status === Waitlist::STATUS_EXPIRED) {
                throw DomainError::expiredToClaim();
            }

            if ($waitlist->status !== Waitlist::STATUS_NOTIFIED) {
                throw DomainError::waitlistNotClaimable();
            }

            if ($waitlist->expired_at !== null && $waitlist->expired_at->isPast()) {
                $waitlist->update(['status' => Waitlist::STATUS_EXPIRED]);

                throw DomainError::waitlistClaimExpired();
            }

            $hasActiveBorrow = BorrowedBook::where('user_id', $userId)
                ->where('book_id', $waitlist->book_id)
                ->whereIn('status', [
                    BorrowedBook::STATUS_PENDING,
                    BorrowedBook::STATUS_BORROWED,
                    BorrowedBook::STATUS_OVERDUE,
                ])
                ->exists();

            if ($hasActiveBorrow) {
                throw DomainError::borrowAlreadyActive();
            }

            BorrowedBook::create([
                'user_id' => $waitlist->user_id,
                'book_id' => $waitlist->book_id,
                'status' => BorrowedBook::STATUS_PENDING,
                'start_date' => now(),
            ]);

            $waitlist->update([
                'status' => Waitlist::STATUS_COMPLETED,
                'expired_at' => null,
            ]);

            ProcessWaitlistQueue::dispatch($waitlist->book_id);

            return ['message' => 'Berhasil claim book dari waitlist'];
        });
    }
}