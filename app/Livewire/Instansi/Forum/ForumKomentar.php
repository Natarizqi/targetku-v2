<?php

namespace App\Livewire\Instansi\Forum;

use Livewire\Attributes\On;
use Livewire\Component;
use App\Helpers\Helpers;
use App\Models\Forum;
use App\Models\ForumKomentar as Komentar;

class ForumKomentar extends Component
{

    public $forumId;
    public $search = null;


    public function render()
    {
        $forumId = $this->forumId;
        $helpers = new Helpers;
        $newForum = new Forum;
        $forum = $newForum->where('id', $forumId)->first();
        $newKomentar = new Komentar;

        $komentar = $newKomentar->where('forum_id', $forumId)
            ->where('parent_id', null)
            ->where('status', 'tampil')
            ->with([
                'user',
                'child' => function ($query) {
                    $query->where('status', 'tampil')->with('user');
                }
            ])
            ->get();

        $data = [
            'komentar' => $komentar,
            'forum' => $forum,
            'randomClassColor' => $helpers->randomClassColor()
        ];

        return view('livewire.instansi.forum.forum-komentar', $data);
    }

    #[On('refresh')]
    public function refresh($forumId)
    {
        $this->forumId = $forumId;
    }
}
