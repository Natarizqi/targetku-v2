<?php

namespace App\Http\Controllers\Datatables\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\RoutePermission;

use Yajra\DataTables\Facades\DataTables;

class RoutePermissionDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $routePermission = RoutePermission::query()->withCount('permissions');

        return DataTables::of($routePermission)
            ->addColumn('url', function ($routePermission) {
                return '<code class="text-xs font-mono px-1.5 py-0.5 rounded bg-accent/60 text-foreground">' . e($routePermission->name) . '</code>';
            })
            ->addColumn('keteranganUrl', fn ($routePermission) => $routePermission->keterangan ?: '-')
            ->addColumn('jumlahPermission', function ($routePermission) {
                $count = (int) ($routePermission->permissions_count ?? 0);
                $badgeClass = $count > 0 ? 'kt-badge-light kt-badge-primary' : 'kt-badge-light kt-badge-warning';

                return '<span class="kt-badge kt-badge-sm ' . $badgeClass . '">' . $count . ' Permission</span>';
            })
            ->addColumn('action', fn ($routePermission) => view('contents.user.rolePermissions.routePermissions.customColumn.action', compact('routePermission')))
            ->rawColumns(['url', 'jumlahPermission', 'action'])
            ->toJson();
    }
}
