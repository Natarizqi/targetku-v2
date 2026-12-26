<?php

namespace App\Http\Controllers\Datatables\Kpi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\MasterAreaKinerjaUtama;

use Yajra\DataTables\Facades\DataTables;

class MasterAreaKinerjaUtamaDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $instansiId = $request->get('instansiId');
        $tahun = $request->get('tahun');

        $areaKinerjaUtama = MasterAreaKinerjaUtama::with(['instansi'])
            ->withCount('listNamaKpi')
            ->when($instansiId, fn ($q) => $q->where('instansi_id', $instansiId))
            ->when($tahun, fn ($q) => $q->where('tahun', $tahun));

        return DataTables::of($areaKinerjaUtama)
            ->addColumn('namaAreaKinerjaUtama', fn ($row) => $row->nama)
            ->addColumn('instansiId', fn ($row) => $row->instansi ? $row->instansi->nama_instansi : 'Global')
            ->addColumn('tahun', fn ($row) => $row->tahun)
            ->addColumn('jenisData', function ($row) {
                return $row->jenis_data === 'other'
                    ? '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-secondary">Lokal</span>'
                    : '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary">Global</span>';
            })
            ->addColumn('namaKpi', fn ($areaKinerjaUtama) => view('contents.kpi.master.areaKinerjaUtama.customColumn.namaKpi', compact('areaKinerjaUtama')))
            ->addColumn('action', fn ($areaKinerjaUtama) => view('contents.kpi.master.areaKinerjaUtama.customColumn.action', compact('areaKinerjaUtama')))
            ->rawColumns(['jenisData', 'namaKpi', 'action'])
            ->toJson();
    }
}
