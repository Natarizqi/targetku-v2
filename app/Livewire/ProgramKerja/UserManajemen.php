<?php

namespace App\Livewire\ProgramKerja;

use App\Helpers\Helpers;

use App\Models\DataManajemen;
use App\Models\ProgramKerjaData;

use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class UserManajemen extends Component
{
    use WithPagination;

    public $programKerjaId;

    public $paneMode;

    public $search = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $programKerjaId = $this->programKerjaId;
        $search = $this->search;
        $now = date('Y-m-d');

        return view('livewire.program-kerja.user-manajemen', [
            'dataProgramKerja' => ProgramKerjaData::find($programKerjaId),
            'userProgramKerja' => DataManajemen::kontribusiManajemen($programKerjaId, $now)
                ->when($search, fn ($query) => $query->where('nama_lengkap', 'like', '%' . $search . '%'))
                ->latest()
                ->paginate(12),
            'paneMode' => $this->paneMode,
            'randomClassColor' => Helpers::instance()->randomClassColor(),
        ]);
    }

    #[On('cariData')]
    public function cariData($term): void
    {
        $this->search = $term;
        $this->resetPage();
    }
}
