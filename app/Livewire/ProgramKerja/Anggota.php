<?php

namespace App\Livewire\ProgramKerja;

use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

use App\Models\ProgramKerjaData;
use App\Models\Anggota as AnggotaData;
use App\Helpers\Helpers;

class Anggota extends Component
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
        $anggota = new AnggotaData;

        $programKerjaId = $this->programKerjaId;
        $search = $this->search;

        $now = date('Y-m-d');

        $data['dataProgramKerja'] = ProgramKerjaData::where('id', $programKerjaId)->first();

        $data['anggota'] = $anggota->kontribusiAnggota($programKerjaId, $now)
            ->whereHas('pekerjaan', function ($query) use ($programKerjaId) {
                return $query->where('program_kerja_id', $programKerjaId);
            })
            ->when($search, function ($query) use ($search) {
                $query->where('nama_anggota', 'like', '%' . $search . '%');
            })
            ->latest()
            ->paginate(12);

        $data['paneMode'] = $this->paneMode;

        $helpers = new Helpers;
        $data['randomClassColor'] = $helpers->randomClassColor();

        return view('livewire.program-kerja.anggota', $data);
    }

    #[On('cariData')]
    public function cariData($term)
    {
        $this->updatingSearch();
        $this->search = $term;
    }
}
