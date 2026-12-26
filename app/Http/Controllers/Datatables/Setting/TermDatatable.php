<?php

namespace App\Http\Controllers\Datatables\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Term;

use Yajra\DataTables\Facades\DataTables;

class TermDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $term = Term::query();

        return DataTables::of($term)
            ->addColumn('action', function ($term) {
                return view('contents.setting.term.customColumn.action', compact('term'));
            })
            ->rawColumns(['action'])
            ->toJson();
    }
}
