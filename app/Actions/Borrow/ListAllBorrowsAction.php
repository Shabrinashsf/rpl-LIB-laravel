<?php

namespace App\Actions\Borrow;

use App\Http\Requests\PaginationRequest;
use App\Http\Resources\BorrowResource;
use App\Models\BorrowedBook;

class ListAllBorrowsAction
{
    public function execute(PaginationRequest $pagination): array
    {
        $query = BorrowedBook::with(['user', 'book']);

        if ($pagination->filter && $pagination->filter_by) {
            $filter = $pagination->filter;
            switch ($pagination->filter_by) {
                case 'user_email':
                    $query->whereHas('user', function ($q) use ($filter) {
                        $q->where('email', 'ilike', "%{$filter}%");
                    });
                    break;
                case 'book_title':
                    $query->whereHas('book', function ($q) use ($filter) {
                        $q->where('title', 'ilike', "%{$filter}%");
                    });
                    break;
            }
        }

        $allowedSortBy = ['id', 'status', 'start_date', 'created_at'];
        $sortBy = in_array($pagination->sort_by, $allowedSortBy) ? $pagination->sort_by : 'id';
        $sort = in_array(strtolower($pagination->sort), ['asc', 'desc']) ? $pagination->sort : 'asc';

        $query->orderBy($sortBy, $sort);

        $total = $query->count();

        $borrows = $query
            ->skip(($pagination->page - 1) * $pagination->take)
            ->take($pagination->take)
            ->get();

        $meta = $pagination->toArray();
        $meta['total_data'] = $total;
        $meta['total_page'] = (int) ceil($total / $pagination->take);

        return [
            'data' => BorrowResource::collection($borrows),
            'meta' => $meta,
        ];
    }
}