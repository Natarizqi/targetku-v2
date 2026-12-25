<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Auth;

class Menu extends Model
{
    protected $table = 'menu';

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
            return $query->whereHas('permissions', function($query) use ($permissions) {
                                $query->whereIn('permissions.id', $permissions);
                            })
                            ->orWhere('section_menu', 1)
                            ->orderBy('section_menu', 'desc');    
        }
    }

    public function menuTree($parent = null, $user_tree_array = '') 
    {
        if (!is_array($user_tree_array))
        $user_tree_array = array();
     
        $sql = $this::where('parent_menu', $parent)
                    ->with(['permissions', 'parent'])
                    ->orderBy('section_menu', 'desc')
                    ->orderBy('urutan', 'asc')
                    ->orderBy('updated_at', 'asc')
                    ->get();

        if (!empty($sql)) {
            foreach ($sql as $v) {
                $user_tree_array[] = $v;
                $user_tree_array = $this->menuTree($v->id, $user_tree_array);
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