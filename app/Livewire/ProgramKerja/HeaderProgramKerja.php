<?php

namespace App\Livewire\ProgramKerja;

use App\Models\Anggota;
use App\Models\ProgramKerjaData;
use App\Models\ProgramKerjaDokumen;
use Livewire\Attributes\On;
use Livewire\Component;

class HeaderProgramKerja extends Component
{
    public $programKerjaId;
    public $updateData;

    public function render()
    {
        $data['programKerja'] = ProgramKerjaData::where('id', $this->programKerjaId)
            ->withCount([
                'pekerjaan',
                'pekerjaan as pekerjaan_selesai_count' => fn ($q) => $q->where('status_pekerjaan', 'done'),
                'kpi',
                'unitKerja',
            ])
            ->with(['totalBiaya'])
            ->first();

        $data['dokumenCount'] = ProgramKerjaDokumen::whereHas('pekerjaan', function ($q) {
            $q->where('program_kerja_id', $this->programKerjaId);
        })->count();

        $data['anggotaCount'] = Anggota::whereHas('pekerjaan', function ($q) {
            $q->where('program_kerja_pekerjaan.program_kerja_id', $this->programKerjaId);
        })->count();

        return view('livewire.program-kerja.header-program-kerja', $data);
    }

    #[On('updateData')]
    public function updateData($updateData = null)
    {
        $this->updateData = $updateData;
    }
}
