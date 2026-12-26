<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use App\Models\ProgramKerjaPekerjaan;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PekerjaanDatatable extends Controller
{
    public function __invoke(Request $request, $programKerjaId)
    {
        $pekerjaan = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)
            ->with(['prioritas', 'jenisPekerjaan', 'leader', 'kpiPekerjaan', 'anggota'])
            ->when($request->filled('statusPekerjaan'), fn ($q) => $q->where('status_pekerjaan', $request->input('statusPekerjaan')))
            ->when($request->filled('prioritasId'), fn ($q) => $q->where('prioritas_id', $request->input('prioritasId')));

        return DataTables::of($pekerjaan)
            ->addColumn('namaPekerjaan', fn ($pekerjaan) => view('contents.programKerja.pekerjaan.customColumn.namaPekerjaan', compact('pekerjaan')))
            ->addColumn('batasWaktu', fn ($pekerjaan) => view('contents.programKerja.pekerjaan.customColumn.batasWaktu', compact('pekerjaan')))
            ->addColumn('leaderPekerjaan', fn ($pekerjaan) => view('contents.programKerja.pekerjaan.customColumn.leaderAnggota', compact('pekerjaan')))
            ->addColumn('biaya', fn ($pekerjaan) => view('contents.programKerja.pekerjaan.customColumn.biaya', compact('pekerjaan')))
            ->addColumn('statusPekerjaan', fn ($pekerjaan) => view('contents.programKerja.pekerjaan.customColumn.statusPekerjaan', compact('pekerjaan')))
            ->addColumn('prioritasPekerjaan', fn ($pekerjaan) => view('contents.programKerja.pekerjaan.customColumn.prioritas', compact('pekerjaan')))
            ->addColumn('action', fn ($pekerjaan) => view('contents.programKerja.pekerjaan.customColumn.action', compact('pekerjaan')))
            ->addColumn('validasi', fn ($pekerjaan) => view('contents.programKerja.pekerjaan.customColumn.validasi', compact('pekerjaan')))
            ->rawColumns(['namaPekerjaan', 'batasWaktu', 'leaderPekerjaan', 'biaya', 'statusPekerjaan', 'prioritasPekerjaan', 'action', 'validasi'])
            ->toJson();
    }
}
