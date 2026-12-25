<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\ProgramKerja\BiayaProgramKerjaRequest;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaBiaya;
use App\Models\ProgramKerjaData;

class BiayaController extends Controller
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
    public function index($programKerjaId)
    {
        $data['programKerja'] = ProgramKerjaData::where('id', $programKerjaId)->first();
        $data['biayaProgramKerja'] = ProgramKerjaBiaya::where('program_kerja_id', $programKerjaId)->first();

        return view('contents.programKerja.biaya.index', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($programKerjaId)
    {
        $biayaProgramKerja = ProgramKerjaBiaya::where('program_kerja_id', $programKerjaId)->first();

        if ($biayaProgramKerja == null) {
            return $this->helpers->retunJson(404, 'Anggaran belum diinputkan.');
        }

        $biayaProgramKerjaData = [
            'namaInstansi' => 'Test Instansi',
            'instansiId' => $biayaProgramKerja->instansi_id,
            'totalBiaya' => $biayaProgramKerja->total_biaya,
            'catatan' => $biayaProgramKerja->catatan
        ];

        return $this->helpers->retunJson(200, 'Anggaran ditemukan', $biayaProgramKerjaData);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function store(BiayaProgramKerjaRequest $request, $programKerjaId)
    {
        $biayaProgramKerja = ProgramKerjaBiaya::where('program_kerja_id', $programKerjaId)->first();

        if ($biayaProgramKerja) {
            // Update Data
            $saveData = ProgramKerjaBiaya::where('program_kerja_id', $programKerjaId)
                ->update([
                    'total_biaya' => $request->get('totalBiaya'),
                    'catatan' => $request->get('catatan')
                ]);
        } else {
            // Save Data
            $saveData = ProgramKerjaBiaya::create([
                'program_kerja_id' => $programKerjaId,
                'total_biaya' => $request->get('totalBiaya'),
                'catatan' => $request->get('catatan')
            ]);
        }

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Anggaran Berhasil diubah') :
            $response = $this->helpers->retunJson(400, 'Anggaran Gagal diubah');

        return $response;
    }
}
