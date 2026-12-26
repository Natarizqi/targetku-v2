<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;
use App\Http\Requests\User\GrupPermissionRequest;

use App\Models\GrupPermission;

class GrupPermissionController extends Controller
{
    public $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        return view('contents.user.rolePermissions.grupPermission.index');
    }

    public function store(GrupPermissionRequest $request)
    {
        $saveData = DB::transaction(fn () => GrupPermission::create([
            'name' => $request->get('namaGrupPermission'),
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Grup Permission Berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Grup Permission Gagal ditambahkan');
    }

    public function edit($id)
    {
        $grupPermission = GrupPermission::where('id', $id)
            ->first();

        return $grupPermission
            ? $this->helpers->retunJson(200, 'Grup Permission ditemukan', $grupPermission)
            : $this->helpers->retunJson(404, 'Grup Permission tidak ditemukan');
    }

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
