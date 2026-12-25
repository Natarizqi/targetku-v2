<?php

namespace App\Http\Controllers\Datatables\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RoutePermission;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class RoutePermissionDatatable extends Controller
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
        $routePermission = RoutePermission::query();

        return DataTables::of($routePermission)
            ->addColumn('url', function ($routePermission) {
                return $routePermission->name;
            })
            ->addColumn('keteranganUrl', function ($routePermission) {
                return $routePermission->keterangan;
            })
            ->addColumn('action', function ($routePermission) {
                return view('contents.user.rolePermissions.routePermissions.customColumn.action', \compact('routePermission'));
            })
            ->toJson();
    }
}