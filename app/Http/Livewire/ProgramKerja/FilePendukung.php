<?php

namespace App\Http\Livewire\ProgramKerja;

use Livewire\Component;

use App\Models\ProgramKerjaPekerjaan;

class FilePendukung extends Component
{
    protected $listeners = ['dataPekerjaan', 'loadingData'];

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

    public function dataPekerjaan($pekerjaanId)
    {
        $this->pekerjaanId = $pekerjaanId;
        $this->loadingData = false;
    }

    public function loadingData($loadingData)
    {
        $this->loadingData = true;
    }
}
