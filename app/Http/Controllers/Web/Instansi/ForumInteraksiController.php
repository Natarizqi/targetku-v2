<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;
use App\Http\Requests\Instansi\ForumInteraksiRequest;

use App\Models\Forum;
use App\Models\ForumKomentar;

class ForumInteraksiController extends Controller
{
    public Helpers $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function joinForum($id)
    {
        $forum = Forum::with('penulis')
            ->withCount(['komentar' => fn ($query) => $query->where('status', 'tampil')])
            ->find($id);

        if (! $forum) {
            abort(404);
        }

        return view('contents.instansi.forumInteraksi.index', compact('forum'));
    }

    public function sendKomentar(ForumInteraksiRequest $request)
    {
        $forum = Forum::find($request->forumId);

        if (! $forum) {
            return $this->helpers->retunJson(422, 'Forum diskusi tidak ditemukan atau di luar akses instansi Anda');
        }

        $data = [
            'forum_id' => $forum->id,
            'user_id' => Auth::id(),
            'komentar' => $request->komentar,
            'status' => 'tampil',
        ];

        if ($request->filled('parentId')) {
            $parent = ForumKomentar::where('forum_id', $forum->id)->find($request->parentId);

            if (! $parent) {
                return $this->helpers->retunJson(422, 'Komentar induk tidak valid');
            }

            $data['parent_id'] = $parent->parent_id ?? $parent->id;
        }

        $saveData = DB::transaction(fn () => ForumKomentar::create($data));

        return $saveData
            ? $this->helpers->retunJson(200, 'Komentar berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Komentar gagal ditambahkan');
    }

    public function edit($id)
    {
        $komentar = ForumKomentar::find($id);

        if (! $komentar) {
            return $this->helpers->retunJson(404, 'Data komentar tidak ditemukan');
        }

        if ($komentar->user_id !== Auth::id() && Auth::user()?->user_type !== 'App\Models\Admin') {
            return $this->helpers->retunJson(403, 'Anda tidak memiliki akses mengubah komentar ini');
        }

        return $this->helpers->retunJson(200, 'Data komentar ditemukan', $komentar);
    }

    public function update(ForumInteraksiRequest $request, $id)
    {
        $komentar = ForumKomentar::find($id);

        if (! $komentar) {
            return $this->helpers->retunJson(404, 'Data komentar tidak ditemukan');
        }

        if ($komentar->user_id !== Auth::id() && Auth::user()?->user_type !== 'App\Models\Admin') {
            return $this->helpers->retunJson(403, 'Anda tidak memiliki akses mengubah komentar ini');
        }

        $saved = DB::transaction(fn () => $komentar->update(['komentar' => $request->isi]));

        return $saved
            ? $this->helpers->retunJson(200, 'Komentar berhasil diperbarui')
            : $this->helpers->retunJson(400, 'Komentar gagal diperbarui');
    }

    public function destroy($id)
    {
        $komentar = ForumKomentar::find($id);

        if (! $komentar) {
            return $this->helpers->retunJson(404, 'Data komentar tidak ditemukan');
        }

        if ($komentar->user_id !== Auth::id() && Auth::user()?->user_type !== 'App\Models\Admin') {
            return $this->helpers->retunJson(403, 'Anda tidak memiliki akses menghapus komentar ini');
        }

        DB::transaction(fn () => $komentar->delete());

        return $this->helpers->retunJson(200, 'Komentar berhasil dihapus');
    }
}
