<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

use App\Helpers\Helpers;

use App\Models\DataKpi;

class LaporanKpiDatatable extends Controller
{
    public $helpers;
    public $dataKpi;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
        $this->dataKpi = new DataKpi;
    }

    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        // Filter
        $now = date('Y-m-d');
        $instansiId = $request->get('instansiId');
        $tahun = $request->get('tahun');

        // Query
        $kpi = DataKpi::hitungProgramKerjaKpi($now)
            ->with(['areaKinerjaUtama', 'namaKpi'])
            ->hitungTotalBiayaKpi()
            ->when($instansiId, function ($query) use ($instansiId) {
                $query->where('instansi_id', $instansiId);
            })
            ->when($tahun, function ($query) use ($tahun) {
                $query->where('tahun', $tahun);
            });

        return DataTables::of($kpi)
            ->addColumn('areaKinerja', function ($kpi) {
                return $kpi->areaKinerjaUtama ? $kpi->areaKinerjaUtama->nama : $kpi->area_kinerja;
            })
            ->addColumn('namaKpi', function ($kpi) {
                return view('contents.programKerja.laporan.customColumn.namaKpi', \compact('kpi'));
            })
            ->addColumn('progressKpi', function ($kpi) {
                $dataProgress = $this->dataKpi->progressKpi($kpi->totalProgramKerja, $kpi->programKerjaSelesai);

                return view('contents.programKerja.laporan.customColumn.progressKpi', \compact('dataProgress', 'kpi'));
            })
            ->addColumn('penggunaanBiaya', function ($kpi) {
                $biayaKpi = $this->dataKpi->totalBiayaKpi($kpi->programKerja);

                $biayaPekerjaan = $biayaKpi['biayaPekerjaan'];
                $totalBiaya = $biayaKpi['totalBiaya'];
                $biayaDigunakan = $biayaKpi['biayaDigunakan'];

                return view('contents.programKerja.laporan.customColumn.biayaKpi', \compact('kpi', 'biayaDigunakan', 'biayaPekerjaan', 'totalBiaya'));
            })
            ->toJson();
    }
}
