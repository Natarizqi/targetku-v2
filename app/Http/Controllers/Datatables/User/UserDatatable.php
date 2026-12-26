<?php

namespace App\Http\Controllers\Datatables\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;

use Yajra\DataTables\Facades\DataTables;

class UserDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $user = User::with('roles')
            ->when($request->filled('roleId'), function ($query) use ($request) {
                $query->whereHas('roles', fn ($q) => $q->where('roles.id', $request->input('roleId')));
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('is_aktif', $request->input('status'));
            });

        return DataTables::of($user)
            ->addColumn('username', fn ($user) => $user->username)
            ->addColumn('nama', fn ($user) => $user->name)
            ->addColumn('status', fn ($user) => view('contents.user.users.customColumn.isAktif', compact('user')))
            ->addColumn('role', fn ($user) => view('contents.user.users.customColumn.role', compact('user')))
            ->addColumn('action', fn ($user) => view('contents.user.users.customColumn.action', compact('user')))
            ->rawColumns(['status', 'role', 'action'])
            ->toJson();
    }
}
