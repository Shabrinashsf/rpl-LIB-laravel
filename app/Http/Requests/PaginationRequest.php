<?php

namespace App\Http\Requests;

use Illuminate\Http\Request;

class PaginationRequest
{
    public int $page;
    public int $take;
    public string $sort;
    public string $sort_by;
    public ?string $filter;
    public ?string $filter_by;

    public function __construct(
        int $page = 1,
        int $take = 10,
        string $sort = 'asc',
        string $sort_by = 'id',
        ?string $filter = null,
        ?string $filter_by = null,
    ) {
        $this->page = $page;
        $this->take = $take;
        $this->sort = $sort;
        $this->sort_by = $sort_by;
        $this->filter = $filter;
        $this->filter_by = $filter_by;
    }

    public static function fromRequest(Request $request): self
    {
        return new self(
            page: (int) $request->input('page', 1),
            take: (int) $request->input('take', 10),
            sort: $request->input('sort', 'asc'),
            sort_by: $request->input('sort_by', 'id'),
            filter: $request->input('filter'),
            filter_by: $request->input('filter_by'),
        );
    }

    public function getSkipAndLimit(): array
    {
        return [
            'skip' => ($this->page - 1) * $this->take,
            'limit' => $this->take,
        ];
    }

    public function toArray(): array
    {
        $result = [
            'take' => $this->take,
            'page' => $this->page,
            'total_data' => null,
            'total_page' => null,
            'sort' => $this->sort,
            'sort_by' => $this->sort_by,
        ];

        if ($this->filter !== null) {
            $result['filter'] = $this->filter;
        }

        if ($this->filter_by !== null) {
            $result['filter_by'] = $this->filter_by;
        }

        return $result;
    }
}