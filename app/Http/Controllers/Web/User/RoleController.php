<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Helpers\Helpers;
use App\Http\Requests\User\RoleRequest;
use App\Services\User\RoleService;

use App\Models\GrupPermission;
use App\Models\Role;

class RoleController extends Controller
{
    public Helpers $helpers;

    public function __construct(private readonly RoleService $roleService)
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        $data['listPermission'] = GrupPermission::with(['permissions' => fn ($q) => $q->orderBy('name')])
            ->orderBy('name')
            ->get();

        return view('contents.user.rolePermissions.roles.index', $data);
    }

    public function store(RoleRequest $request)
    {
        $role = $this->roleService->createRole($request->only([
            'namaRole',
            'ubahDataUserLain',
            'lihatDataUserLain',
        ]));

        return $role
            ? $this->helpers->retunJson(200, 'Role berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Role gagal ditambahkan');
    }

    public function edit($id)
    {
        $role = Role::find($id);

        return $role
            ? $this->helpers->retunJson(200, 'Role ditemukan', $role)
            : $this->helpers->retunJson(404, 'Role tidak ditemukan');
    }

    public function update(RoleRequest $request, $id)
    {
        $role = $this->roleService->updateRole((int) $id, $request->only([
            'namaRole',
            'ubahDataUserLain',
            'lihatDataUserLain',
        ]));

        return $role
            ? $this->helpers->retunJson(200, 'Role berhasil diupdate')
            : $this->helpers->retunJson(400, 'Role gagal diupdate');
    }

    public function destroy($id)
    {
        $deleted = $this->roleService->deleteRole((int) $id);

        return $deleted
            ? $this->helpers->retunJson(200, 'Role berhasil dihapus')
            : $this->helpers->retunJson(400, 'Role gagal dihapus');
    }

    public function storeRolePermission(Request $request, $id)
    {
        $synced = $this->roleService->syncPermissions((int) $id, $request->input('permission'));

        return $synced
            ? $this->helpers->retunJson(200, 'Permission role berhasil diperbarui')
            : $this->helpers->retunJson(400, 'Role tidak ditemukan');
    }

    public function listPermission($id)
    {
        $role = Role::with('permissions')->find($id);

        return $role
            ? $this->helpers->retunJson(200, 'List Permission ditemukan', $role->permissions)
            : $this->helpers->retunJson(404, 'List Permission tidak ditemukan');
    }
}
