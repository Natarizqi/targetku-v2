<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaPekerjaan;

class PekerjaanDatatable extends Controller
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
    public function __invoke(Request $request, $programKerjaId)
    {
        // Query
        $pekerjaan = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)
            ->with(['prioritas', 'jenisPekerjaan', 'leader', 'kpiPekerjaan']);

        return DataTables::of($pekerjaan)
            ->addColumn('namaPekerjaan', function ($pekerjaan) {
                return view('contents.programKerja.pekerjaan.customColumn.namaPekerjaan', \compact('pekerjaan'));
            })
            ->addColumn('batasWaktu', function ($pekerjaan) {
                return view('contents.programKerja.pekerjaan.customColumn.batasWaktu', \compact('pekerjaan'));
            })
            ->addColumn('leaderPekerjaan', function ($pekerjaan) {
                return $pekerjaan->leader?->nama_lengkap ?? '-';
            })
            ->addColumn('biaya', function ($pekerjaan) {
                return view('contents.programKerja.pekerjaan.customColumn.biaya', \compact('pekerjaan'));
            })
            ->addColumn('statusPekerjaan', function ($pekerjaan) {
                return view('contents.programKerja.pekerjaan.customColumn.statusPekerjaan', \compact('pekerjaan'));
            })
            ->addColumn('prioritasPekerjaan', function ($pekerjaan) {
                return view('contents.programKerja.pekerjaan.customColumn.prioritas', \compact('pekerjaan'));
            })
            ->addColumn('action', function ($pekerjaan) {
                return view('contents.programKerja.pekerjaan.customColumn.action', \compact('pekerjaan'));
            })
            ->addColumn('validasi', function ($pekerjaan) {
                return view('contents.programKerja.pekerjaan.customColumn.validasi', \compact('pekerjaan'));
            })
            ->toJson();
    }
}
