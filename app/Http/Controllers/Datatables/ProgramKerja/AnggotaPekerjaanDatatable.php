<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProgramKerjaPekerjaan;
use App\Models\Anggota;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class AnggotaPekerjaanDatatable extends Controller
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
    public function __invoke(Request $request, $programKerjaId, $pekerjaanId)
    {
        $pekerjaan= ProgramKerjaPekerjaan::where('id', $pekerjaanId)->first();
        $anggota = $pekerjaan->anggota()->get();

        return DataTables::of($anggota)
            ->addColumn('namaAnggota', function ($anggota) {
                return $anggota->nama_anggota;
            })
            ->addColumn('jumlahPekerjaan', function ($anggota) {
                return view('contents.programKerja.pekerjaan.customColumn.jumlahPekerjaan', \compact('anggota'));
            })
            ->toJson();
    }
}
