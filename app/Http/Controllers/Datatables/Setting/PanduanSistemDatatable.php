<?php

namespace App\Http\Controllers\Datatables\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

use App\Models\PanduanSistem;

class PanduanSistemDatatable extends Controller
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
        $panduanSistem = PanduanSistem::query();

        return DataTables::of($panduanSistem)
            ->addColumn('judul', function ($panduanSistem) {
                return $panduanSistem->judul;
            })
            ->addColumn('deskripsi', function ($panduanSistem) {
                return view('contents.setting.panduanSistem.customColumn.deskripsi', \compact('panduanSistem'));
            })
            ->addColumn('action', function ($panduanSistem) {
                return view('contents.setting.panduanSistem.customColumn.action', \compact('panduanSistem'));
            })
            ->addColumn('detailPanduan', function ($panduanSistem) {
                return view('contents.setting.panduanSistem.customColumn.detailPanduanSistem', compact('panduanSistem'));
            })
            ->rawColumns(['deskripsi', 'detailPanduan', 'action'])
            ->toJson();
    }
}
