<?php

namespace App\Http\Controllers\Datatables\Instansi;

use App\Http\Controllers\Controller;
use App\Models\DataManajemen;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class DataManajemenDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $instansiId = $request->instansi_manajemen_id === 'semua' ? '' : $request->instansi_manajemen_id;
        $unitKerjaId = $request->get('unit_kerja_id');
        $status = $request->get('status');

        $manajemen = DataManajemen::checkInstansiManual()
            ->when($instansiId, fn ($q) => $q->where('instansi_id', $instansiId))
            ->when($unitKerjaId, fn ($q) => $q->where('unit_kerja_id', $unitKerjaId))
            ->when(in_array($status, ['Y', 'N'], true), fn ($q) => $q->where('status', $status))
            ->with(['paketSubscribe', 'instansiManajemen', 'unitKerja', 'jabatanPegawai', 'user']);

        return DataTables::of($manajemen)
            ->addColumn('identitas', fn ($manajemen) => view('contents.instansi.dataManajemen.customColumn.identitas', compact('manajemen'))->render())
            ->filterColumn('identitas', function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('data_manajemen.nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('data_manajemen.noreg', 'like', "%{$keyword}%")
                        ->orWhere('data_manajemen.no_hp', 'like', "%{$keyword}%")
                        ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$keyword}%"))
                        ->orWhereHas('instansiManajemen', fn ($i) => $i->where('nama_instansi', 'like', "%{$keyword}%"));
                });
            })
            ->orderColumn('identitas', 'data_manajemen.nama_lengkap $1')
            ->addColumn('jabatanUnit', fn ($manajemen) => view('contents.instansi.dataManajemen.customColumn.jabatanUnit', compact('manajemen'))->render())
            ->addColumn('kontak', fn ($manajemen) => view('contents.instansi.dataManajemen.customColumn.kontak', compact('manajemen'))->render())
            ->addColumn('subscribe', fn ($dataInstansi) => view('contents.instansi.dataManajemen.customColumn.subscribe', compact('dataInstansi'))->render())
            ->addColumn('status', fn ($manajemen) => view('contents.instansi.dataManajemen.customColumn.status', compact('manajemen'))->render())
            ->addColumn('action', fn ($manajemen) => view('contents.instansi.dataManajemen.customColumn.action', compact('manajemen'))->render())
            ->rawColumns(['identitas', 'jabatanUnit', 'kontak', 'subscribe', 'status', 'action'])
            ->toJson();
    }
}
