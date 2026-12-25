<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Instansi\ForumInteraksiRequest;

use App\Helpers\Helpers;

use App\Models\Forum;
use App\Models\ForumKomentar;
use Complex\Functions;

class ForumInteraksiController extends Controller
{
    public $helpers;

    public function __construct()
    {
        $this->helpers = new Helpers;
    }

    public function joinForum($id)
    {
        $forum = Forum::where('id', $id)->with('penulis')->withCount('komentar')->first();

        $data = [
            'forum' => $forum
        ];
        return view('contents.instansi.forumInteraksi.index', $data);
    }

    public function sendKomentar(ForumInteraksiRequest $request)
    {
        $data = [
            'forum_id' => $request->forumId,
            'user_id' => Auth::user()->id,
            'komentar' => $request->komentar,
            'status' => 'tampil'
        ];

        if ($request->parentId) {
            $data['parent_id'] = $request->parentId;
        }

        $saveData = ForumKomentar::create($data);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Komentar Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Komentar Gagal ditambahkan');

        return $response;
    }


    public function edit($id)
    {
        $komentar = ForumKomentar::where('id', $id)->first();
        $komentar ?
            $response = $this->helpers->retunJson(200, 'Data Komentar ditemukan', $komentar) :
            $response = $this->helpers->retunJson(404, 'Data Komentar tidak ditemukan');

        return $response;
    }


    public function destroy($id)
    {
        $komentar = ForumKomentar::where('id', $id)->first();

        if ($komentar) {
            $komentar->destroy($id);
            $response = $this->helpers->retunJson(200, 'Komentar Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Komentar Gagal dihapus');
        }

        return $response;
    }

    public function update(ForumInteraksiRequest $request, $id)
    {
        $komentar = ForumKomentar::where('id', $id)->first();

        $saveData = $komentar->update([
            'komentar' => $request->isi
        ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Komentar Berhasil diperbarui') :
            $response = $this->helpers->retunJson(400, 'Komentar Gagal diperbarui');

        return $response;
    }
}
