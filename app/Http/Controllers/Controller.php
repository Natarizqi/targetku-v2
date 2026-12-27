<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

use App\Helpers\Helpers;
use App\Support\Tenancy\TenantContext;

class Controller extends BaseController
{
    use AuthorizesRequests;
    use ValidatesRequests;

    protected function helpers(): Helpers
    {
        return Helpers::instance();
    }

    protected function isSuperAdmin(): bool
    {
        return TenantContext::current()->isSuperAdmin();
    }

    /**
     * Kunci instansi_id untuk user non-Admin agar tidak dapat dimanipulasi lewat request.
     * Untuk Super Admin, baca dari key request yang diberikan.
     */
    protected function resolveInstansiId(Request $request, string $key = 'instansiId', bool $nullable = false): ?int
    {
        $tenant = TenantContext::current();

        if (! $tenant->isSuperAdmin()) {
            $instansiId = $tenant->instansiId();

            if ($instansiId === null && ! $nullable) {
                abort(403, 'Akun Anda tidak terhubung ke instansi yang valid.');
            }

            return $instansiId;
        }

        $value = $request->input($key);

        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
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
