<?php

namespace App\Http\Controllers;

use App\Http\Traits\ApiResponseTrait;
use App\Services\FileStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController
{
    use ApiResponseTrait;

    public function __construct(
        private FileStorageService $fileStorageService,
    ) {}

    public function serve(Request $request, string $path): JsonResponse
    {
        $localDisk = Storage::disk('public');

        if (!$localDisk->exists($path)) {
            return $this->errorResponse('file not found', 'file not found', 404);
        }

        $mimeType = $localDisk->mimeType($path);

        if (str_starts_with($mimeType, 'image/')) {
            $file = $localDisk->get($path);
            return response($file, 200)->header('Content-Type', $mimeType);
        }

        return response()->streamDownload(
            fn () => print($localDisk->get($path)),
            basename($path),
            ['Content-Type' => $mimeType]
        );
    }
}