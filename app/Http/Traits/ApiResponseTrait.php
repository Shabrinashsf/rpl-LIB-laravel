<?php

namespace App\Http\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponseTrait
{
    protected function successResponse(string $message, mixed $data = null, mixed $meta = null, int $statusCode = 200): JsonResponse
    {
        $response = [
            'status_code' => $statusCode,
            'success' => true,
            'message' => $message,
        ];
        if ($data !== null) {
            $response['data'] = $data;
        }
        if ($meta !== null) {
            $response['meta'] = $meta;
        }
        return response()->json($response, $statusCode);
    }

    protected function errorResponse(string $message, string $error, int $statusCode = 500, mixed $data = null): JsonResponse
    {
        $response = [
            'status_code' => $statusCode,
            'success' => false,
            'message' => $message,
            'error' => $error,
        ];
        if ($data !== null) {
            $response['data'] = $data;
        }
        return response()->json($response, $statusCode);
    }

    protected function paginatedResponse(string $message, mixed $data, mixed $meta): JsonResponse
    {
        return response()->json([
            'status_code' => 200,
            'success' => true,
            'message' => $message,
            'data' => $data,
            'meta' => $meta,
        ], 200);
    }
}