<?php

namespace App\Http\Controllers\Datatables\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Helpers\Helpers;

use App\Models\SistemParameter;

use Yajra\DataTables\Facades\DataTables;

class PesanSistemDatatable extends Controller
{
    public $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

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
