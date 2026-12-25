<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

use App\Models\MasterKategoriProgramKerja;

class MasterKategoriProgramKerjaDatatable extends Controller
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

        $kategoriProker = MasterKategoriProgramKerja::with('instansi')
            ->when($instansiId, function ($query) use ($instansiId) {
                $query->where('instansi_id', $instansiId);
            });

        return DataTables::of($kategoriProker)
            ->addColumn('namaKategori', function ($kategoriProker) {
                return $kategoriProker->nama;
            })
            ->addColumn('namaInstansi', function ($kategoriProker) {
                return $kategoriProker->instansi->nama_instansi;
            })
            ->addColumn('action', function ($kategoriProker) {
                return view('contents.programKerja.master.kategoriProgramKerja.customColumn.action', \compact('kategoriProker'));
            })
            ->toJson();
    }
}
