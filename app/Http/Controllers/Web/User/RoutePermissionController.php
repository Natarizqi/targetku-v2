<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;

use App\Http\Requests\User\RoutePermissionRequest;

use App\Helpers\Helpers;

use App\Models\RoutePermission;

class RoutePermissionController extends Controller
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
        return view('contents.user.rolePermissions.routePermissions.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(RoutePermissionRequest $request)
    {
        // Save Data
        $saveData = RoutePermission::create([
            'name' => $request->get('permissionRoute'),
            'keterangan' => $request->get('keterangan'),
        ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Route Permission Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Route Permission Gagal ditambahkan');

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
        $routePermission = RoutePermission::where('id', $id)
            ->first();

        $routePermission ?
            $response = $this->helpers->retunJson(200, 'Route Permission ditemukan', $routePermission) :
            $response = $this->helpers->retunJson(404, 'Route Permission tidak ditemukan');

        return $response;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(RoutePermissionRequest $request, $id)
    {
        // Update Data
        $saveData = RoutePermission::where('id', $id)
            ->update([
                'name' => $request->get('permissionRoute'),
                'keterangan' => $request->get('keterangan'),
            ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Route Permission Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Route Permission Gagal diupdate');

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
        $routePermission = RoutePermission::where('id', $id)->first();

        if ($routePermission) {
            $routePermission->destroy($id);

            $response = $this->helpers->retunJson(200, 'Route Permission Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Route Permission Gagal dihapus');
        }

        return $response;
    }
}
