<?php

namespace App\Actions\Scheduler;

use App\Models\BorrowedBook;
use App\Notifications\BorrowOverdueNotification;
use DB;

class ProcessOverdueBorrowsAction
{
    public function execute(): void
    {
        $overdueBorrows = DB::transaction(function () {
            $borrows = BorrowedBook::with(['user', 'book'])
                ->where('status', BorrowedBook::STATUS_BORROWED)
                ->where('due_date', '<', now())
                ->get();

            foreach ($borrows as $borrow) {
                $borrow->update(['status' => BorrowedBook::STATUS_OVERDUE]);
            }

            return $borrows;
        });

        foreach ($overdueBorrows as $borrow) {
            if ($borrow->user) {
                try {
                    $borrow->user->notify(new BorrowOverdueNotification($borrow->book->title));
                } catch (\Throwable $e) {
                    \Log::error("failed sending overdue email to {$borrow->user->email}: {$e->getMessage()}");
                }
            }
        }
    }
}