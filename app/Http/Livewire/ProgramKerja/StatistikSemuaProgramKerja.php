<?php

namespace App\Http\Livewire\ProgramKerja;

use Livewire\Component;

use App\Models\ProgramKerjaData;

class StatistikSemuaProgramKerja extends Component
{
    protected $listeners = ['updateData'];

    public $updateData;

    public function render()
    {
        $programKerja = new ProgramKerjaData;

        $data['statProgramKerja'] = $programKerja->rangkumanSemuaProgramKerja();
        $data['biayaProgramKerja'] = $programKerja->totalBiayaSemuaProgramKerja();

        return view('livewire.program-kerja.statistik-semua-program-kerja', $data);
    }

    public function updateData($updateData)
    {
        $this->$updateData = $updateData;
    }
}
