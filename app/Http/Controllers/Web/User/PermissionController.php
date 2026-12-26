<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;
use App\Http\Requests\User\PermissionRequest;
use App\Http\Requests\User\RoutePermissionPermissionRequest;

use App\Models\GrupPermission;
use App\Models\Permission;
use App\Models\RoutePermission;

class PermissionController extends Controller
{
    public Helpers $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        $data['grupPermission'] = GrupPermission::orderBy('name')->get();
        $data['allRoutePermissions'] = RoutePermission::orderBy('name')->get(['id', 'name', 'keterangan']);

        return view('contents.user.rolePermissions.permissions.index', $data);
    }

    public function store(PermissionRequest $request)
    {
        $saveData = DB::transaction(fn () => Permission::create([
            'name' => $request->get('namaPermission'),
            'grup_permission_id' => $request->get('grupPermission'),
        ]));

        cache()->flush();

        return $saveData
            ? $this->helpers->retunJson(200, 'Permission berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Permission gagal ditambahkan');
    }

    public function edit($id)
    {
        $permission = Permission::find($id);

        return $permission
            ? $this->helpers->retunJson(200, 'Permission ditemukan', $permission)
            : $this->helpers->retunJson(404, 'Permission tidak ditemukan');
    }

    public function update(PermissionRequest $request, $id)
    {
        $saveData = DB::transaction(fn () => Permission::where('id', $id)->update([
            'name' => $request->get('namaPermission'),
            'grup_permission_id' => $request->get('grupPermission'),
        ]));

        cache()->flush();

        return $saveData
            ? $this->helpers->retunJson(200, 'Permission berhasil diupdate')
            : $this->helpers->retunJson(400, 'Permission gagal diupdate');
    }

    public function destroy($id)
    {
        $permission = Permission::find($id);

        if ($permission) {
            DB::transaction(fn () => $permission->delete());
            cache()->flush();

            return $this->helpers->retunJson(200, 'Permission berhasil dihapus');
        }

        return $this->helpers->retunJson(400, 'Permission gagal dihapus');
    }

    public function storeRoutePermission(RoutePermissionPermissionRequest $request, $id)
    {
        $permission = Permission::find($id);

        if (! $permission) {
            return $this->helpers->retunJson(400, 'Permission tidak ditemukan');
        }

        DB::transaction(fn () => $permission->routePermissions()->syncWithoutDetaching($request->get('routePermission')));
        cache()->flush();

        return $this->helpers->retunJson(200, 'Route Permission berhasil ditambahkan');
    }

    public function destroyRoutePermission($id, $routePermission)
    {
        $permission = Permission::find($id);

        if ($permission) {
            DB::transaction(fn () => $permission->routePermissions()->detach($routePermission));
            cache()->flush();

            return $this->helpers->retunJson(200, 'Route Permission berhasil dihapus');
        }

        return $this->helpers->retunJson(400, 'Route Permission gagal dihapus');
    }

    public function listRoutePermission(Request $request)
    {
        $keyword = (string) $request->get('search', '');

        $routePermission = RoutePermission::select('id', 'name', 'keterangan')
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where('name', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('keterangan', 'LIKE', '%' . $keyword . '%');
            })
            ->orderBy('name')
            ->get();

        return $this->helpers->retunJson(200, 'List Route Permission ditemukan', $routePermission);
    }
}
