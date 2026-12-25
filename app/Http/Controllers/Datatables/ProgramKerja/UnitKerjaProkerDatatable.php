<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

use App\Models\MasterUnitKerja;
use App\Models\ProgramKerjaData;

class UnitKerjaProkerDatatable extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {}

    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request, $programKerjaId)
    {
        $programKerja = ProgramKerjaData::where('id', $programKerjaId)->first();
        $instansiId = $programKerja?->instansi_id;

        $unitKerja = MasterUnitKerja::query()
            ->when($instansiId, function ($query) use ($instansiId) {
                $query->where('instansi_id', $instansiId);
            })
            ->whereHas('programKerja', function ($query) use ($programKerjaId) {
                $query->where('program_kerja_id', $programKerjaId);
            });

        return DataTables::of($unitKerja)
            ->addColumn('namaUnitKerja', function ($unitKerja) {
                return $unitKerja->nama;
            })
            ->addColumn('action', function ($unitKerja) {
                return view('contents.programKerja.unitKerja.customColumn.action', \compact('unitKerja'));
            })
            ->toJson();
    }
}
