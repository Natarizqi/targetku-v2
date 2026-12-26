<?php

namespace App\Http\Controllers\Datatables\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\MasterUnitKerja;

use Yajra\DataTables\Facades\DataTables;

class MasterUnitKerjaDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $instansiId = $request->get('instansiId');
        $status = $request->get('status');

        $unitKerja = MasterUnitKerja::withoutGlobalScope('cekStatus')
            ->with('instansi')
            ->withCount('manajemen')
            ->when($instansiId, fn ($q) => $q->where('instansi_id', $instansiId))
            ->when(in_array($status, ['Y', 'T'], true), fn ($q) => $q->where('status', $status));

        return DataTables::of($unitKerja)
            ->addColumn('namaUnitKerja', fn ($unitKerja) => '<span class="font-medium text-foreground">' . e($unitKerja->nama) . '</span>')
            ->addColumn('namaInstansi', fn ($unitKerja) => $unitKerja->instansi?->nama_instansi ?? '-')
            ->addColumn('jumlahSdm', fn ($unitKerja) => view('contents.instansi.master.unitKerja.customColumn.jumlahSdm', compact('unitKerja'))->render())
            ->addColumn('statusData', fn ($unitKerja) => view('contents.instansi.master.unitKerja.customColumn.status', compact('unitKerja'))->render())
            ->addColumn('action', fn ($unitKerja) => view('contents.instansi.master.unitKerja.customColumn.action', compact('unitKerja'))->render())
            ->rawColumns(['namaUnitKerja', 'jumlahSdm', 'statusData', 'action'])
            ->toJson();
    }
}
