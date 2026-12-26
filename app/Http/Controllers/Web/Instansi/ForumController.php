<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;
use App\Http\Requests\Instansi\ForumRequest;

use App\Models\Forum;

class ForumController extends Controller
{
    public Helpers $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        return view('contents.instansi.forum.index');
    }

    public function semuaBahasan()
    {
        return view('contents.instansi.forum.pages.semuaBahasan');
    }

    public function store(ForumRequest $request)
    {
        $user = Auth::user();
        $instansiId = $user->user_type !== 'App\Models\Admin' ? ($user->user?->instansi_id ?? null) : null;

        $saveData = DB::transaction(fn () => Forum::create([
            'judul' => $request->get('judul'),
            'isi' => $request->get('isi'),
            'instansi_id' => $instansiId,
            'user_id' => $user->id,
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Bahasan berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Bahasan gagal ditambahkan');
    }

    public function show($id)
    {
        $forum = Forum::with('penulis')->find($id);

        if (! $forum) {
            return $this->helpers->retunJson(404, 'Bahasan tidak ditemukan');
        }

        return $this->helpers->retunJson(200, 'Bahasan ditemukan', [
            'judul' => $forum->judul,
            'isi' => $forum->isi,
            'penulis' => $forum->penulis?->name ?? '-',
        ]);
    }

    public function edit($id)
    {
        $forum = Forum::find($id);

        if (! $forum) {
            return $this->helpers->retunJson(404, 'Bahasan tidak ditemukan');
        }

        if (Auth::user()?->user_type !== 'App\Models\Admin' && $forum->user_id !== Auth::id()) {
            return $this->helpers->retunJson(404, 'Bahasan tidak ditemukan');
        }

        return $this->helpers->retunJson(200, 'Bahasan ditemukan', $forum);
    }

    public function update(ForumRequest $request, $id)
    {
        $forum = Forum::find($id);

        if (! $forum) {
            return $this->helpers->retunJson(404, 'Bahasan tidak ditemukan');
        }

        if (Auth::user()?->user_type !== 'App\Models\Admin' && $forum->user_id !== Auth::id()) {
            return $this->helpers->retunJson(403, 'Anda tidak memiliki akses mengubah bahasan ini');
        }

        $saved = DB::transaction(fn () => $forum->update([
            'judul' => $request->get('judul'),
            'isi' => $request->get('isi'),
        ]));

        return $saved
            ? $this->helpers->retunJson(200, 'Bahasan berhasil diperbarui')
            : $this->helpers->retunJson(400, 'Bahasan gagal diperbarui');
    }

    public function destroy($id)
    {
        $forum = Forum::find($id);

        if (! $forum) {
            return $this->helpers->retunJson(404, 'Bahasan tidak ditemukan');
        }

        if (Auth::user()?->user_type !== 'App\Models\Admin' && $forum->user_id !== Auth::id()) {
            return $this->helpers->retunJson(403, 'Anda tidak memiliki akses menghapus bahasan ini');
        }

        DB::transaction(fn () => $forum->delete());

        return $this->helpers->retunJson(200, 'Bahasan berhasil dihapus');
    }
}
