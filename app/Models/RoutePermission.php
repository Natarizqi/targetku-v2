<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoutePermission extends Model
{
    use HasFactory;

    protected $table = 'route_permission';

    protected $fillable = ['name', 'keterangan', 'type_web'];

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'permission_has_route_permission', 'route_permission_id', 'permission_id')->using(PermissionHasRoutePermission::class);
    }
}
