<?php

use App\Helpers\Helpers;

if (! function_exists('hitungAnggaranAktifitas')) {
    function hitungAnggaranAktifitas($data)
    {
        $helpers = new Helpers;

        return $helpers->hitungAnggaranAktifitas($data);
    }
}

if (! function_exists('progressPekerjaanAktifitas')) {
    function progressPekerjaanAktifitas($data)
    {
        $helpers = new Helpers;

        return $helpers->progressPekerjaanAktifitas($data);
    }
}

if (! function_exists('hitungPenggunaanAnggaranPekerjaan')) {
    function hitungPenggunaanAnggaranPekerjaan($data)
    {
        $helpers = new Helpers;

        return $helpers->hitungPenggunaanAnggaranPekerjaan($data);
    }
}

if (! function_exists('cacheGlobalData')) {
    function cacheGlobalData($user)
    {
        // Cache Role Permission User
        cache()->rememberForever('check-user-permission_' . $user->id, function () use ($user) {
            return DB::table('permissions')
                ->leftJoin('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                ->leftJoin('roles', 'roles.id', '=', 'role_has_permissions.role_id')
                ->leftJoin('model_has_roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->leftJoin('users', 'users.id', '=', 'model_has_roles.model_id')
                ->select('permissions.id', 'permissions.name as nama_permission', 'roles.name', 'roles.ubah_data_user_lain', 'roles.lihat_data_user_lain')
                ->where('users.id', $user->id)
                ->get();
        });

        // Cache Route Permission
        cache()->rememberForever('check-route-permission_' . $user->id, function () use ($user) {
            return DB::table('route_permission as route_permission')
                ->leftJoin('permission_has_route_permission', 'permission_has_route_permission.route_permission_id', '=', 'route_permission.id')
                ->leftJoin('permissions', 'permissions.id', '=', 'permission_has_route_permission.permission_id')
                ->leftJoin('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                ->leftJoin('roles', 'roles.id', '=', 'role_has_permissions.role_id')
                ->leftJoin('model_has_roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->leftJoin('users', 'users.id', '=', 'model_has_roles.model_id')
                ->select('permissions.id', 'permissions.name as nama_permission', 'roles.name', 'roles.ubah_data_user_lain', 'roles.lihat_data_user_lain', 'route_permission.name as route_permission')
                ->where('users.id', $user->id)
                ->get();
        });
    }
}
