<?php

namespace App\Livewire\Setting;

use App\Models\PanduanSistem;

use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class PanduanSistemListShow extends Component
{
    use WithPagination;

    public $search = null;

    public $mode = 'list';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $search = trim((string) ($this->search ?? ''));
        $mode = $this->mode;
        $paginate = $mode === 'list' ? 9 : 3;

        $panduanSistem = PanduanSistem::query()
            ->with(['lampiranFile'])
            ->withCount('lampiranFile')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('judul', 'like', '%' . $search . '%')
                        ->orWhere('deskripsi', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('id', 'asc')
            ->paginate($paginate);

        $this->dispatch('tampilkanDataPanduanSistem');

        return view('livewire.setting.panduan-sistem-list-show', [
            'panduanSistem' => $panduanSistem,
            'mode' => $mode,
        ]);
    }

    #[On('cariData')]
    public function cariData($dataFilter): void
    {
        $this->search = $dataFilter['search'] ?? '';
        $this->resetPage();
    }
}
