<?php

namespace App\Livewire\Instansi\Forum;

use App\Helpers\Helpers;

use App\Models\Forum;
use App\Models\ForumKomentar as Komentar;

use Livewire\Attributes\On;
use Livewire\Component;

class ForumKomentar extends Component
{
    public $forumId;

    public $search = null;

    public function render()
    {
        $forum = Forum::find($this->forumId);

        $komentar = Komentar::where('forum_id', $this->forumId)
            ->whereNull('parent_id')
            ->where('status', 'tampil')
            ->with([
                'user:id,name',
                'child' => fn ($query) => $query->where('status', 'tampil')->with('user:id,name'),
            ])
            ->get();

        return view('livewire.instansi.forum.forum-komentar', [
            'komentar' => $komentar,
            'forum' => $forum,
            'randomClassColor' => Helpers::instance()->randomClassColor(),
        ]);
    }

    #[On('refresh')]
    public function refresh($forumId): void
    {
        $this->forumId = $forumId;

        $totalKomentar = Komentar::where('forum_id', $this->forumId)
            ->where('status', 'tampil')
            ->count();

        $this->dispatch('forum-komentar-updated', count: $totalKomentar);
    }
}
