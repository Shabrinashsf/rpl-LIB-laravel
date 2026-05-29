<?php

namespace App\Http\Controllers;

use App\Actions\Tag\CreateTagAction;
use App\Actions\Tag\DeleteTagAction;
use App\Actions\Tag\GetTagAction;
use App\Actions\Tag\ListTagsAction;
use App\Actions\Tag\UpdateTagAction;
use App\Http\Requests\Tag\CreateTagRequest;
use App\Http\Requests\Tag\UpdateTagRequest;
use App\Http\Requests\PaginationRequest;
use App\Http\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TagController
{
    use ApiResponseTrait;

    public function __construct(
        private ListTagsAction $listTagsAction,
        private GetTagAction $getTagAction,
        private CreateTagAction $createTagAction,
        private UpdateTagAction $updateTagAction,
        private DeleteTagAction $deleteTagAction,
    ) {}

    public function list(Request $request): JsonResponse
    {
        $pagination = PaginationRequest::fromRequest($request);

        $result = $this->listTagsAction->execute($pagination);

        return $this->paginatedResponse('berhasil mendapat list tag', $result['data'], $result['meta']);
    }

    public function show(string $id): JsonResponse
    {
        $result = $this->getTagAction->execute($id);

        return $this->successResponse('berhasil mendapat tag', $result);
    }

    public function create(CreateTagRequest $request): JsonResponse
    {
        $data = $request->validated();

        $result = $this->createTagAction->execute($data['name']);

        return $this->successResponse('berhasil membuat tag', $result, null, 201);
    }

    public function update(string $id, UpdateTagRequest $request): JsonResponse
    {
        $data = $request->validated();

        $result = $this->updateTagAction->execute($id, $data['name']);

        return $this->successResponse('berhasil mengupdate tag', $result);
    }

    public function delete(string $id): JsonResponse
    {
        $result = $this->deleteTagAction->execute($id);

        return $this->successResponse($result['message']);
    }
}