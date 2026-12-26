<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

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
        return $this->hasMany(self::class, 'parent_menu');
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_menu');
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

    /**
     * Load entire menu tree in a single eager-loaded query instead of recursive N+1 queries.
     *
     * @return array<int, self>
     */
    public static function buildMenuTree(): array
    {
        $all = self::with(['permissions', 'parent'])
            ->orderByRaw('CAST(urutan AS UNSIGNED) ASC')
            ->orderBy('updated_at', 'asc')
            ->get();

        $grouped = $all->groupBy(fn (self $item) => $item->parent_menu === null ? '__root__' : (string) $item->parent_menu);
        $result = [];

        $walk = function (string $key, int $depth) use (&$walk, &$result, $grouped): void {
            /** @var Collection<int, self> $nodes */
            $nodes = $grouped->get($key, collect());

            foreach ($nodes as $node) {
                $node->setAttribute('tree_depth', $depth);
                $result[] = $node;
                $walk((string) $node->id, $depth + 1);
            }
        };

        $walk('__root__', 0);

        return $result;
    }

    public function menuTree($parent = null, $user_tree_array = '', int $depth = 0)
    {
        if ($parent === null && ! is_array($user_tree_array) && $depth === 0) {
            return self::buildMenuTree();
        }

        if (! is_array($user_tree_array)) {
            $user_tree_array = [];
        }

        $sql = self::where('parent_menu', $parent)
            ->with(['permissions', 'parent'])
            ->orderByRaw('CAST(urutan AS UNSIGNED) ASC')
            ->orderBy('updated_at', 'asc')
            ->get();

        foreach ($sql as $v) {
            $v->setAttribute('tree_depth', $depth);
            $user_tree_array[] = $v;
            $user_tree_array = $this->menuTree($v->id, $user_tree_array, $depth + 1);
        }

        return $user_tree_array;
    }

    public function syncParentPermissions($parentMenu): bool
    {
        $parent = self::with('children.permissions')->find($parentMenu);

        if (! $parent) {
            return false;
        }

        $permissionIds = $parent->children
            ->flatMap(fn (self $child) => $child->permissions->pluck('id'))
            ->unique()
            ->values()
            ->all();

        $parent->permissions()->sync($permissionIds);

        return true;
    }
}
