<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProgramKerjaData;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class UsersDatatable extends Controller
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
    public function __invoke(Request $request, $id)
    {
        $programKerja= ProgramKerjaData::where('id', $id)->first();
        $userProgramKerja = $programKerja->user()->get();

        return DataTables::of($userProgramKerja)
            ->addColumn('namaLengkap', function ($userProgramKerja) {
                return $userProgramKerja->nama_lengkap;
            })
            ->addColumn('jabatan', function ($userProgramKerja) {
                return $userProgramKerja->jabatan;
            })
            ->addColumn('action', function ($userProgramKerja) {
                return view('contents.programKerja.users.customColumn.action', \compact('userProgramKerja'));
            })
            ->toJson();
    }
}
