<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\MasterKategoriProgramKerja;

use Yajra\DataTables\Facades\DataTables;

class MasterKategoriProgramKerjaDatatable extends Controller
{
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
