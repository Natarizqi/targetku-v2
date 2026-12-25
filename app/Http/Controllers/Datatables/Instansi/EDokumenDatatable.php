<?php

namespace App\Http\Controllers\Datatables\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

use App\Models\EDokumen;

class EDokumenDatatable extends Controller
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
        $instansiId = $request->get('instansiId');

        $eDokumen = EDokumen::with('instansi')
            ->when($instansiId, function ($query) use ($instansiId) {
                $query->where('instansi_id', $instansiId);
            });

        return DataTables::of($eDokumen)
            ->addColumn('namaDokumen', function ($eDokumen) {
                return $eDokumen->nama;
            })
            ->addColumn('downloadFile', function ($eDokumen) {
                return view('contents.instansi.eDokumen.customColumn.downloadFile', \compact('eDokumen'));
            })
            ->addColumn('ukuranFile', function ($eDokumen) {
                return $eDokumen->ukuranDokumenHuman;
            })
            ->addColumn('namaInstansi', function ($eDokumen) {
                return $eDokumen->instansi ? $eDokumen->instansi->nama_instansi : '';
            })
            ->addColumn('action', function ($eDokumen) {
                return view('contents.instansi.eDokumen.customColumn.action', \compact('eDokumen'));
            })
            ->toJson();
    }
}
