<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Requests\Instansi\MasterJabatanPegawaiRequest;

use App\Helpers\Helpers;

use App\Models\DataInstansi;
use App\Models\MasterJabatan;

class MasterJabatanPegawaiController extends Controller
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
        $data['instansi'] = DataInstansi::get();

        return view('contents.instansi.master.jabatan.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MasterJabatanPegawaiRequest $request)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        // Save Data
        $saveData = MasterJabatan::create([
            'instansi_id' => $instansiId,
            'status' => $request->get('statusData'),
            'nama' => $request->get('namaJabatan'),
        ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Jabatan Pegawai Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Jabatan Pegawai Gagal ditambahkan');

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
        $jabatan = MasterJabatan::where('id', $id)->first();

        if ($jabatan == null) {
            return $this->helpers->retunJson(404, 'Jabatan Pegawai tidak ditemukan');
        }

        $dataJabatan = [
            'namaJabatan' => $jabatan->nama,
            'statusData' => $jabatan->status,
            'instansiId' => $jabatan->instansi_id
        ];

        return $this->helpers->retunJson(200, 'Jabatan Pegawai ditemukan', $dataJabatan);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $jabatan = MasterJabatan::where('id', $id)->first();

        if ($jabatan == null) {
            return $this->helpers->retunJson(404, 'Jabatan Pegawai tidak ditemukan');
        }

        $dataJabatan = [
            'namaJabatan' => $jabatan->nama,
            'instansiId' => $jabatan->instansi_id
        ];

        return $this->helpers->retunJson(200, 'Jabatan Pegawai ditemukan', $dataJabatan);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(MasterJabatanPegawaiRequest $request, $id)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        $jabatan = MasterJabatan::where('id', $id)->first();

        // Update Data
        $saveData = MasterJabatan::where('id', $id)
            ->update([
                'instansi_id' => $instansiId,
                'status' => $request->get('statusData'),
                'nama' => $request->get('namaJabatan'),
            ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Jabatan Pegawai Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Jabatan Pegawai Gagal diupdate');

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
        $jabatan = MasterJabatan::where('id', $id)->first();

        if ($jabatan) {
            $jabatan->destroy($id);

            $response = $this->helpers->retunJson(200, 'Jabatan Pegawai Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Jabatan Pegawai Gagal dihapus');
        }

        return $response;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function listJabatan(Request $request)
    {
        $listJabatan = MasterJabatan::select('id', 'nama')
            ->where('nama', 'LIKE', '%' . $request->get('search') . '%')
            ->paginate(20, ['*'], 'page', $request->get('page'));

        $listJabatan ?
            $response = $this->helpers->retunJson(200, 'List Jabatan Pegawai ditemukan', $listJabatan) :
            $response = $this->helpers->retunJson(404, 'List Jabatan Pegawai tidak ditemukan');

        return $response;
    }
}
