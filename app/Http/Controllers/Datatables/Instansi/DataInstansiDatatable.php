<?php

namespace App\Http\Controllers\Datatables\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\DataInstansi;

use Yajra\DataTables\Facades\DataTables;

class DataInstansiDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        if (! $this->isSuperAdmin()) {
            abort(403, 'Menu Data Instansi hanya dapat diakses oleh Super Admin.');
        }

        $status = $request->get('status');
        $statusReg = $request->get('status_reg');

        $dataInstansi = DataInstansi::withoutGlobalScope('statusAktif')
            ->with('paketSubscribe')
            ->withCount('manajemen')
            ->when(in_array($status, ['Y', 'N'], true), fn ($q) => $q->where('status', $status))
            ->when(in_array($statusReg, ['Menunggu', 'Setuju', 'Ditolak'], true), fn ($q) => $q->where('status_reg', $statusReg));

        return DataTables::of($dataInstansi)
            ->addColumn('namaInstansi', fn ($dataInstansi) => view('contents.instansi.dataInstansi.customColumn.namaInstansi', compact('dataInstansi'))->render())
            ->addColumn('telpEmail', fn ($dataInstansi) => view('contents.instansi.dataInstansi.customColumn.telpEmail', compact('dataInstansi'))->render())
            ->addColumn('ketStatus', fn ($dataInstansi) => view('contents.instansi.dataInstansi.customColumn.status', compact('dataInstansi'))->render())
            ->addColumn('subscribe', fn ($dataInstansi) => view('contents.instansi.dataInstansi.customColumn.subscribe', compact('dataInstansi'))->render())
            ->addColumn('action', fn ($dataInstansi) => view('contents.instansi.dataInstansi.customColumn.action', compact('dataInstansi'))->render())
            ->rawColumns(['namaInstansi', 'telpEmail', 'ketStatus', 'subscribe', 'action'])
            ->toJson();
    }
}
