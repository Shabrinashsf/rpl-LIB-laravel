<?php

namespace App\Http\Controllers;

use App\Actions\Borrow\CreateBorrowAction;
use App\Actions\Borrow\GetBorrowByIdAction;
use App\Actions\Borrow\ListAllBorrowsAction;
use App\Actions\Borrow\ListMyBorrowsAction;
use App\Actions\Borrow\UpdateBorrowStatusAction;
use App\Http\Requests\Borrow\CreateBorrowRequest;
use App\Http\Requests\Borrow\UpdateBorrowStatusRequest;
use App\Http\Requests\PaginationRequest;
use App\Http\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BorrowController
{
    use ApiResponseTrait;

    public function __construct(
        private CreateBorrowAction $createBorrowAction,
        private ListMyBorrowsAction $listMyBorrowsAction,
        private ListAllBorrowsAction $listAllBorrowsAction,
        private GetBorrowByIdAction $getBorrowByIdAction,
        private UpdateBorrowStatusAction $updateBorrowStatusAction,
    ) {}

    public function create(CreateBorrowRequest $request): JsonResponse
    {
        $data = $request->validated();

        $result = $this->createBorrowAction->execute($request->user()->id, $data['book_id']);

        return $this->successResponse('berhasil membuat peminjaman', $result, null, 201);
    }

    public function myBorrows(Request $request): JsonResponse
    {
        $pagination = PaginationRequest::fromRequest($request);

        $result = $this->listMyBorrowsAction->execute($request->user()->id, $pagination);

        return $this->paginatedResponse('berhasil mendapat list peminjaman', $result['data'], $result['meta']);
    }

    public function list(Request $request): JsonResponse
    {
        $pagination = PaginationRequest::fromRequest($request);

        $result = $this->listAllBorrowsAction->execute($pagination);

        return $this->paginatedResponse('berhasil mendapat list peminjaman', $result['data'], $result['meta']);
    }

    public function show(string $id): JsonResponse
    {
        $result = $this->getBorrowByIdAction->execute($id);

        return $this->successResponse('berhasil mendapat peminjaman', $result);
    }

    public function update(string $id, UpdateBorrowStatusRequest $request): JsonResponse
    {
        $data = $request->validated();

        $result = $this->updateBorrowStatusAction->execute(
            $request->user()->id,
            $id,
            $data['status'],
            $data['due_date'] ?? null,
            $data['notes'] ?? null
        );

        return $this->successResponse('berhasil mengupdate status peminjaman', $result);
    }
}