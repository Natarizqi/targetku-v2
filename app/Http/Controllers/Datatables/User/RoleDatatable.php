<?php

namespace App\Http\Controllers\Datatables\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Role;

use Yajra\DataTables\Facades\DataTables;

class RoleDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $role = Role::query()->withCount('permissions');

        return DataTables::of($role)
            ->addColumn('namaRole', fn ($role) => $role->name)
            ->addColumn('ubahDataUserLain', function ($role) {
                return $role->ubah_data_user_lain === 'ya'
                    ? '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success">Ya</span>'
                    : '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-secondary">Tidak</span>';
            })
            ->addColumn('lihatDataUserLain', function ($role) {
                return $role->lihat_data_user_lain === 'ya'
                    ? '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success">Ya</span>'
                    : '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-secondary">Tidak</span>';
            })
            ->addColumn('listPermission', fn ($role) => view('contents.user.rolePermissions.roles.customColumn.permission', compact('role')))
            ->addColumn('action', fn ($role) => view('contents.user.rolePermissions.roles.customColumn.action', compact('role')))
            ->rawColumns(['ubahDataUserLain', 'lihatDataUserLain', 'listPermission', 'action'])
            ->toJson();
    }
}
