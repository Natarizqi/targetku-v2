<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;
use App\Http\Requests\ProgramKerja\MasterPrioritasPekerjaanRequest;

use App\Models\DataInstansi;
use App\Models\MasterPrioritasPekerjaan;

class MasterPrioritasPekerjaanController extends Controller
{
    public $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        $data['instansi'] = DataInstansi::select(['id', 'nama_instansi'])->orderBy('nama_instansi')->get();

        return view('contents.programKerja.master.prioritasPekerjaan.index', $data);
    }

    public function store(MasterPrioritasPekerjaanRequest $request)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        $saveData = DB::transaction(fn () => MasterPrioritasPekerjaan::create([
            'instansi_id' => $instansiId,
            'nama' => $request->get('namaPrioritasPekerjaan'),
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Prioritas Pekerjaan Berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Prioritas Pekerjaan Gagal ditambahkan');
    }

    public function show($id)
    {
        $prioritasPekerjaan = MasterPrioritasPekerjaan::find($id);

        if ($prioritasPekerjaan == null) {
            return $this->helpers->retunJson(404, 'Prioritas Pekerjaan tidak ditemukan');
        }

        $dataJenisPekerjaan = [
            'namaPrioritasPekerjaan' => $prioritasPekerjaan->nama,
            'instansiId' => $prioritasPekerjaan->instansi_id,
        ];

        return $this->helpers->retunJson(200, 'Prioritas Pekerjaan ditemukan', $dataJenisPekerjaan);
    }

    public function edit($id)
    {
        $prioritasPekerjaan = MasterPrioritasPekerjaan::find($id);

        if ($prioritasPekerjaan == null) {
            return $this->helpers->retunJson(404, 'Prioritas Pekerjaan tidak ditemukan');
        }

        $dataJenisPekerjaan = [
            'namaPrioritasPekerjaan' => $prioritasPekerjaan->nama,
            'instansiId' => $prioritasPekerjaan->instansi_id,
        ];

        return $this->helpers->retunJson(200, 'Prioritas Pekerjaan ditemukan', $dataJenisPekerjaan);
    }

    public function update(MasterPrioritasPekerjaanRequest $request, $id)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        $prioritasPekerjaan = MasterPrioritasPekerjaan::find($id);

        $saveData = DB::transaction(fn () => MasterPrioritasPekerjaan::where('id', $id)->update([
            'instansi_id' => $instansiId,
            'nama' => $request->get('namaPrioritasPekerjaan'),
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Prioritas Pekerjaan Berhasil diupdate')
            : $this->helpers->retunJson(400, 'Prioritas Pekerjaan Gagal diupdate');
    }

    public function destroy($id)
    {
        $prioritasPekerjaan = MasterPrioritasPekerjaan::where('id', $id)->withCount('pekerjaanProker')->first();

        if ($prioritasPekerjaan) {
            if ($prioritasPekerjaan->pekerjaan_proker_count != 0) {
                return $this->helpers->retunJson(400, 'Data Prioritas gagal dihapus karena sudah digunakan untuk membuat Pekerjaan.');
            }

            DB::transaction(fn () => $prioritasPekerjaan->delete());

            $response = $this->helpers->retunJson(200, 'Prioritas Pekerjaan Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Prioritas Pekerjaan Gagal dihapus');
        }

        return $response;
    }
}
