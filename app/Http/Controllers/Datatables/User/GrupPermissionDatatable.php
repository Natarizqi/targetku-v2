<?php

namespace App\Http\Controllers\Datatables\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\GrupPermission;

use Yajra\DataTables\Facades\DataTables;

class GrupPermissionDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $grupPermission = GrupPermission::query()->withCount('permissions');

        return DataTables::of($grupPermission)
            ->addColumn('namaGrupPermission', fn ($grupPermission) => $grupPermission->name)
            ->addColumn('jumlahPermission', function ($grupPermission) {
                $count = (int) ($grupPermission->permissions_count ?? 0);
                $badgeClass = $count > 0 ? 'kt-badge-light kt-badge-primary' : 'kt-badge-light kt-badge-secondary';

                return '<span class="kt-badge kt-badge-sm ' . $badgeClass . '">' . $count . ' Permission</span>';
            })
            ->addColumn('action', fn ($grupPermission) => view('contents.user.rolePermissions.grupPermission.customColumn.action', compact('grupPermission')))
            ->rawColumns(['jumlahPermission', 'action'])
            ->toJson();
    }
}
