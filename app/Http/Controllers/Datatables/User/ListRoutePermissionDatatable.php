<?php

namespace App\Http\Controllers\Datatables\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Permission;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class ListRoutePermissionDatatable extends Controller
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
    public function __invoke(Request $request, $id)
    {
        $permission = Permission::where('id', $id)->first();
        $routePermission = $permission->routePermissions()->get();

        return DataTables::of($routePermission)
            ->addColumn('url', function ($routePermission) {
                return $routePermission->name;
            })
            ->addColumn('keteranganUrl', function ($routePermission) {
                return $routePermission->keterangan;
            })
            ->addColumn('action', function ($routePermission) {
                return view('contents.user.rolePermissions.permissions.customColumn.actionRoutePermission', \compact('routePermission'));
            })
            ->toJson();
    }
}