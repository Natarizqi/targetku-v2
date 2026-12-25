<?php

namespace App\Http\Controllers\Datatables\Kpi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

use App\Models\DataKpi;

class DataKpiDatatable extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {}

    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $instansiId = $request->get('instansiId');
        $tahun = $request->get('tahun');

        $dataKpi = DataKpi::query()
            ->with('instansi')
            ->withCount('programKerja as totalProgramKerja')
            ->with(['programKerja', 'areaKinerjaUtama', 'namaKpi'])
            ->when($instansiId, function ($query) use ($instansiId) {
                $query->where('instansi_id', $instansiId);
            })
            ->when($tahun, function ($query) use ($tahun) {
                $query->where('tahun', $tahun);
            });

        return DataTables::of($dataKpi)
            ->addColumn('namaKpi', function ($dataKpi) {
                return $dataKpi->namaKpi ? $dataKpi->namaKpi->nama : $dataKpi->nama;
            })
            ->addColumn('targetKpi', function ($dataKpi) {
                return view('contents.kpi.dataKpi.customColumn.target', \compact('dataKpi'));
            })
            ->addColumn('skorKpi', function ($dataKpi) {
                return $dataKpi->skor == null ? '-' : $dataKpi->skor;
            })
            ->addColumn('skorAkhirKpi', function ($dataKpi) {
                return $dataKpi->skor_akhir == null ? '-' : $dataKpi->skor_akhir;
            })
            ->addColumn('tahunKpi', function ($dataKpi) {
                return $dataKpi->tahun;
            })
            ->addColumn('bobotKpi', function ($dataKpi) {
                return view('contents.kpi.dataKpi.customColumn.bobot', \compact('dataKpi'));
            })
            ->addColumn('namaInstansi', function ($dataKpi) {
                return $dataKpi->instansi ? $dataKpi->instansi->nama_instansi : '';
            })
            ->addColumn('action', function ($dataKpi) {
                return view('contents.kpi.dataKpi.customColumn.action', \compact('dataKpi'));
            })
            ->addColumn('detailKpi', function ($dataKpi) {
                return view('contents.kpi.dataKpi.customColumn.detailKpi', \compact('dataKpi'));
            })
            ->toJson();
    }
}
