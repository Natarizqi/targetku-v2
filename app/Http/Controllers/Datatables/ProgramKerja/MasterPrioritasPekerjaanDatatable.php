<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\MasterPrioritasPekerjaan;

use Yajra\DataTables\Facades\DataTables;

class MasterPrioritasPekerjaanDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $instansiId = $request->get('instansiId');

        $prioritasPekerjaan = MasterPrioritasPekerjaan::with('instansi')
            ->when($instansiId, function ($query) use ($instansiId) {
                $query->where('instansi_id', $instansiId);
            });

        return DataTables::of($prioritasPekerjaan)
            ->addColumn('namaPrioritasPekerjaan', function ($prioritasPekerjaan) {
                return $prioritasPekerjaan->nama;
            })
            ->addColumn('namaInstansi', function ($prioritasPekerjaan) {
                return $prioritasPekerjaan->instansi->nama_instansi;
            })
            ->addColumn('action', function ($prioritasPekerjaan) {
                return view('contents.programKerja.master.prioritasPekerjaan.customColumn.action', \compact('prioritasPekerjaan'));
            })
            ->toJson();
    }
}
