<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Carbon\Carbon;
use Closure;

class CheckUserExpired
{
    public function handle(Request $request, Closure $next)
    {
        $dataUser = Auth::user();

        if ($dataUser && in_array($dataUser->user_type, ['App\Models\DataInstansi', 'App\Models\DataManajemen'], true)) {
            $dataUser->loadMissing('user');

            if ($dataUser->user_type === 'App\Models\DataInstansi') {
                $expiredDate = $dataUser->user?->expired_date;
            } else {
                $manajemen = $dataUser->user?->loadMissing('instansiManajemen');
                $expiredDate = $manajemen?->instansiManajemen?->expired_date;
            }

            if ($expiredDate && Carbon::parse($expiredDate)->endOfDay()->isPast()) {
                $tgl = Carbon::parse($expiredDate)->translatedFormat('d M Y');
                $message = "Masa langganan (Subscribe) instansi Anda telah berakhir pada {$tgl}. Silakan lakukan perpanjangan langganan atau hubungi tim Jaya Institute Indonesia untuk mengaktifkan akses kembali.";
                abort(403, $message);
            }
        }

        return $next($request);
    }
}
