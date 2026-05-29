<?php

namespace App\Http\Controllers;

use App\Actions\Book\CreateBookAction;
use App\Actions\Book\DeleteBookAction;
use App\Actions\Book\GetBookAction;
use App\Actions\Book\ListBooksAction;
use App\Actions\Book\UpdateBookAction;
use App\Http\Requests\Book\CreateBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Http\Requests\PaginationRequest;
use App\Http\Traits\ApiResponseTrait;
use App\Services\FileStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController
{
    use ApiResponseTrait;

    public function __construct(
        private ListBooksAction $listBooksAction,
        private GetBookAction $getBookAction,
        private CreateBookAction $createBookAction,
        private UpdateBookAction $updateBookAction,
        private DeleteBookAction $deleteBookAction,
        private FileStorageService $fileStorageService,
    ) {}

    public function list(Request $request): JsonResponse
    {
        $pagination = PaginationRequest::fromRequest($request);

        $result = $this->listBooksAction->execute($pagination);

        return $this->paginatedResponse('berhasil mendapat list buku', $result['data'], $result['meta']);
    }

    public function show(string $id): JsonResponse
    {
        $result = $this->getBookAction->execute($id);

        return $this->successResponse('berhasil mendapat buku', $result);
    }

    public function create(CreateBookRequest $request): JsonResponse
    {
        $data = $request->validated();

        $this->fileStorageService->begin();
        try {
            $coverPath = $this->fileStorageService->uploadFile(
                $request->file('cover'),
                'covers',
                disk: config('filesystems.cover_disk', 'public')
            );
        } catch (\Throwable $e) {
            $this->fileStorageService->rollback();
            throw $e;
        }
        $this->fileStorageService->commit();

        $result = $this->createBookAction->execute($data, $coverPath);

        return $this->successResponse('berhasil membuat buku', $result, null, 201);
    }

    public function update(string $id, UpdateBookRequest $request): JsonResponse
    {
        $data = $request->validated();

        $coverPath = '';
        if ($request->hasFile('cover')) {
            $this->fileStorageService->begin();
            try {
                $coverPath = $this->fileStorageService->uploadFile(
                    $request->file('cover'),
                    'covers',
                    disk: config('filesystems.cover_disk', 'public')
                );
            } catch (\Throwable $e) {
                $this->fileStorageService->rollback();
                throw $e;
            }
            $this->fileStorageService->commit();
        }

        $result = $this->updateBookAction->execute($id, $data, $coverPath);

        return $this->successResponse('berhasil mengupdate buku', $result);
    }

    public function delete(string $id): JsonResponse
    {
        $result = $this->deleteBookAction->execute($id);

        return $this->successResponse($result['message']);
    }
}