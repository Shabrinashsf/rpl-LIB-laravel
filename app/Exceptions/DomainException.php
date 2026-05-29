<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DomainException extends Exception
{
    private string $userMessage;

    public function __construct(string $userMessage, string $errorDetail = '', int $statusCode = 400)
    {
        $this->userMessage = $userMessage;
        parent::__construct($errorDetail ?: $userMessage, $statusCode);
    }

    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'status_code' => $this->getCode(),
            'success' => false,
            'message' => $this->userMessage,
            'error' => $this->getMessage() ?: $this->userMessage,
        ], $this->getCode());
    }
}