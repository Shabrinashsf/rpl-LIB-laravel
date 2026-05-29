<?php

namespace App\Http\Controllers;

use App\Actions\Waitlist\ClaimBookWaitlistAction;
use App\Actions\Waitlist\GetWaitlistByIdAction;
use App\Actions\Waitlist\JoinWaitlistAction;
use App\Actions\Waitlist\ListAllWaitlistsAction;
use App\Actions\Waitlist\ListMyWaitlistAction;
use App\Http\Requests\Waitlist\ClaimWaitlistRequest;
use App\Http\Requests\Waitlist\JoinWaitlistRequest;
use App\Http\Requests\PaginationRequest;
use App\Http\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WaitlistController
{
    use ApiResponseTrait;

    public function __construct(
        private JoinWaitlistAction $joinWaitlistAction,
        private ListMyWaitlistAction $listMyWaitlistAction,
        private ClaimBookWaitlistAction $claimBookWaitlistAction,
        private ListAllWaitlistsAction $listAllWaitlistsAction,
        private GetWaitlistByIdAction $getWaitlistByIdAction,
    ) {}

    public function join(JoinWaitlistRequest $request): JsonResponse
    {
        $data = $request->validated();

        $result = $this->joinWaitlistAction->execute($request->user()->id, $data['book_id']);

        return $this->successResponse($result['message'], null, null, 201);
    }

    public function myWaitlists(Request $request): JsonResponse
    {
        $pagination = PaginationRequest::fromRequest($request);

        $result = $this->listMyWaitlistAction->execute($request->user()->id, $pagination);

        return $this->paginatedResponse('berhasil mendapat list waitlist', $result['data'], $result['meta']);
    }

    public function claim(string $id, ClaimWaitlistRequest $request): JsonResponse
    {
        $result = $this->claimBookWaitlistAction->execute($request->user()->id, $id);

        return $this->successResponse($result['message']);
    }

    public function list(Request $request): JsonResponse
    {
        $pagination = PaginationRequest::fromRequest($request);

        $result = $this->listAllWaitlistsAction->execute($pagination);

        return $this->paginatedResponse('berhasil mendapat list waitlist', $result['data'], $result['meta']);
    }

    public function show(string $id): JsonResponse
    {
        $result = $this->getWaitlistByIdAction->execute($id);

        return $this->successResponse('berhasil mendapat waitlist', $result);
    }
}