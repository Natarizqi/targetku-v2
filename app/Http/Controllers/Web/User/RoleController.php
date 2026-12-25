<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;

use App\Http\Requests\User\RoleRequest;

use App\Helpers\Helpers;

use App\Models\Role;
use App\Models\GrupPermission;

class RoleController extends Controller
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
        $data['listPermission'] = GrupPermission::with('permissions')->get();

        return view('contents.user.rolePermissions.roles.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(RoleRequest $request)
    {
        // Save Data
        $saveRole = new Role;

        $saveRole->name = $request->get('namaRole');
        $saveRole->ubah_data_user_lain = $request->get('ubahDataUserLain');
        $saveRole->lihat_data_user_lain = $request->get('lihatDataUserLain');

        $saveData = $saveRole->save();

        // Reset Cache
        cache()->flush();

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Role Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Role Gagal ditambahkan');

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
        $role = Role::where('id', $id)
            ->first();

        $role ?
            $response = $this->helpers->retunJson(200, 'Role ditemukan', $role) :
            $response = $this->helpers->retunJson(404, 'Role tidak ditemukan');

        return $response;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(RoleRequest $request, $id)
    {
        // Save Data
        $saveRole = Role::where('id', $id)->first();

        $saveRole->name = $request->get('namaRole');
        $saveRole->ubah_data_user_lain = $request->get('ubahDataUserLain');
        $saveRole->lihat_data_user_lain = $request->get('lihatDataUserLain');

        $saveData = $saveRole->update();

        // Reset Cache
        cache()->flush();

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Role Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Role Gagal diupdate');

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
        $role = Role::where('id', $id)->first();

        if ($role) {
            $role->destroy($id);

            // Reset Cache
            cache()->flush();

            $response = $this->helpers->retunJson(200, 'Role Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Role Gagal dihapus');
        }

        return $response;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeRolePermission(Request $request, $id)
    {
        $role = Role::where('id', $id)->first();

        if (empty($role)) {
            return $this->helpers->retunJson(400, 'Role tidak ditemukan');
        }

        $saveData = $role->syncPermissions($request->get('permission') ? $request->get('permission') : null);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Role Permission Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Role Permission Gagal ditambahkan');

        return $response;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function listPermission($id)
    {
        $role = Role::where('id', $id)
            ->with('permissions')
            ->first();

        $role ?
            $response = $this->helpers->retunJson(200, 'List Permission ditemukan', $role->permissions) :
            $response = $this->helpers->retunJson(404, 'List Permission tidak ditemukan');

        return $response;
    }
}
