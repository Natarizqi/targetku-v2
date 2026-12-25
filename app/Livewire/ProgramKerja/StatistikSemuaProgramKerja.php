<?php

namespace App\Livewire\ProgramKerja;

use Livewire\Attributes\On;
use Livewire\Component;

use App\Models\ProgramKerjaData;

class StatistikSemuaProgramKerja extends Component
{

    public $updateData;

    public function render()
    {
        $programKerja = new ProgramKerjaData;

        $data['statProgramKerja'] = $programKerja->rangkumanSemuaProgramKerja();
        $data['biayaProgramKerja'] = $programKerja->totalBiayaSemuaProgramKerja();

        return view('livewire.program-kerja.statistik-semua-program-kerja', $data);
    }

    #[On('updateData')]
    public function updateData($updateData = null)
    {
        $this->updateData = $updateData;
    }
}
