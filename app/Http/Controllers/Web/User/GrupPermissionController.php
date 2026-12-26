<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;

use App\Http\Requests\User\GrupPermissionRequest;

use App\Helpers\Helpers;

use App\Models\GrupPermission;
use Illuminate\Support\Facades\DB;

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
        $saveData = DB::transaction(fn () => GrupPermission::create([
            'name' => $request->get('namaGrupPermission'),
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Grup Permission Berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Grup Permission Gagal ditambahkan');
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
        $saveData = DB::transaction(fn () => GrupPermission::where('id', $id)->update([
            'name' => $request->get('namaGrupPermission'),
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Grup Permission Berhasil diupdate')
            : $this->helpers->retunJson(400, 'Grup Permission Gagal diupdate');
    }

    public function destroy($id)
    {
        $grupPermission = GrupPermission::find($id);
        if (! $grupPermission) {
            return $this->helpers->retunJson(404, 'Grup Permission tidak ditemukan');
        }

        DB::transaction(fn () => $grupPermission->delete());

        return $this->helpers->retunJson(200, 'Grup Permission Berhasil dihapus');
    }
}
