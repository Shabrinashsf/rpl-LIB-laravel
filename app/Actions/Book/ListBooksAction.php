<?php

namespace App\Actions\Book;

use App\Http\Requests\PaginationRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Models\BorrowedBook;
use App\Models\Waitlist;


class ListBooksAction
{
    public function execute(PaginationRequest $pagination): array
    {
        $query = Book::with('tags');

        if ($pagination->filter && $pagination->filter_by) {
            $filter = $pagination->filter;
            $filterBy = $pagination->filter_by;

            switch ($filterBy) {
                case 'title':
                    $query->where('title', 'ilike', "%{$filter}%");
                    break;
                case 'author':
                    $query->where('author', 'ilike', "%{$filter}%");
                    break;
                case 'publisher':
                    $query->where('publisher', 'ilike', "%{$filter}%");
                    break;
                case 'isbn':
                    $query->where('isbn', 'ilike', "%{$filter}%");
                    break;
                case 'published_year':
                    $query->where('published_year', $filter);
                    break;
                case 'tag_name':
                    $query->whereHas('tags', function ($q) use ($filter) {
                        $q->where('name', 'ilike', "%{$filter}%");
                    });
                    break;
            }
        }

        $allowedSortBy = ['id', 'title', 'author', 'published_year', 'quantity', 'created_at', 'updated_at'];
        $sortBy = in_array($pagination->sort_by, $allowedSortBy) ? $pagination->sort_by : 'id';
        $sort = in_array(strtolower($pagination->sort), ['asc', 'desc']) ? $pagination->sort : 'asc';

        $query->orderBy($sortBy, $sort);

        $total = $query->count();

        $books = $query
            ->skip(($pagination->page - 1) * $pagination->take)
            ->take($pagination->take)
            ->get();

        $books->each(function ($book) {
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
        });

        $meta = $pagination->toArray();
        $meta['total_data'] = $total;
        $meta['total_page'] = (int) ceil($total / $pagination->take);

        return [
            'data' => BookResource::collection($books),
            'meta' => $meta,
        ];
    }
}