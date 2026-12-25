<?php

namespace App\Http\Controllers\Datatables\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;

use App\Models\Forum;

class ForumDatatable extends Controller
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
    public function __invoke(Request $request)
    {
        $forum = Forum::where('user_id', Auth::user()->id)->with('penulis');

        return DataTables::of($forum)
            ->addColumn('judulBahasan', function ($forum) {
                return $forum->judul;
            })
            ->addColumn('penulis', function ($forum) {
                $penulis = $forum->penulis->name;

                return view('contents.instansi.forum.customColumn.penulis', \compact('penulis'));
            })
            ->addColumn('bukaForum', function ($forum) {
                return view('contents.instansi.forum.customColumn.bukaForum', \compact('forum'));
            })
            ->addColumn('action', function ($forum) {
                return view('contents.instansi.forum.customColumn.action', \compact('forum'));
            })
            ->toJson();
    }
}
