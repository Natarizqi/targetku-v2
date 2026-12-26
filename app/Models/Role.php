<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

use Spatie\Permission\Models\Role as RoleMain;

class Role extends RoleMain
{
    public function getAllRoleJoinPermission()
    {
        $role = $this->with([
            'permissions' => function ($query) {
                return $query->select(DB::raw('
                    UPPER(SUBSTRING(name, 1, LOCATE(".", name)-1)) as groupPermission, 
                    name as namaPermission, 
                    id as idPermission,
                    keterangan as keterangan
                '));
            },
        ])->get();

        return $role;
    }
}
