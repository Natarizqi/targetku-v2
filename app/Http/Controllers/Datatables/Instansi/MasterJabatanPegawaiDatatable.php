<?php

namespace App\Http\Controllers\Datatables\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\MasterJabatan;

use Yajra\DataTables\Facades\DataTables;

class MasterJabatanPegawaiDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $instansiId = $request->get('instansiId');
        $status = $request->get('status');

        $jabatan = MasterJabatan::withoutGlobalScope('cekStatus')
            ->with('instansi')
            ->withCount('manajemen')
            ->when($instansiId, fn ($q) => $q->where('instansi_id', $instansiId))
            ->when(in_array($status, ['Y', 'T'], true), fn ($q) => $q->where('status', $status));

        return DataTables::of($jabatan)
            ->addColumn('namaJabatan', fn ($jabatan) => '<span class="font-medium text-foreground">' . e($jabatan->nama) . '</span>')
            ->addColumn('namaInstansi', fn ($jabatan) => $jabatan->instansi?->nama_instansi ?? '-')
            ->addColumn('jumlahSdm', fn ($jabatan) => view('contents.instansi.master.jabatan.customColumn.jumlahSdm', compact('jabatan'))->render())
            ->addColumn('statusData', fn ($jabatan) => view('contents.instansi.master.jabatan.customColumn.status', compact('jabatan'))->render())
            ->addColumn('action', fn ($jabatan) => view('contents.instansi.master.jabatan.customColumn.action', compact('jabatan'))->render())
            ->rawColumns(['namaJabatan', 'jumlahSdm', 'statusData', 'action'])
            ->toJson();
    }
}
