<?php

namespace App\Actions\Waitlist;

use App\Http\Requests\PaginationRequest;
use App\Http\Resources\MyWaitlistResource;
use App\Models\Waitlist;

class ListMyWaitlistAction
{
    public function execute(string $userId, PaginationRequest $pagination): array
    {
        $query = Waitlist::with('book')->where('user_id', $userId);

        if ($pagination->filter && $pagination->filter_by === 'book_title') {
            $query->whereHas('book', function ($q) use ($pagination) {
                $q->where('title', 'ilike', "%{$pagination->filter}%");
            });
        }

        $allowedSortBy = ['id', 'status', 'joined_at', 'created_at'];
        $sortBy = in_array($pagination->sort_by, $allowedSortBy) ? $pagination->sort_by : 'id';
        $sort = in_array(strtolower($pagination->sort), ['asc', 'desc']) ? $pagination->sort : 'asc';

        $query->orderBy($sortBy, $sort);

        $total = $query->count();

        $waitlists = $query
            ->skip(($pagination->page - 1) * $pagination->take)
            ->take($pagination->take)
            ->get();

        $meta = $pagination->toArray();
        $meta['total_data'] = $total;
        $meta['total_page'] = (int) ceil($total / $pagination->take);

        return [
            'data' => MyWaitlistResource::collection($waitlists),
            'meta' => $meta,
        ];
    }
}