<?php

namespace App\Http\Controllers\Datatables\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Anggota;

use Yajra\DataTables\Facades\DataTables;

class DataKaryawanDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $instansiId = $request->get('instansiId');
        $unitKerjaId = $request->get('unitKerjaId');
        $status = $request->get('status');
        $now = date('Y-m-d');

        $karyawan = Anggota::with(['instansi', 'jabatan', 'unitKerja'])
            ->kontribusiSemua($now)
            ->when($instansiId, fn ($q) => $q->where('instansi_id', $instansiId))
            ->when($unitKerjaId, fn ($q) => $q->where('unit_kerja_id', $unitKerjaId))
            ->when(in_array($status, ['Y', 'T'], true), fn ($q) => $q->where('status', $status));

        return DataTables::of($karyawan)
            ->addColumn('identitas', fn ($karyawan) => view('contents.instansi.dataKaryawan.customColumn.identitas', compact('karyawan'))->render())
            ->filterColumn('identitas', function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('anggota.nama_anggota', 'like', "%{$keyword}%")
                        ->orWhere('anggota.no_hp', 'like', "%{$keyword}%")
                        ->orWhereHas('instansi', fn ($i) => $i->where('nama_instansi', 'like', "%{$keyword}%"))
                        ->orWhereHas('jabatan', fn ($j) => $j->where('nama', 'like', "%{$keyword}%"))
                        ->orWhereHas('unitKerja', fn ($u) => $u->where('nama', 'like', "%{$keyword}%"));
                });
            })
            ->orderColumn('identitas', 'anggota.nama_anggota $1')
            ->addColumn('jabatanUnit', fn ($karyawan) => view('contents.instansi.dataKaryawan.customColumn.jabatanUnit', compact('karyawan'))->render())
            ->addColumn('bebanKerja', fn ($karyawan) => view('contents.instansi.dataKaryawan.customColumn.bebanKerja', compact('karyawan'))->render())
            ->addColumn('statusData', fn ($karyawan) => view('contents.instansi.dataKaryawan.customColumn.status', compact('karyawan'))->render())
            ->addColumn('action', fn ($karyawan) => view('contents.instansi.dataKaryawan.customColumn.action', compact('karyawan'))->render())
            ->rawColumns(['identitas', 'jabatanUnit', 'bebanKerja', 'statusData', 'action'])
            ->toJson();
    }
}
