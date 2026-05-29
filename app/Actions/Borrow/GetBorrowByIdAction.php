<?php

namespace App\Actions\Borrow;

use App\Exceptions\DomainError;
use App\Http\Resources\BorrowDetailResource;
use App\Models\BorrowedBook;

class GetBorrowByIdAction
{
    public function execute(string $borrowId): BorrowDetailResource
    {
        $borrow = BorrowedBook::with(['user', 'book', 'confirmedByAdmin'])->find($borrowId);

        if (!$borrow) {
            throw DomainError::borrowNotFound();
        }

        return new BorrowDetailResource($borrow);
    }
}