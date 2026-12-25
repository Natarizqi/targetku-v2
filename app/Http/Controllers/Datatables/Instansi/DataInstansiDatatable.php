<?php

namespace App\Http\Controllers\Datatables\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

use App\Models\DataInstansi;

class DataInstansiDatatable extends Controller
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
        $dataInstansi = DataInstansi::with('paketSubscribe')->withoutGlobalScope('statusAktif');

        return DataTables::of($dataInstansi)
            ->addColumn('namaInstansi', function ($dataInstansi) {
                return view('contents.instansi.dataInstansi.customColumn.namaInstansi', \compact('dataInstansi'));
            })
            ->addColumn('kodeInstansi', function ($dataInstansi) {
                return $dataInstansi->kode_instansi ?? '';
            })
            ->addColumn('telpEmail', function ($dataInstansi) {
                return view('contents.instansi.dataInstansi.customColumn.telpEmail', \compact('dataInstansi'));
            })
            ->addColumn('ketStatus', function ($dataInstansi) {
                $status = $dataInstansi->status == 'Y' ? 'Aktif' : 'Tidak Aktif';
                return $status;
            })
            ->addColumn('subscribe', function ($dataInstansi) {
                return view('contents.instansi.dataInstansi.customColumn.subscribe', \compact('dataInstansi'));
            })
            ->addColumn('action', function ($dataInstansi) {
                return view('contents.instansi.dataInstansi.customColumn.action', \compact('dataInstansi'));
            })
            ->toJson();
    }
}
