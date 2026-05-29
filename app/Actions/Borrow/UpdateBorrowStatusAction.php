<?php

namespace App\Actions\Borrow;

use App\Exceptions\DomainError;
use App\Http\Resources\BorrowDetailResource;
use App\Models\BorrowedBook;
use Carbon\Carbon;
use DB;

class UpdateBorrowStatusAction
{
    public function execute(string $adminId, string $borrowId, string $status, ?string $dueDate = null, ?string $notes = null): BorrowDetailResource
    {
        return DB::transaction(function () use ($adminId, $borrowId, $status, $dueDate, $notes) {
            $borrow = BorrowedBook::lockForUpdate()->with(['user', 'book', 'confirmedByAdmin'])->find($borrowId);

            if (!$borrow) {
                throw DomainError::borrowNotFound();
            }

            $updates = [
                'confirmed_by' => $adminId,
            ];

            if ($notes !== null) {
                $updates['notes'] = $notes;
            }

            switch ($status) {
                case BorrowedBook::STATUS_BORROWED:
                    if ($borrow->status !== BorrowedBook::STATUS_PENDING) {
                        throw DomainError::borrowStatusTransition();
                    }

                    if ($dueDate === null) {
                        throw DomainError::borrowDueDateRequired();
                    }

                    try {
                        $parsedDueDate = Carbon::parse($dueDate);
                    } catch (\Exception $e) {
                        throw DomainError::borrowDueDateInvalid();
                    }

                    $updates['status'] = BorrowedBook::STATUS_BORROWED;
                    $updates['due_date'] = $parsedDueDate;
                    break;

                case BorrowedBook::STATUS_RETURNED:
                    if ($borrow->status !== BorrowedBook::STATUS_BORROWED && $borrow->status !== BorrowedBook::STATUS_OVERDUE) {
                        throw DomainError::borrowStatusTransition();
                    }

                    $updates['status'] = BorrowedBook::STATUS_RETURNED;
                    $updates['returned_date'] = now();
                    break;

                default:
                    throw DomainError::borrowStatusTransition();
            }

            $borrow->update($updates);

            return new BorrowDetailResource($borrow->fresh(['user', 'book', 'confirmedByAdmin']));
        });
    }
}