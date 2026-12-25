<?php

namespace App\Livewire\ProgramKerja;

use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

use App\Models\ProgramKerjaData;
use App\Models\ProgramKerjaDokumen;

class SemuaFilePendukung extends Component
{
    use WithPagination;

    
    public $programKerjaId;

    public $search = null;
 
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {        
        $programKerjaId = $this->programKerjaId;
        $search = $this->search;
        
        $data['dataProgramKerja'] = ProgramKerjaData::where('id', $programKerjaId)->first();
        $data['dokumenProgramKerja'] = ProgramKerjaDokumen::whereHas('pekerjaan', function ($query) use ($programKerjaId) {
                                                    $query->where('program_kerja_id', $programKerjaId);
                                                })
                                                ->when($search, function ($query) use ($search) {
                                                    $query->where('nama_dokumen', 'like', '%'.$search.'%');
                                                })
                                                ->latest()
                                                ->paginate(8);

        return view('livewire.program-kerja.semua-file-pendukung', $data);
    }

    #[On('cariData')]
    public function cariData($term)
    {
        $this->updatingSearch();
        $this->search = $term;
    }
}
