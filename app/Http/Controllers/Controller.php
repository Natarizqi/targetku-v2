<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;

use App\Helpers\Helpers;

class Controller extends BaseController
{
    use AuthorizesRequests;
    use ValidatesRequests;

    protected function helpers(): Helpers
    {
        return Helpers::instance();
    }

    protected function jsonResponse(int $code, string $message, mixed $data = null): JsonResponse
    {
        return response()->json([
            'code' => $code,
            'message' => $message,
            'response' => $data,
        ], $code);
    }

    protected function jsonSuccess(string $message, mixed $data = null): JsonResponse
    {
        return $this->jsonResponse(200, $message, $data);
    }

    protected function jsonError(string $message, int $code = 400, mixed $data = null): JsonResponse
    {
        return $this->jsonResponse($code, $message, $data);
    }
}
