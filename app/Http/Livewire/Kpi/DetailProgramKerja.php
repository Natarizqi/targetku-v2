<?php

namespace App\Http\Livewire\Kpi;

use Livewire\Component;

use App\Models\DataKpi;

class DetailProgramKerja extends Component
{
    protected $listeners = ['updateData'];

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

    public function updateData($updateData)
    {
        $this->$updateData = $updateData;
    }
}
