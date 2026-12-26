<?php

namespace App\Http\Controllers\Datatables\Kpi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\DataKpi;

use Yajra\DataTables\Facades\DataTables;

class ListProgramKerjaDatatable extends Controller
{
    public function __invoke(Request $request, $id)
    {
        $dataKpi = DataKpi::find($id);
        $programKerja = $dataKpi
            ? $dataKpi->programKerja()
                ->with(['leader', 'totalBiaya'])
                ->withCount([
                    'pekerjaan as total_pekerjaan',
                    'pekerjaan as pekerjaan_selesai' => fn ($q) => $q->where('status_pekerjaan', 'done'),
                ])
                ->withSum('pekerjaan as total_biaya_pekerjaan', 'biaya')
            : collect();

        return DataTables::of($programKerja)
            ->addColumn('namaProgramKerja', fn ($programKerja) => view('contents.kpi.detailKpi.customColumn.namaProgramKerja', compact('programKerja'))->render())
            ->addColumn('periode', fn ($programKerja) => view('contents.kpi.detailKpi.customColumn.periodeProgramKerja', compact('programKerja'))->render())
            ->addColumn('progress', fn ($programKerja) => view('contents.kpi.detailKpi.customColumn.progressProgramKerja', compact('programKerja'))->render())
            ->addColumn('biaya', fn ($programKerja) => view('contents.kpi.detailKpi.customColumn.biayaProgramKerja', compact('programKerja'))->render())
            ->addColumn('action', fn ($programKerja) => view('contents.kpi.detailKpi.customColumn.actionProgramKerja', compact('programKerja'))->render())
            ->rawColumns(['namaProgramKerja', 'periode', 'progress', 'biaya', 'action'])
            ->toJson();
    }
}
