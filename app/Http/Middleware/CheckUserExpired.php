<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;

use App\Support\Tenancy\TenantContext;

use Carbon\Carbon;
use Closure;

class CheckUserExpired
{
    public function handle(Request $request, Closure $next)
    {
        $tenant = TenantContext::current();

        if ($tenant->shouldScope()) {
            $expiredDate = $tenant->expiredDate();

            if ($expiredDate && Carbon::parse($expiredDate)->endOfDay()->isPast()) {
                $tgl = Carbon::parse($expiredDate)->translatedFormat('d M Y');
                $message = "Masa langganan (Subscribe) instansi Anda telah berakhir pada {$tgl}. Silakan lakukan perpanjangan langganan atau hubungi tim Jaya Institute Indonesia untuk mengaktifkan akses kembali.";
                abort(403, $message);
            }
        }

        return $next($request);
    }
}
