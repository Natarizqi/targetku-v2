<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

use App\Support\Tenancy\TenantContext;

use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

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
        'type_web',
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
        'user_type',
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

    public function checkPermissionUser($userId)
    {
        if (! Cache::has('check-user-permission_' . $userId)) {
            $authUser = Auth::user();

            if (! $authUser) {
                return collect([]);
            }

            cacheGlobalData($authUser);
        }

        $dataCache = Cache::get('check-user-permission_' . $userId);

        return $dataCache ? $dataCache->pluck('id') : collect([]);
    }

    public function checkPermissionUserCheckPermission($userId, $permission)
    {
        if (! Cache::has('check-user-permission_' . $userId)) {
            $authUser = Auth::user();

            if (! $authUser) {
                return collect([]);
            }

            cacheGlobalData($authUser);
        }

        $dataCache = Cache::get('check-user-permission_' . $userId);

        return $dataCache ? $dataCache->whereIn('nama_permission', $permission) : collect([]);
    }

    public function checkRoutePermission($userId, $routePermission)
    {
        if (! Cache::has('check-route-permission_' . $userId)) {
            $authUser = Auth::user();

            if (! $authUser) {
                return collect([]);
            }

            cacheGlobalData($authUser);
        }

        $dataCache = Cache::get('check-route-permission_' . $userId);

        return $dataCache ? $dataCache->whereIn('route_permission', $routePermission) : collect([]);
    }

    public function isSuperAdmin(): bool
    {
        return TenantContext::current()->isSuperAdmin($this);
    }

    public function currentInstansiId(): ?int
    {
        return TenantContext::current()->instansiId($this);
    }

    public function canAccessRoute(string $routeName): bool
    {
        if (! Route::has($routeName)) {
            return false;
        }

        $routePerms = $this->checkRoutePermission($this->id, [$routeName]);

        if ($routePerms->isEmpty()) {
            return false;
        }

        return $this->checkPermissionUserCheckPermission($this->id, $routePerms->pluck('nama_permission'))->isNotEmpty();
    }
}
