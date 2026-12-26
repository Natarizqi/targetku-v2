<?php

namespace App\Http\Controllers\Datatables\Kpi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\DataKpi;

use Yajra\DataTables\Facades\DataTables;

class DataKpiDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $instansiId = $request->get('instansiId');
        $tahun = $request->get('tahun');
        $areaKinerja = $request->get('areaKinerja');

        $dataKpi = DataKpi::query()
            ->with(['instansi', 'areaKinerjaUtama', 'namaKpi'])
            ->withCount('programKerja as totalProgramKerja')
            ->when($instansiId, fn ($q) => $q->where('instansi_id', $instansiId))
            ->when($tahun, fn ($q) => $q->where('tahun', $tahun))
            ->when($areaKinerja, fn ($q) => $q->where('area_kinerja', $areaKinerja));

        return DataTables::of($dataKpi)
            ->addColumn('namaKpi', fn ($dataKpi) => view('contents.kpi.dataKpi.customColumn.namaKpi', compact('dataKpi')))
            ->addColumn('targetKpi', fn ($dataKpi) => view('contents.kpi.dataKpi.customColumn.target', compact('dataKpi')))
            ->addColumn('bobotKpi', fn ($dataKpi) => view('contents.kpi.dataKpi.customColumn.bobot', compact('dataKpi')))
            ->addColumn('pencapaianKpi', fn ($dataKpi) => view('contents.kpi.dataKpi.customColumn.pencapaian', compact('dataKpi')))
            ->addColumn('programKerjaKpi', fn ($dataKpi) => view('contents.kpi.dataKpi.customColumn.programKerja', compact('dataKpi')))
            ->addColumn('action', fn ($dataKpi) => view('contents.kpi.dataKpi.customColumn.action', compact('dataKpi')))
            ->rawColumns(['namaKpi', 'targetKpi', 'bobotKpi', 'pencapaianKpi', 'programKerjaKpi', 'action'])
            ->toJson();
    }
}
