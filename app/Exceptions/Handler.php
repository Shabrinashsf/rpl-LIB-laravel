<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e): JsonResponse
    {
        if ($e instanceof DomainException) {
            return $e->render($request);
        }

        if ($e instanceof ValidationException) {
            return response()->json([
                'status_code' => 422,
                'success' => false,
                'message' => 'Validation failed',
                'error' => $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        }

        if ($e instanceof AuthenticationException) {
            return response()->json([
                'status_code' => 401,
                'success' => false,
                'message' => 'failed to process request',
                'error' => 'token not valid',
            ], 401);
        }

        if ($e instanceof ModelNotFoundException) {
            return response()->json([
                'status_code' => 404,
                'success' => false,
                'message' => 'failed to process request',
                'error' => 'record not found',
            ], 404);
        }

        if ($e instanceof NotFoundHttpException) {
            return response()->json([
                'status_code' => 404,
                'success' => false,
                'message' => 'Route Not Found',
            ], 404);
        }

        return response()->json([
            'status_code' => 500,
            'success' => false,
            'message' => 'failed to process request',
            'error' => $e->getMessage(),
        ], 500);
    }
}