<?php

namespace App\Http\Controllers\Datatables\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Forum;

use Yajra\DataTables\Facades\DataTables;

class ForumDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $forum = Forum::where('user_id', Auth::id())
            ->with('penulis')
            ->withCount('komentar');

        return DataTables::of($forum)
            ->addColumn('judulBahasan', function ($forum) {
                return $forum->judul;
            })
            ->addColumn('penulis', function ($forum) {
                $penulis = $forum->penulis?->name ?? '-';

                return view('contents.instansi.forum.customColumn.penulis', compact('penulis'));
            })
            ->addColumn('bukaForum', function ($forum) {
                return view('contents.instansi.forum.customColumn.bukaForum', compact('forum'));
            })
            ->addColumn('action', function ($forum) {
                return view('contents.instansi.forum.customColumn.action', compact('forum'));
            })
            ->rawColumns(['penulis', 'bukaForum', 'action'])
            ->toJson();
    }
}
