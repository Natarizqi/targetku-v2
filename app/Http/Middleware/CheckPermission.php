<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;

use App\Models\RoutePermission;
use App\Models\User;

class CheckPermission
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
        $userLogin = Auth::user();

        if ($userLogin->is_aktif != 'aktif') {
            abort('403', 'Anda Tidak punya akses ke halaman ini. Akun anda belum disetujui');
        }

        $action = Route::currentRouteName();

        if ($action == null) {
            abort('404');
        }

        $dataUser = new User;
        $permission = $dataUser->checkRoutePermission($userLogin->id, $action);

        if ($permission == null) {
            abort('403', 'Anda Tidak punya akses ke halaman ini');
        }

        $cekPermission = $dataUser->checkPermissionUserCheckPermission($userLogin->id, $permission->pluck('nama_permission'));

        if ($cekPermission->isEmpty()) {
            abort('403', 'Anda Tidak punya akses ke halaman ini');
        }

        return $next($request);
    }
}
