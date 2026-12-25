<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Auth;

class Menu extends Model
{
    protected $table = 'menu';

    protected $fillable = [
        'nama_menu',
        'url',
        'url_param',
        'icon',
        'parent_menu',
        'section_menu',
        'permission',
        'urutan',
    ];

    public function children()
    {
        return $this->hasMany($this, 'parent_menu');
    }

    public function parent()
    {
        return $this->belongsTo($this, 'parent_menu');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    public function scopeCheckPermission($query, $permissions = null)
    {
        if ($permissions) {
            return $query->where(function ($subQuery) use ($permissions) {
                $subQuery->whereHas('permissions', function ($query) use ($permissions) {
                    $query->whereIn('permissions.id', $permissions);
                })
                ->orWhere('section_menu', 1);
            });
        }

        return $query;
    }

    public function menuTree($parent = null, $user_tree_array = '', int $depth = 0)
    {
        if (! is_array($user_tree_array)) {
            $user_tree_array = [];
        }

        $sql = $this::where('parent_menu', $parent)
            ->with(['permissions', 'parent'])
            ->orderByRaw('CAST(urutan AS UNSIGNED) ASC')
            ->orderBy('updated_at', 'asc')
            ->get();

        if (! empty($sql)) {
            foreach ($sql as $v) {
                $v->setAttribute('tree_depth', $depth);
                $user_tree_array[] = $v;
                $user_tree_array = $this->menuTree($v->id, $user_tree_array, $depth + 1);
            }
        }

        return $user_tree_array;
    }

    public function syncParentPermissions($parentMenu)
    {
        // Get Data Parent Current
        $parent = $this->where('id', $parentMenu)->with([
            'children' => function($query) {
                return $query->with('permissions');
            }
            ])->first();

        $listPermission = collect([]);
        foreach ($parent->children()->get() as $k => $v) {
            $listPermissionSaatIni = $v->permissions()->get()->pluck('id');

            if ($listPermission->isEmpty()) {
                $listPermission = $listPermissionSaatIni;
            } else {
                foreach ($listPermissionSaatIni as $x) {
                    $listPermission->push($x);
                }
            }
        }

        $parent->permissions()->sync($listPermission);

        return true;
    }
}