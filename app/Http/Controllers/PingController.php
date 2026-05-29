<?php

namespace App\Http\Controllers;

use App\Http\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PingController
{
    use ApiResponseTrait;

    public function ping(): JsonResponse
    {
        return response()->json(['message' => 'aku sehat, kamu kangen?']);
    }
}