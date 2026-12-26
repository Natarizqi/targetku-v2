<?php

namespace App\Livewire\ProgramKerja;

use Livewire\Attributes\On;
use Livewire\Component;

use App\Models\ProgramKerjaData;
use App\Models\ProgramKerjaPekerjaan;

class StatistikSemuaProgramKerja extends Component
{
    public $updateData;

    public function render()
    {
        $programKerja = new ProgramKerjaData;

        $data['statProgramKerja'] = $programKerja->rangkumanSemuaProgramKerja();
        $data['biayaProgramKerja'] = $programKerja->totalBiayaSemuaProgramKerja();

        $totalPagu = (float) ($data['biayaProgramKerja']['biayaTotalRaw'] ?? 0);
        $totalRealisasi = (float) ProgramKerjaPekerjaan::query()
            ->whereHas('programKerja', function ($q) {
                $q->whereDate('batas_waktu', '>=', date('Y') . '-01-01')
                    ->whereDate('mulai_program_kerja', '<=', date('Y') . '-12-31');
            })
            ->sum('biaya');

        $data['totalPaguRaw'] = $totalPagu;
        $data['totalRataRaw'] = (float) ($data['statProgramKerja']['totalProgramKerja'] ?? 0) > 0
            ? $totalPagu / (int) $data['statProgramKerja']['totalProgramKerja']
            : 0;
        $data['totalRealisasiRaw'] = $totalRealisasi;
        $data['persenSerapan'] = $totalPagu > 0 ? round(($totalRealisasi / $totalPagu) * 100) : 0;

        return view('livewire.program-kerja.statistik-semua-program-kerja', $data);
    }

    #[On('updateData')]
    public function updateData($updateData = null)
    {
        $this->updateData = $updateData;
    }
}
