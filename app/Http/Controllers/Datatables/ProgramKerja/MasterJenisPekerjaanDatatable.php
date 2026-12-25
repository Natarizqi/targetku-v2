<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

use App\Models\MasterJenisPekerjaan;

class MasterJenisPekerjaanDatatable extends Controller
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
    public function __invoke(Request $request)
    {
        $jenisPekerjaan = MasterJenisPekerjaan::query();

        return DataTables::of($jenisPekerjaan)
            ->addColumn('namaJenisPekerjaan', function ($jenisPekerjaan) {
                return $jenisPekerjaan->nama;
            })
            ->addColumn('action', function ($jenisPekerjaan) {
                return view('contents.programKerja.master.jenisPekerjaan.customColumn.action', \compact('jenisPekerjaan'));
            })
            ->toJson();
    }
}