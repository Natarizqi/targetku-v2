<?php

namespace App\Http\Livewire\Kpi;

use Livewire\Component;

use App\Models\DataKpi;

class HasilKpi extends Component
{
    protected $listeners = ['updateData'];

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

    public function updateData($updateData)
    {
        $this->$updateData = $updateData;
    }
}
