<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use App\Services\Auth\LocalCaptchaService;

class CaptchaController extends Controller
{
    public function __construct(
        private readonly LocalCaptchaService $localCaptcha
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        return response()
            ->json(['image' => $this->localCaptcha->generateDataUri($request)])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }
}
