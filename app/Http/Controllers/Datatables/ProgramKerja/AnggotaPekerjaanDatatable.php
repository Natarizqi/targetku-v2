<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use App\Models\ProgramKerjaPekerjaan;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AnggotaPekerjaanDatatable extends Controller
{
    public function __invoke(Request $request, $programKerjaId, $pekerjaanId)
    {
        $pekerjaan = ProgramKerjaPekerjaan::find($pekerjaanId);
        $anggota = $pekerjaan ? $pekerjaan->anggota() : collect();

        return DataTables::of($anggota)
            ->addColumn('namaAnggota', fn ($row) => $row->nama_anggota)
            ->addColumn('jumlahPekerjaan', fn ($anggota) => view('contents.programKerja.pekerjaan.customColumn.jumlahPekerjaan', compact('anggota')))
            ->rawColumns(['jumlahPekerjaan'])
            ->toJson();
    }
}
