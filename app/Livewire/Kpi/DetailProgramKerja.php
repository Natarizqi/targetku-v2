<?php

namespace App\Livewire\Kpi;

use App\Models\DataKpi;

use Livewire\Attributes\On;
use Livewire\Component;

class DetailProgramKerja extends Component
{
    public $kpiId;

    public $updateData;

    public function render()
    {
        $now = date('Y-m-d');

        $kpi = DataKpi::hitungProgramKerjaKpi($now)
            ->hitungTotalBiayaKpi()
            ->find($this->kpiId);

        $data['kpi'] = $kpi;
        $data['progressKpi'] = $kpi ? $kpi->progressKpi($kpi->totalProgramKerja, $kpi->programKerjaSelesai) : 0;
        $data['biayaKpi'] = $kpi ? $kpi->totalBiayaKpi($kpi->programKerja) : ['biayaTotal' => 'Rp 0,00'];

        return view('livewire.kpi.detail-program-kerja', $data);
    }

    #[On('updateData')]
    public function updateData($updateData = null): void
    {
        $this->updateData = $updateData;
    }
}
