<?php

namespace App\Livewire\Kpi;

use Livewire\Attributes\On;
use Livewire\Component;

use App\Models\DataKpi;

class DetailProgramKerja extends Component
{

    public $kpiId;
    public $updateData;

    public function render()
    {
        $kpi = new DataKpi;

        $kpiId = $this->kpiId;
        $now = date('Y-m-d');

        // Data KPI
        $data['kpi'] = DataKpi::hitungProgramKerjaKpi($now)
                                ->hitungTotalBiayaKpi()
                                ->where('id', $kpiId)
                                ->first();
        
        // Progress KPI
        $data['progressKpi'] = $kpi->progressKpi($data['kpi']->totalProgramKerja, $data['kpi']->programKerjaSelesai);

        // Total Biaya KPI
        $data['biayaKpi'] = $kpi->totalBiayaKpi($data['kpi']->programKerja);

        return view('livewire.kpi.detail-program-kerja', $data);
    }

    #[On('updateData')]
    public function updateData($updateData = null)
    {
        $this->updateData = $updateData;
    }
}
