<?php

namespace App\Livewire\ProgramKerja;

use Livewire\Attributes\On;
use Livewire\Component;

use App\Models\ProgramKerjaData;

class HeaderProgramKerja extends Component
{

    public $programKerjaId;
    public $updateData;

    public function render()
    {
        $programKerjaId = $this->programKerjaId;

        $data['programKerja'] = ProgramKerjaData::where('id', $programKerjaId)
            ->withCount('pekerjaan')
            ->with(['totalBiaya'])
            ->first();

        return view('livewire.program-kerja.header-program-kerja', $data);
    }

    #[On('updateData')]
    public function updateData($updateData = null)
    {
        $this->updateData = $updateData;
    }
}
