<?php

namespace App\Http\Controllers\Datatables\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class RoleDatatable extends Controller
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
        $role = Role::query();

        return DataTables::of($role)
            ->addColumn('namaRole', function ($role) {
                return $role->name;
            })
            ->addColumn('ubahDataUserLain', function ($role) {
                return $role->ubah_data_user_lain == 'ya' ? 'Ya' : 'Tidak';
            })
            ->addColumn('lihatDataUserLain', function ($role) {
                return $role->lihat_data_user_lain == 'ya' ? 'Ya' : 'Tidak';
            })
            ->addColumn('listPermission', function ($role) {
                return view('contents.user.rolePermissions.roles.customColumn.permission', \compact('role'));
            })
            ->addColumn('action', function ($role) {
                return view('contents.user.rolePermissions.roles.customColumn.action', \compact('role'));
            })
            ->toJson();
    }
}