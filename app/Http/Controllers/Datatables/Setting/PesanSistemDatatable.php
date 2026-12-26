<?php

namespace App\Http\Controllers\Datatables\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

use App\Models\SistemParameter;

class PesanSistemDatatable extends Controller
{
    public $helpers;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new \App\Helpers\Helpers;
    }

    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $pesanSistem = SistemParameter::where('kategori_parameter', 'pesan_sistem');

        return DataTables::of($pesanSistem)
            ->editColumn('nama_parameter', function ($pesanSistem) {
                 return ucwords(str_replace('_', ' ', $pesanSistem->nama_parameter));
            })
            ->addColumn('action', function ($pesanSistem) {
                return view('contents.setting.pesanSistem.customColumn.action', compact('pesanSistem'));
            })
            ->rawColumns(['action'])
            ->toJson();
    }
}
