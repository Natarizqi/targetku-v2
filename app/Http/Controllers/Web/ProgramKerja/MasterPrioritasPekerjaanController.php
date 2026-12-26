<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\ProgramKerja\MasterPrioritasPekerjaanRequest;

use App\Helpers\Helpers;

use App\Models\MasterPrioritasPekerjaan;
use App\Models\DataInstansi;

class MasterPrioritasPekerjaanController extends Controller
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
        $data['instansi'] = DataInstansi::select(['id', 'nama_instansi'])->orderBy('nama_instansi')->get();

        return view('contents.programKerja.master.prioritasPekerjaan.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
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

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Prioritas Pekerjaan Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Prioritas Pekerjaan Gagal ditambahkan');

        return $response;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $prioritasPekerjaan = MasterPrioritasPekerjaan::find($id);

        if ($prioritasPekerjaan == null) {
            return $this->helpers->retunJson(404, 'Prioritas Pekerjaan tidak ditemukan');
        }

        $dataJenisPekerjaan = [
            'namaPrioritasPekerjaan' => $prioritasPekerjaan->nama,
            'instansiId' => $prioritasPekerjaan->instansi_id
        ];

        return $this->helpers->retunJson(200, 'Prioritas Pekerjaan ditemukan', $dataJenisPekerjaan);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $prioritasPekerjaan = MasterPrioritasPekerjaan::find($id);

        if ($prioritasPekerjaan == null) {
            return $this->helpers->retunJson(404, 'Prioritas Pekerjaan tidak ditemukan');
        }

        $dataJenisPekerjaan = [
            'namaPrioritasPekerjaan' => $prioritasPekerjaan->nama,
            'instansiId' => $prioritasPekerjaan->instansi_id
        ];

        return $this->helpers->retunJson(200, 'Prioritas Pekerjaan ditemukan', $dataJenisPekerjaan);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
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

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Prioritas Pekerjaan Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Prioritas Pekerjaan Gagal diupdate');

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
