<?php

namespace App\Http\Controllers\Datatables\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

use App\Models\MasterSubscribeManajemen;

class PaketSubscribeManajemenDatatable extends Controller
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
        $paketSubscribe = MasterSubscribeManajemen::query();

        return DataTables::of($paketSubscribe)
            ->addColumn('action', function ($paketSubscribe) {
                return view('contents.setting.paketSubscribeManajemen.customColumn.action', \compact('paketSubscribe'));
            })
            ->toJson();
    }
}
