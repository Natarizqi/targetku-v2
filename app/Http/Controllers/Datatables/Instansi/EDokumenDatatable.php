<?php

namespace App\Http\Controllers\Datatables\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\EDokumen;

use Yajra\DataTables\Facades\DataTables;

class EDokumenDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $instansiId = $request->get('instansiId');

        $eDokumen = EDokumen::with('instansi')
            ->when($instansiId, fn ($q) => $q->where('instansi_id', $instansiId));

        return DataTables::of($eDokumen)
            ->addColumn('dokumen', fn ($eDokumen) => view('contents.instansi.eDokumen.customColumn.dokumen', compact('eDokumen'))->render())
            ->filterColumn('dokumen', function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('e_dokumen.nama', 'like', "%{$keyword}%")
                        ->orWhere('e_dokumen.nama_dokumen', 'like', "%{$keyword}%")
                        ->orWhereHas('instansi', fn ($i) => $i->where('nama_instansi', 'like', "%{$keyword}%"));
                });
            })
            ->orderColumn('dokumen', 'e_dokumen.nama $1')
            ->addColumn('ukuran', fn ($eDokumen) => view('contents.instansi.eDokumen.customColumn.ukuran', compact('eDokumen'))->render())
            ->addColumn('namaInstansi', fn ($eDokumen) => $eDokumen->instansi?->nama_instansi ?? '-')
            ->addColumn('action', fn ($eDokumen) => view('contents.instansi.eDokumen.customColumn.action', compact('eDokumen'))->render())
            ->rawColumns(['dokumen', 'ukuran', 'action'])
            ->toJson();
    }
}
