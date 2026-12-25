<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission as PermissionMain;

class Permission extends PermissionMain
{
    public function routePermissions()
    {
        return $this->belongsToMany(RoutePermission::class, 'permission_has_route_permission', 'permission_id', 'route_permission_id')->using(PermissionHasRoutePermission::class);
    }

    public function grupPermissions()
    {
        return $this->belongsTo(GrupPermission::class, 'grup_permission_id', 'id');
    }
}