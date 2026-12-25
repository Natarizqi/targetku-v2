<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;

use App\Http\Requests\User\PermissionRequest;
use App\Http\Requests\User\RoutePermissionPermissionRequest;

use App\Helpers\Helpers;

use App\Models\Permission;
use App\Models\RoutePermission;
use App\Models\GrupPermission;

class PermissionController extends Controller
{
    public $helpers;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['grupPermission'] = GrupPermission::all();

        return view('contents.user.rolePermissions.permissions.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PermissionRequest $request)
    {
        // Grup Permission
        $grupPermission = GrupPermission::where('id', $request->get('grupPermission'))->first();

        // Save Data
        $saveData = Permission::create([
            'name' => $request->get('namaPermission'),
            'grup_permission_id' => $request->get('grupPermission'),
        ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Permission Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Permission Gagal ditambahkan');

        return $response;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $permission = Permission::where('id', $id)
            ->first();

        $permission ?
            $response = $this->helpers->retunJson(200, 'Permission ditemukan', $permission) :
            $response = $this->helpers->retunJson(404, 'Permission tidak ditemukan');

        return $response;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PermissionRequest $request, $id)
    {
        // Grup Permission
        $grupPermission = GrupPermission::where('id', $request->get('grupPermission'))->first();

        // Update Data
        $saveData = Permission::where('id', $id)
            ->update([
                'name' => $request->get('namaPermission'),
                'grup_permission_id' => $request->get('grupPermission'),
            ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Permission Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Permission Gagal diupdate');

        return $response;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $permission = Permission::where('id', $id)->first();

        if ($permission) {
            $permission->destroy($id);

            $response = $this->helpers->retunJson(200, 'Permission Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Permission Gagal dihapus');
        }

        return $response;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeRoutePermission(RoutePermissionPermissionRequest $request, $id)
    {
        $permission = Permission::where('id', $id)->first();

        if (empty($permission)) {
            return $this->helpers->retunJson(400, 'Permission tidak ditemukan');
        }

        $saveData = $permission->routePermissions()->syncWithoutDetaching($request->get('routePermission'));

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Route Permission Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Route Permission Gagal ditambahkan');

        return $response;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyRoutePermission($id, $routePermission)
    {
        $permission = Permission::where('id', $id)->first();

        if ($permission) {
            $permission->routePermissions()->detach($routePermission);

            $response = $this->helpers->retunJson(200, 'Route Permission Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Route Permission Gagal dihapus');
        }

        return $response;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function listRoutePermission(Request $request)
    {
        $keyword = $request->get('search');

        $routePermission = RoutePermission::select('id as id', 'name as name')
            ->where(function ($query) use ($keyword) {
                $query->where('name', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('keterangan', 'LIKE', '%' . $keyword . '%');
            })
            ->get();

        $routePermission ?
            $response = $this->helpers->retunJson(200, 'List Grup Permission ditemukan', $routePermission) :
            $response = $this->helpers->retunJson(404, 'List Grup Permission tidak ditemukan');

        return $response;
    }
}
