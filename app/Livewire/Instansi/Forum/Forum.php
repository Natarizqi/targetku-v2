<?php

namespace App\Livewire\Instansi\Forum;

use App\Models\Forum as ForumInstansi;

use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Forum extends Component
{
    use WithPagination;

    public $search = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $search = trim((string) ($this->search ?? ''));

        $dataForum = ForumInstansi::query()
            ->with('penulis')
            ->withCount('komentar')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('judul', 'LIKE', '%' . $search . '%')
                        ->orWhere('isi', 'LIKE', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(9);

        return view('livewire.instansi.forum.forum', [
            'forum' => $dataForum,
        ]);
    }

    #[On('cariData')]
    public function cariData($term): void
    {
        $this->search = $term;
        $this->resetPage();
    }
}
