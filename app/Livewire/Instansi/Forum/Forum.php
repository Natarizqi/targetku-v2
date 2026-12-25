<?php

namespace App\Livewire\Instansi\Forum;

use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Forum as ForumInstansi;
use App\Helpers\Helpers;

class Forum extends Component
{
    use WithPagination;

    public $search = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $search = $this->search;
        $forum = new ForumInstansi;

        $dataForum = $forum
            ->when($search, function ($query) use ($search) {
                $query->where('judul', 'LIKE', '%' . $search . '%')
                    ->orWhere('isi', 'LIKE', '%' . $search . '%');
            })
            ->withCount('komentar')
            ->latest()
            ->paginate(6);

        $data = [
            'forum' => $dataForum
        ];

        return view('livewire.instansi.forum.forum', $data);
    }

    #[On('cariData')]
    public function cariData($term)
    {
        $this->updatingSearch();
        $this->search = $term;
    }
}
