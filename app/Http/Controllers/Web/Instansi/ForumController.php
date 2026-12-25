<?php

namespace App\Http\Controllers\Web\Instansi;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests\Instansi\ForumRequest;

use App\Helpers\Helpers;

use App\Models\Forum;

class ForumController extends Controller
{
    public $helpers;

    public function __construct()
    {
        $this->helpers = new Helpers;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('contents.instansi.forum.index');
    }

    public function semuaBahasan()
    {
        return view('contents.instansi.forum.pages.semuaBahasan');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ForumRequest $request)
    {
        $user = Auth::user();

        if ($user->user_type != 'App\Models\Admin') {
            $instansiId = $user->user->instansi_id;
        } else {
            $instansiId = null;
        }

        $saveData = Forum::create([
            'judul' => $request->get('judul'),
            'isi' => $request->get('isi'),
            'instansi_id' => $instansiId,
            'user_id' => $user->id,
        ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Bahasan Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Bahasan Gagal ditambahkan');

        return $response;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $forum = Forum::where('id', $id)
            ->with('penulis')
            ->first();

        $returnData = [
            'judul' => $forum->judul,
            'isi' => $forum->isi,
            'penulis' => $forum->penulis->name
        ];

        $forum ?
            $response = $this->helpers->retunJson(200, 'Bahasan ditemukan', $returnData) :
            $response = $this->helpers->retunJson(404, 'Bahasan tidak ditemukan');

        return $response;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $forum = Forum::where('id', $id)
            ->first();

        if (Auth::user()->user_type != 'App\Models\Admin') {
            if ($forum->user_id != Auth::user()->id) {
                return $this->helpers->retunJson(404, 'Bahasan tidak ditemukan');
            }
        }

        $forum ?
            $response = $this->helpers->retunJson(200, 'Bahasan ditemukan', $forum) :
            $response = $this->helpers->retunJson(404, 'Bahasan tidak ditemukan');

        return $response;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        $forum = Forum::where('id', $id)->first();

        if (Auth::user()->user_type != 'App\Models\Admin') {
            if ($forum->user_id != Auth::user()->id) {
                return $this->helpers->retunJson(404, 'Bahasan tidak ditemukan');
            }
        }

        $saveData = $forum->update([
            'judul' => $request->get('judul'),
            'isi' => $request->get('isi'),
            'user_id' => Auth::user()->id,
        ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Bahasan Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Bahasan Gagal diupdate');

        return $response;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $forum = Forum::where('id', $id)->first();

        if (Auth::user()->user_type != 'App\Models\Admin') {
            if ($forum->user_id != Auth::user()->id) {
                return $this->helpers->retunJson(404, 'Bahasan Gagal dihapus');
            }
        }

        if ($forum) {
            $forum->destroy($id);

            $response = $this->helpers->retunJson(200, 'Bahasan Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Bahasan Gagal dihapus');
        }

        return $response;
    }
}
