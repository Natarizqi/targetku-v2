<?php

namespace App\Http\Controllers\Datatables\Kpi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

use App\Models\DataKpi;

class ListProgramKerjaDatatable extends Controller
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
    public function __invoke(Request $request, $id)
    {
        $dataKpi = DataKpi::where('id', $id)->with('programKerja')->first();
        $programKerja = $dataKpi->programKerja()->with('leader');

        return DataTables::of($programKerja)
            ->addColumn('namaProgramKerja', function ($programKerja) {
                return $programKerja->nama_program_kerja;
            })
            ->addColumn('leaderProgramKerja', function ($programKerja) {
                return $programKerja->leader->nama_lengkap;
            })
            ->addColumn('action', function ($programKerja) {
                return view('contents.kpi.detailKpi.customColumn.actionProgramKerja', \compact('programKerja'));
            })
            ->toJson();
    }
}
