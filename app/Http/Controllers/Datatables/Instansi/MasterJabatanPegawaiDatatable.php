<?php

namespace App\Http\Controllers\Datatables\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

use App\Models\MasterJabatan;

class MasterJabatanPegawaiDatatable extends Controller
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
    public function __invoke(Request $request)
    {
        $instansiId = $request->get('instansiId');

        $jabatan = MasterJabatan::with('instansi')
            ->when($instansiId, function ($query) use ($instansiId) {
                $query->where('instansi_id', $instansiId);
            });

        return DataTables::of($jabatan)
            ->addColumn('namaJabatan', function ($jabatan) {
                return $jabatan->nama;
            })
            ->addColumn('namaInstansi', function ($jabatan) {
                return $jabatan->instansi ? $jabatan->instansi->nama_instansi : '-';
            })
            ->addColumn('statusData', function ($jabatan) {
                return $jabatan->status == 'Y' ? 'Ya' : 'Tidak';
            })
            ->addColumn('action', function ($jabatan) {
                return view('contents.instansi.master.jabatan.customColumn.action', \compact('jabatan'));
            })
            ->toJson();
    }
}
