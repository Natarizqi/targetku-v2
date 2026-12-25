<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;

use App\Http\Requests\User\GrupPermissionRequest;

use App\Helpers\Helpers;

use App\Models\GrupPermission;

class GrupPermissionController extends Controller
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
        return view('contents.user.rolePermissions.grupPermission.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(GrupPermissionRequest $request)
    {
        // Save Data
        $saveData = GrupPermission::create([
            'name' => $request->get('namaGrupPermission'),
        ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Grup Permission Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Grup Permission Gagal ditambahkan');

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
        $grupPermission = GrupPermission::where('id', $id)
            ->first();

        $grupPermission ?
            $response = $this->helpers->retunJson(200, 'Grup Permission ditemukan', $grupPermission) :
            $response = $this->helpers->retunJson(404, 'Grup Permission tidak ditemukan');

        return $response;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(GrupPermissionRequest $request, $id)
    {
        // Update Data
        $saveData = GrupPermission::where('id', $id)
            ->update([
                'name' => $request->get('namaGrupPermission'),
            ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Grup Permission Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Grup Permission Gagal diupdate');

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
        $grupPermission = GrupPermission::where('id', $id)->first();

        if ($grupPermission) {
            $grupPermission->destroy($id);

            $response = $this->helpers->retunJson(200, 'Grup Permission Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Grup Permission Gagal dihapus');
        }

        return $response;
    }
}
