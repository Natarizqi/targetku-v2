<?php

namespace App\Http\Controllers\Datatables\Kpi;

use App\Http\Controllers\Controller;
use App\Models\DataKpi;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ListProgramKerjaDatatable extends Controller
{
    public function __invoke(Request $request, $id)
    {
        $dataKpi = DataKpi::find($id);
        $programKerja = $dataKpi
            ? $dataKpi->programKerja()->with('leader')
            : collect();

        return DataTables::of($programKerja)
            ->addColumn('namaProgramKerja', function ($programKerja) {
                $url = route('program-kerja.lihat.index', $programKerja->id);

                return '<a href="' . $url . '" class="font-medium text-foreground hover:text-primary inline-flex items-center gap-1.5 transition-colors">'
                    . '<span>' . e($programKerja->nama_program_kerja) . '</span>'
                    . '<i class="ki-filled ki-arrow-up-right text-xs text-muted-foreground"></i>'
                    . '</a>';
            })
            ->addColumn('leaderProgramKerja', fn ($programKerja) => $programKerja->leader?->nama_lengkap ?? '-')
            ->addColumn('action', fn ($programKerja) => view('contents.kpi.detailKpi.customColumn.actionProgramKerja', compact('programKerja')))
            ->rawColumns(['namaProgramKerja', 'action'])
            ->toJson();
    }
}
