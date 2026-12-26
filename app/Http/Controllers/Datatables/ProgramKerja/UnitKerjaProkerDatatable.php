<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\MasterUnitKerja;
use App\Models\ProgramKerjaData;

use Yajra\DataTables\Facades\DataTables;

class UnitKerjaProkerDatatable extends Controller
{
    public function __invoke(Request $request, $programKerjaId)
    {
        $instansiId = ProgramKerjaData::where('id', $programKerjaId)->value('instansi_id');

        $unitKerja = MasterUnitKerja::query()
            ->when($instansiId, fn ($query) => $query->where('instansi_id', $instansiId))
            ->whereHas('programKerja', fn ($query) => $query->where('program_kerja_id', $programKerjaId));

        return DataTables::of($unitKerja)
            ->addColumn('namaUnitKerja', fn ($row) => $row->nama)
            ->addColumn('action', fn ($unitKerja) => view('contents.programKerja.unitKerja.customColumn.action', compact('unitKerja')))
            ->rawColumns(['action'])
            ->toJson();
    }
}
