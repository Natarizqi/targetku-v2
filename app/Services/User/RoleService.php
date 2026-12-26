<?php

namespace App\Services\User;

use Illuminate\Support\Facades\DB;

use App\Models\Role;

class RoleService
{
    public function createRole(array $data): Role
    {
        $role = DB::transaction(function () use ($data) {
            $role = new Role;
            $role->name = $data['namaRole'];
            $role->ubah_data_user_lain = $data['ubahDataUserLain'];
            $role->lihat_data_user_lain = $data['lihatDataUserLain'];
            $role->save();

            return $role;
        });

        cache()->flush();

        return $role;
    }

    public function updateRole(int $id, array $data): ?Role
    {
        $role = Role::find($id);

        if (! $role) {
            return null;
        }

        DB::transaction(function () use ($role, $data) {
            $role->name = $data['namaRole'];
            $role->ubah_data_user_lain = $data['ubahDataUserLain'];
            $role->lihat_data_user_lain = $data['lihatDataUserLain'];
            $role->save();
        });

        cache()->flush();

        return $role;
    }

    public function deleteRole(int $id): bool
    {
        $role = Role::find($id);

        if (! $role) {
            return false;
        }

        DB::transaction(fn () => $role->delete());
        cache()->flush();

        return true;
    }

    public function syncPermissions(int $roleId, ?array $permissions): bool
    {
        $role = Role::find($roleId);

        if (! $role) {
            return false;
        }

        DB::transaction(fn () => $role->syncPermissions($permissions ?: []));
        cache()->flush();

        return true;
    }
}
