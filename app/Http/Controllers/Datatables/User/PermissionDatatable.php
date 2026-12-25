<?php

namespace App\Http\Controllers\Datatables\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Permission;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class PermissionDatatable extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {

    }

    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $permission = Permission::with('grupPermissions');

        return DataTables::of($permission)
            ->addColumn('namaPermission', function ($permission) {
                return $permission->name;
            })
            ->addColumn('grupPermission', function ($permission) {
                return view('contents.user.rolePermissions.permissions.customColumn.grupPermission', \compact('permission'));
            })
            ->addColumn('listRoutePermission', function ($permission) {
                return view('contents.user.rolePermissions.permissions.customColumn.routePermission', \compact('permission'));
            })
            ->addColumn('action', function ($permission) {
                return view('contents.user.rolePermissions.permissions.customColumn.action', \compact('permission'));
            })
            ->toJson();
    }
}