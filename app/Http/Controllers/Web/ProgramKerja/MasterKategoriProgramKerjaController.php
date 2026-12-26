<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;
use App\Http\Requests\ProgramKerja\MasterKategoriProgramKerjaRequest;

use App\Models\DataInstansi;
use App\Models\MasterKategoriProgramKerja;

class MasterKategoriProgramKerjaController extends Controller
{
    public $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        $data['instansi'] = DataInstansi::select(['id', 'nama_instansi'])->orderBy('nama_instansi')->get();

        return view('contents.programKerja.master.kategoriProgramKerja.index', $data);
    }

    public function store(MasterKategoriProgramKerjaRequest $request)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        $saveData = DB::transaction(fn () => MasterKategoriProgramKerja::create([
            'instansi_id' => $instansiId,
            'nama' => $request->get('namaKategori'),
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Job Role Berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Job Role Gagal ditambahkan');
    }

    public function show($id)
    {
        $kategoriProker = MasterKategoriProgramKerja::find($id);

        if ($kategoriProker == null) {
            return $this->helpers->retunJson(404, 'Job Role tidak ditemukan');
        }

        $dataJenisPekerjaan = [
            'namaKategori' => $kategoriProker->nama,
            'instansiId' => $kategoriProker->instansi_id,
        ];

        return $this->helpers->retunJson(200, 'Job Role ditemukan', $dataJenisPekerjaan);
    }

    public function edit($id)
    {
        $kategoriProker = MasterKategoriProgramKerja::find($id);

        if ($kategoriProker == null) {
            return $this->helpers->retunJson(404, 'Job Role tidak ditemukan');
        }

        $dataJenisPekerjaan = [
            'namaAreaKinerja' => $kategoriProker->nama,
            'instansiId' => $kategoriProker->instansi_id,
        ];

        return $this->helpers->retunJson(200, 'Job Role ditemukan', $dataJenisPekerjaan);
    }

    public function update(MasterKategoriProgramKerjaRequest $request, $id)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        $kategoriProker = MasterKategoriProgramKerja::find($id);

        $saveData = DB::transaction(fn () => MasterKategoriProgramKerja::where('id', $id)->update([
            'instansi_id' => $instansiId,
            'nama' => $request->get('namaKategori'),
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Job Role Berhasil diupdate')
            : $this->helpers->retunJson(400, 'Job Role Gagal diupdate');
    }

    public function destroy($id)
    {
        $kategoriProker = MasterKategoriProgramKerja::where('id', $id)->withCount('programKerja')->first();

        if ($kategoriProker) {
            if ($kategoriProker->program_kerja_count != 0) {
                return $this->helpers->retunJson(400, 'Data Job Role gagal dihapus karena sudah digunakan untuk membuat Program Kerja.');
            }

            DB::transaction(fn () => $kategoriProker->delete());

            $response = $this->helpers->retunJson(200, 'Job Role Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Job Role Gagal dihapus');
        }

        return $response;
    }
}
