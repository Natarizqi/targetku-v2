<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use App\Models\MasterJenisPekerjaan;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MasterJenisPekerjaanDatatable extends Controller
{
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
