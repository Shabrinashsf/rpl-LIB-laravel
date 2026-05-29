<?php

namespace App\Actions\Waitlist;

use App\Http\Requests\PaginationRequest;
use App\Http\Resources\WaitlistResource;
use App\Models\Waitlist;

class ListAllWaitlistsAction
{
    public function execute(PaginationRequest $pagination): array
    {
        $query = Waitlist::with('user');

        if ($pagination->filter && $pagination->filter_by) {
            $filter = $pagination->filter;
            switch ($pagination->filter_by) {
                case 'user_email':
                    $query->whereHas('user', function ($q) use ($filter) {
                        $q->where('email', 'ilike', "%{$filter}%");
                    });
                    break;
                case 'status':
                    $query->where('status', $filter);
                    break;
            }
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
            'data' => WaitlistResource::collection($waitlists),
            'meta' => $meta,
        ];
    }
}