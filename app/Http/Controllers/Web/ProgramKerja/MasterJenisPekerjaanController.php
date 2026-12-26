<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;
use App\Http\Requests\ProgramKerja\MasterJenisPekerjaanRequest;

use App\Models\MasterJenisPekerjaan;

class MasterJenisPekerjaanController extends Controller
{
    public $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        return view('contents.programKerja.master.jenisPekerjaan.index');
    }

    public function store(MasterJenisPekerjaanRequest $request)
    {
        $saveData = DB::transaction(fn () => MasterJenisPekerjaan::create([
            'nama' => $request->get('namaJenisPekerjaan'),
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Jenis Pekerjaan Berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Jenis Pekerjaan Gagal ditambahkan');
    }

    public function show($id)
    {
        $jenisPekerjaan = MasterJenisPekerjaan::find($id);

        if ($jenisPekerjaan == null) {
            return $this->helpers->retunJson(404, 'Jenis Pekerjaan tidak ditemukan');
        }

        $dataJenisPekerjaan = [
            'namaJenisPekerjaan' => $jenisPekerjaan->nama,
        ];

        return $this->helpers->retunJson(200, 'Jenis Pekerjaan ditemukan', $dataJenisPekerjaan);
    }

    public function edit($id)
    {
        $jenisPekerjaan = MasterJenisPekerjaan::find($id);

        if ($jenisPekerjaan == null) {
            return $this->helpers->retunJson(404, 'Jenis Pekerjaan tidak ditemukan');
        }

        $dataJenisPekerjaan = [
            'namaJenisPekerjaan' => $jenisPekerjaan->nama,
        ];

        return $this->helpers->retunJson(200, 'Jenis Pekerjaan ditemukan', $dataJenisPekerjaan);
    }

    public function update(MasterJenisPekerjaanRequest $request, $id)
    {
        $jenisPekerjaan = MasterJenisPekerjaan::find($id);

        $saveData = DB::transaction(fn () => MasterJenisPekerjaan::where('id', $id)->update([
            'nama' => $request->get('namaJenisPekerjaan'),
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Jenis Pekerjaan Berhasil diupdate')
            : $this->helpers->retunJson(400, 'Jenis Pekerjaan Gagal diupdate');
    }

    public function destroy($id)
    {
        $jenisPekerjaan = MasterJenisPekerjaan::where('id', $id)->withCount('pekerjaanProker')->first();

        if ($jenisPekerjaan) {
            if ($jenisPekerjaan->pekerjaan_proker_count != 0) {
                return $this->helpers->retunJson(400, 'Data Jenis Pekerjaa gagal dihapus karena sudah digunakan untuk membuat Pekerjaan.');
            }

            DB::transaction(fn () => $jenisPekerjaan->delete());

            $response = $this->helpers->retunJson(200, 'Jenis Pekerjaan Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Jenis Pekerjaan Gagal dihapus');
        }

        return $response;
    }
}
