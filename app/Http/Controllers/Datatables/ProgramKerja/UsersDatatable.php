<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\ProgramKerjaData;

use Yajra\DataTables\Facades\DataTables;

class UsersDatatable extends Controller
{
    public function __invoke(Request $request, $id)
    {
        $programKerja = ProgramKerjaData::find($id);
        $userProgramKerja = $programKerja ? $programKerja->user() : collect();

        return DataTables::of($userProgramKerja)
            ->addColumn('namaLengkap', fn ($row) => $row->nama_lengkap)
            ->addColumn('jabatan', fn ($row) => $row->jabatan)
            ->addColumn('action', fn ($userProgramKerja) => view('contents.programKerja.users.customColumn.action', compact('userProgramKerja')))
            ->rawColumns(['action'])
            ->toJson();
    }
}
