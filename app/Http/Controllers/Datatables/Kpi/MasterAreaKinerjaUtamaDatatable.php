<?php

namespace App\Http\Controllers\Datatables\Kpi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

use App\Models\MasterAreaKinerjaUtama;

class MasterAreaKinerjaUtamaDatatable extends Controller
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
        $tahun = $request->get('tahun');

        $areaKinerjaUtama = MasterAreaKinerjaUtama::with(['instansi'])
            ->when($instansiId, function ($query) use ($instansiId) {
                $query->where('instansi_id', $instansiId);
            })
            ->when($tahun, function ($query) use ($tahun) {
                $query->where('tahun', $tahun);
            });

        return DataTables::of($areaKinerjaUtama)
            ->addColumn('namaAreaKinerjaUtama', function ($areaKinerjaUtama) {
                return $areaKinerjaUtama->nama;
            })
            ->addColumn('instansiId', function ($areaKinerjaUtama) {
                return $areaKinerjaUtama->instansi ? $areaKinerjaUtama->instansi->nama_instansi : '-';
            })
            ->addColumn('tahun', function ($areaKinerjaUtama) {
                return $areaKinerjaUtama->tahun;
            })
            ->addColumn('jenisData', function ($areaKinerjaUtama) {
                return $areaKinerjaUtama->jenis_data == 'other' ? 'Lokal' : 'Global';
            })
            ->addColumn('action', function ($areaKinerjaUtama) {
                return view('contents.kpi.master.areaKinerjaUtama.customColumn.action', \compact('areaKinerjaUtama'));
            })
            ->addColumn('namaKpi', function ($areaKinerjaUtama) {
                return view('contents.kpi.master.areaKinerjaUtama.customColumn.namaKpi', \compact('areaKinerjaUtama'));
            })
            ->toJson();
    }
}
