<?php

namespace App\Http\Controllers\Datatables\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GrupPermission;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class GrupPermissionDatatable extends Controller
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
        $grupPermission = GrupPermission::query();

        return DataTables::of($grupPermission)
            ->addColumn('namaGrupPermission', function ($grupPermission) {
                return $grupPermission->name;
            })
            ->addColumn('action', function ($grupPermission) {
                return view('contents.user.rolePermissions.grupPermission.customColumn.action', \compact('grupPermission'));
            })
            ->toJson();
    }
}