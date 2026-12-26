<?php

namespace App\Livewire\ProgramKerja;

use App\Models\ProgramKerjaPekerjaan;
use Livewire\Attributes\On;
use Livewire\Component;

class FilePendukung extends Component
{
    public $pekerjaanId;

    public $loadingData = true;

    public function render()
    {
        if ($this->pekerjaanId) {
            $data['pekerjaan'] = ProgramKerjaPekerjaan::where('id', $this->pekerjaanId)
                ->with('filePendukung')
                ->first();

        } else {
            $data['pekerjaan'] = null;
        }

        $data['loadingData'] = $this->loadingData;

        return view('livewire.program-kerja.file-pendukung', $data);
    }

    #[On('dataPekerjaan')]
    public function dataPekerjaan($pekerjaanId)
    {
        $this->pekerjaanId = $pekerjaanId;
        $this->loadingData = false;
    }

    #[On('loadingData')]
    public function loadingData($loadingData)
    {
        $this->loadingData = true;
    }
}
