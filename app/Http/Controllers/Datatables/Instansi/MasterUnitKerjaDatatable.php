<?php

namespace App\Http\Controllers\Datatables\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

use App\Models\MasterUnitKerja;

class MasterUnitKerjaDatatable extends Controller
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

        $unitKerja = MasterUnitKerja::with('instansi')
            ->when($instansiId, function ($query) use ($instansiId) {
                $query->where('instansi_id', $instansiId);
            });

        return DataTables::of($unitKerja)
            ->addColumn('namaUnitKerja', function ($unitKerja) {
                return $unitKerja->nama;
            })
            ->addColumn('namaInstansi', function ($unitKerja) {
                return $unitKerja->instansi ? $unitKerja->instansi->nama_instansi : '-';
            })
            ->addColumn('statusData', function ($unitKerja) {
                return $unitKerja->status == 'Y' ? 'Ya' : 'Tidak';
            })
            ->addColumn('action', function ($unitKerja) {
                return view('contents.instansi.master.unitKerja.customColumn.action', \compact('unitKerja'));
            })
            ->toJson();
    }
}
