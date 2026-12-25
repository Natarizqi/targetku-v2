<?php

namespace App\Http\Controllers\Datatables\Kpi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

use App\Models\MasterNamaKpi;

class MasterNamaKpiDatatable extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request, $areaKinerjaUtama)
    {
        $namaKpi = MasterNamaKpi::where('area_kinerja_utama_id', $areaKinerjaUtama);

        return DataTables::of($namaKpi)
            ->addColumn('namaKpi', function ($namaKpi) {
                return $namaKpi->nama;
            })
            ->addColumn('action', function ($namaKpi) {
                return view('contents.kpi.master.namaKpi.customColumn.action', \compact('namaKpi'));
            })
            ->toJson();
    }
}
