<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Requests\Instansi\MasterUnitKerjaRequest;

use App\Helpers\Helpers;

use App\Models\DataInstansi;
use App\Models\MasterUnitKerja;

class MasterUnitKerjaController extends Controller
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

        return view('contents.instansi.master.unitKerja.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MasterUnitKerjaRequest $request)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        // Save Data
        $saveData = MasterUnitKerja::create([
            'instansi_id' => $instansiId,
            'status' => $request->get('statusData'),
            'nama' => $request->get('namaUnitKerja'),
        ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Unit Kerja Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Unit Kerja Gagal ditambahkan');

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
        $unitKerja = MasterUnitKerja::where('id', $id)->first();

        if ($unitKerja == null) {
            return $this->helpers->retunJson(404, 'Unit Kerja tidak ditemukan');
        }

        $dataUnitKerja = [
            'namaUnitKerja' => $unitKerja->nama,
            'statusData' => $unitKerja->status,
            'instansiId' => $unitKerja->instansi_id
        ];

        return $this->helpers->retunJson(200, 'Unit Kerja ditemukan', $dataUnitKerja);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $unitKerja = MasterUnitKerja::where('id', $id)->first();

        if ($unitKerja == null) {
            return $this->helpers->retunJson(404, 'Unit Kerja tidak ditemukan');
        }

        $dataUnitKerja = [
            'namaUnitKerja' => $unitKerja->nama,
            'statusData' => $unitKerja->status,
            'instansiId' => $unitKerja->instansi_id
        ];

        return $this->helpers->retunJson(200, 'Unit Kerja ditemukan', $dataUnitKerja);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(MasterUnitKerjaRequest $request, $id)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        // Update Data
        $saveData = MasterUnitKerja::where('id', $id)
            ->update([
                'instansi_id' => $instansiId,
                'status' => $request->get('statusData'),
                'nama' => $request->get('namaUnitKerja'),
            ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Unit Kerja Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Unit Kerja Gagal diupdate');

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
        $unitKerja = MasterUnitKerja::where('id', $id)->first();

        if ($unitKerja) {
            $unitKerja->destroy($id);

            $response = $this->helpers->retunJson(200, 'Unit Kerja Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Unit Kerja Gagal dihapus');
        }

        return $response;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function listUnitKerja(Request $request)
    {
        $listUnitKerja = MasterUnitKerja::select('id', 'nama')
            ->where('nama', 'LIKE', '%' . $request->get('search') . '%')
            ->paginate(20, ['*'], 'page', $request->get('page'));

        $listUnitKerja ?
            $response = $this->helpers->retunJson(200, 'List Unit Kerja ditemukan', $listUnitKerja) :
            $response = $this->helpers->retunJson(404, 'List Unit Kerja tidak ditemukan');

        return $response;
    }
}
