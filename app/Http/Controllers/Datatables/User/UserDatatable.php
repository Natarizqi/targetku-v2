<?php

namespace App\Http\Controllers\Datatables\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class UserDatatable extends Controller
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
        $user = User::with('roles');

        return DataTables::of($user)
            ->addColumn('username', function ($user) {
                return $user->username;
            })
            ->addColumn('nama', function ($user) {
                return $user->name;
            })
            ->addColumn('status', function ($user) {
                return view('contents.user.users.customColumn.isAktif', \compact('user'));
            })
            ->addColumn('role', function ($user) {
                return view('contents.user.users.customColumn.role', \compact('user'));
            })
            ->addColumn('action', function ($user) {
                return view('contents.user.users.customColumn.action', \compact('user'));
            })
            ->toJson();
    }
}