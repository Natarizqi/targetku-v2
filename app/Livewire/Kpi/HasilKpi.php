<?php

namespace App\Livewire\Kpi;

use Livewire\Attributes\On;
use Livewire\Component;

use App\Models\DataKpi;

class HasilKpi extends Component
{

    public $kpiId;
    public $updateData;

    public function render()
    {
        $kpi = new DataKpi;

        $kpiId = $this->kpiId;

        // Data KPI
        $data['kpi'] = DataKpi::where('id', $kpiId)
                                ->first();
        
        return view('livewire.kpi.hasil-kpi', $data);
    }

    #[On('updateData')]
    public function updateData($updateData = null)
    {
        $this->updateData = $updateData;
    }
}
