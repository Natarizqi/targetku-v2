<?php

namespace App\Http\Controllers\Datatables\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Permission;

use Yajra\DataTables\Facades\DataTables;

class PermissionDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $permission = Permission::with('grupPermissions')
            ->withCount('routePermissions')
            ->when($request->filled('grupPermissionId'), function ($query) use ($request) {
                $query->where('grup_permission_id', $request->input('grupPermissionId'));
            });

        return DataTables::of($permission)
            ->addColumn('namaPermission', fn ($permission) => $permission->name)
            ->addColumn('grupPermission', fn ($permission) => view('contents.user.rolePermissions.permissions.customColumn.grupPermission', compact('permission')))
            ->addColumn('listRoutePermission', fn ($permission) => view('contents.user.rolePermissions.permissions.customColumn.routePermission', compact('permission')))
            ->addColumn('action', fn ($permission) => view('contents.user.rolePermissions.permissions.customColumn.action', compact('permission')))
            ->rawColumns(['grupPermission', 'listRoutePermission', 'action'])
            ->toJson();
    }
}
