<?php

namespace App\Http\Controllers\Web\Kpi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;

use App\Http\Requests\Kpi\DaftarProgramKerjaRequest;
use App\Http\Requests\Kpi\HasilKpiRequest;

use App\Helpers\Helpers;

use App\Models\DataKpi;

class DetailKpiController extends Controller
{
    public $helpers;
    public $dataKpi;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
        $this->dataKpi = new DataKpi;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($kpiId)
    {
        $data['kpi'] = DataKpi::where('id', $kpiId)
            ->with(['areaKinerjaUtama', 'namaKpi'])
            ->first();

        return view('contents.kpi.detailKpi.index', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function editHasil($id)
    {
        $dataKpi = DataKpi::where('id', $id)->first();

        if ($dataKpi == null) {
            return $this->helpers->retunJson(404, 'Data KPI tidak ditemukan');
        }

        $returnKpi = [
            'realisasiKpi' => $dataKpi->realisasi,
            'skorKpi' => $dataKpi->skor
        ];

        return $this->helpers->retunJson(200, 'Data KPI ditemukan', $returnKpi);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateHasil(HasilKpiRequest $request, $id)
    {
        $dataKpi = DataKpi::where('id', $id)->first();

        // Hitung Skor Akhir
        $skorAkhir = $this->dataKpi->hitungSkorAkhir($dataKpi->bobot, $request->get('skorKpi'));

        // Update Data
        $saveData = DataKpi::where('id', $id)
            ->update([
                'realisasi' => $request->get('realisasiKpi'),
                'skor' => $request->get('skorKpi'),
                'skor_akhir' => $skorAkhir
            ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Data KPI Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Data KPI Gagal diupdate');

        return $response;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeProgramKerja(DaftarProgramKerjaRequest $request, $id)
    {
        $kpi = DataKpi::where('id', $id)->first();

        if (empty($kpi)) {
            return $this->helpers->retunJson(400, 'KPI tidak ditemukan');
        }

        $saveData = $kpi->programKerja()->syncWithoutDetaching($request->get('programKerja'));

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Program Kerja Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Program Kerja Gagal ditambahkan');

        return $response;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyProgramKerja($id, $programKerja)
    {
        $kpi = DataKpi::where('id', $id)->first();

        if ($kpi) {
            $kpi->programKerja()->detach($programKerja);

            $response = $this->helpers->retunJson(200, 'Program Kerja Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Program Kerja Gagal dihapus');
        }

        return $response;
    }
}
