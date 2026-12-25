<?php

namespace App\Livewire\ProgramKerja;

use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

use App\Models\ProgramKerjaData;
use App\Models\DataManajemen;
use App\Helpers\Helpers;

class UserManajemen extends Component
{
    use WithPagination;


    public $programKerjaId;
    public $paneMode;

    public $search = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $programKerjaId = $this->programKerjaId;
        $search = $this->search;
        $now = date('Y-m-d');
        $dataManajemen = new DataManajemen;

        $data['dataProgramKerja'] = ProgramKerjaData::where('id', $programKerjaId)->first();
        $data['userProgramKerja'] = $dataManajemen
                                        ->kontribusiManajemen($programKerjaId, $now)
                                        ->when($search, function ($query) use ($search) {
                                            $query->where('nama_lengkap', 'like', '%'.$search.'%');
                                        })
                                        ->latest()
                                        ->paginate(12);
// dd($data);

        $data['paneMode'] = $this->paneMode;
        $helpers = new Helpers;

        $data['randomClassColor'] = $helpers->randomClassColor();

        return view('livewire.program-kerja.user-manajemen', $data);
    }

    #[On('cariData')]
    public function cariData($term)
    {
        $this->updatingSearch();
        $this->search = $term;
    }
}
