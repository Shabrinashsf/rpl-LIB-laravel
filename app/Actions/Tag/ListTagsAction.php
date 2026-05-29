<?php

namespace App\Actions\Tag;

use App\Http\Requests\PaginationRequest;
use App\Http\Resources\TagResource;
use App\Models\Tag;

class ListTagsAction
{
    public function execute(PaginationRequest $pagination): array
    {
        $query = Tag::query();

        if ($pagination->filter && $pagination->filter_by === 'name') {
            $query->where('name', 'ilike', "%{$pagination->filter}%");
        }

        $allowedSortBy = ['id', 'name', 'created_at', 'updated_at'];
        $sortBy = in_array($pagination->sort_by, $allowedSortBy) ? $pagination->sort_by : 'id';
        $sort = in_array(strtolower($pagination->sort), ['asc', 'desc']) ? $pagination->sort : 'asc';

        $query->orderBy($sortBy, $sort);

        $total = $query->count();

        $tags = $query
            ->skip(($pagination->page - 1) * $pagination->take)
            ->take($pagination->take)
            ->get();

        $meta = $pagination->toArray();
        $meta['total_data'] = $total;
        $meta['total_page'] = (int) ceil($total / $pagination->take);

        return [
            'data' => TagResource::collection($tags),
            'meta' => $meta,
        ];
    }
}