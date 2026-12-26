<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;

use App\Http\Requests\ProgramKerja\MasterJenisPekerjaanRequest;

use App\Helpers\Helpers;

use App\Models\MasterJenisPekerjaan;
use Illuminate\Support\Facades\DB;

class MasterJenisPekerjaanController extends Controller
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
        return view('contents.programKerja.master.jenisPekerjaan.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MasterJenisPekerjaanRequest $request)
    {
        $saveData = DB::transaction(fn () => MasterJenisPekerjaan::create([
            'nama' => $request->get('namaJenisPekerjaan'),
        ]));

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Jenis Pekerjaan Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Jenis Pekerjaan Gagal ditambahkan');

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
        $jenisPekerjaan = MasterJenisPekerjaan::where('id', $id)->first();

        if ($jenisPekerjaan == null) {
            return $this->helpers->retunJson(404, 'Jenis Pekerjaan tidak ditemukan');
        }

        $dataJenisPekerjaan = [
            'namaJenisPekerjaan' => $jenisPekerjaan->nama,
        ];

        return $this->helpers->retunJson(200, 'Jenis Pekerjaan ditemukan', $dataJenisPekerjaan);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $jenisPekerjaan = MasterJenisPekerjaan::where('id', $id)->first();

        if ($jenisPekerjaan == null) {
            return $this->helpers->retunJson(404, 'Jenis Pekerjaan tidak ditemukan');
        }

        $dataJenisPekerjaan = [
            'namaJenisPekerjaan' => $jenisPekerjaan->nama,
        ];

        return $this->helpers->retunJson(200, 'Jenis Pekerjaan ditemukan', $dataJenisPekerjaan);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(MasterJenisPekerjaanRequest $request, $id)
    {
        $jenisPekerjaan = MasterJenisPekerjaan::where('id', $id)->first();

        $saveData = DB::transaction(fn () => MasterJenisPekerjaan::where('id', $id)->update([
            'nama' => $request->get('namaJenisPekerjaan'),
        ]));

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Jenis Pekerjaan Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Jenis Pekerjaan Gagal diupdate');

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
