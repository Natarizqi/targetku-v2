<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Models\RoutePermission;
use App\Models\User;

class CheckUserExpired
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $dataUser = Auth::user();

        if ($dataUser && in_array($dataUser->user_type, ['App\Models\DataInstansi', 'App\Models\DataManajemen'], true)) {
            $dataUser->loadMissing('user');

            if ($dataUser->user_type === 'App\Models\DataInstansi') {
                $expiredDate = $dataUser->user?->expired_date;
                if ($expiredDate && strtotime($expiredDate) < strtotime(date('Y-m-d'))) {
                    $message = 'Masa Subcribe Akun Instansi Anda Sudah Tidak Berlaku Lagi, Lakukan Update Subscription Untuk Mendapatkan Akses Kembali Atau Hubungi Jaya Institue Indonesia';
                    abort(403, $message);
                }
            } else {
                $instansi = $dataUser->user?->loadMissing('instansiManajemen');
                $expiredDate = $instansi?->instansiManajemen?->expired_date;

                if ($expiredDate && strtotime($expiredDate) < strtotime(date('Y-m-d'))) {
                    $message = 'Masa Subcribe Akun Anda Sudah Tidak Berlaku Lagi, Lakukan Update Subscription Untuk Mendapatkan Akses Kembali Atau Hubungi Jaya Institue Indonesia';
                    abort(403, $message);
                }
            }
        }

        return $next($request);
    }
}
