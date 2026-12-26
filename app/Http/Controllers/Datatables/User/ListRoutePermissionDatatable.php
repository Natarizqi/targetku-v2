<?php

namespace App\Http\Controllers\Datatables\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Permission;

use Yajra\DataTables\Facades\DataTables;

class ListRoutePermissionDatatable extends Controller
{
    public function __invoke(Request $request, $id)
    {
        $permission = Permission::find($id);
        $routePermission = $permission ? $permission->routePermissions()->orderBy('name')->get() : collect();

        return DataTables::of($routePermission)
            ->addColumn('url', function ($routePermission) {
                return '<code class="text-xs font-mono px-1.5 py-0.5 rounded bg-accent/60 text-foreground">' . e($routePermission->name) . '</code>';
            })
            ->addColumn('keteranganUrl', fn ($routePermission) => $routePermission->keterangan ?: '-')
            ->addColumn('action', fn ($routePermission) => view('contents.user.rolePermissions.permissions.customColumn.actionRoutePermission', compact('routePermission')))
            ->rawColumns(['url', 'action'])
            ->toJson();
    }
}
