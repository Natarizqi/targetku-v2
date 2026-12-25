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

        if ($dataUser->user_type == 'App\Models\DataInstansi' || $dataUser->user_type == 'App\Models\DataManajemen') {
            if ($dataUser->user_type == 'App\Models\DataInstansi') {
                if (strtotime($dataUser->user->expired_date) < strtotime(date("Y-m-d"))) {
                    $message = 'Masa Subcribe Akun Instansi Anda Sudah Tidak Berlaku Lagi, Lakukan Update Subscription Untuk Mendapatkan Akses Kembali Atau Hubungi Jaya Institue Indonesia';
                    abort(403, $message);
                }
            } else {
                $instansi = $dataUser->user->load('instansiManajemen');

                if (strtotime($instansi->instansiManajemen->expired_date) < strtotime(date("Y-m-d"))) {
                    $message = 'Masa Subcribe Akun Anda Sudah Tidak Berlaku Lagi, Lakukan Update Subscription Untuk Mendapatkan Akses Kembali Atau Hubungi Jaya Institue Indonesia';
                    abort(403, $message);
                }
            }
        }

        return $next($request);
    }
}
