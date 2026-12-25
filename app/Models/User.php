<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'is_aktif',
        'type_web'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'type_web',
        'user_id',
        'user_type'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function user()
    {
        return $this->morphTo(__FUNCTION__, 'user_type', 'user_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Daftar Query.
     *
     * @return \Illuminate\Http\Response
     */
    public function checkPermissionUser($user)
    {
        if (Cache::has('check-user-permission_' . $user)) {
            // Check Permission
            $dataCache = Cache::get('check-user-permission_' . $user);

            if ($dataCache) {
                return $dataCache->pluck('id');
            } else {
                return collect([]);
            }
        } else {
            // Recache Data
            $user = Auth::user();
            cacheGlobalData($user);

            // Check Permission
            $dataCache = Cache::get('check-user-permission_' . $user);

            if ($dataCache) {
                return $dataCache->pluck('id');
            } else {
                return collect([]);
            }
        }
    }

    public function checkPermissionUserCheckPermission($userId, $permission)
    {
        if (Cache::has('check-user-permission_' . $userId)) {
            // Check Permission
            return Cache::get('check-user-permission_' . $userId)->whereIn('nama_permission', $permission);
        } else {
            // Recache Data
            $user = Auth::user();
            cacheGlobalData($user);

            return Cache::get('check-user-permission_' . $userId)->whereIn('nama_permission', $permission);
        }
    }

    public function checkRoutePermission($userId, $routePermission)
    {
        if (Cache::has('check-route-permission_' . $userId)) {
            // Check Permission
            return Cache::get('check-route-permission_' . $userId)->whereIn('route_permission', $routePermission);
        } else {
            // Recache Data
            $user = Auth::user();
            cacheGlobalData($user);

            return Cache::get('check-route-permission_' . $userId)->whereIn('route_permission', $routePermission);
        }
    }
}
