<?php

namespace App\Http\Controllers\Datatables\Kpi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\MasterNamaKpi;

use Yajra\DataTables\Facades\DataTables;

class MasterNamaKpiDatatable extends Controller
{
    public function __invoke(Request $request, $areaKinerjaUtama)
    {
        $namaKpi = MasterNamaKpi::where('area_kinerja_utama_id', $areaKinerjaUtama);

        return DataTables::of($namaKpi)
            ->addColumn('namaKpi', fn ($row) => $row->nama)
            ->addColumn('action', fn ($namaKpi) => view('contents.kpi.master.namaKpi.customColumn.action', compact('namaKpi')))
            ->rawColumns(['action'])
            ->toJson();
    }
}
