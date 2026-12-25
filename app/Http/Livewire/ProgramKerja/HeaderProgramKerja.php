<?php

namespace App\Http\Livewire\ProgramKerja;

use Livewire\Component;

use App\Models\ProgramKerjaData;

class HeaderProgramKerja extends Component
{
    protected $listeners = ['updateData'];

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

    public function updateData($updateData)
    {
        $this->$updateData = $updateData;
    }
}
