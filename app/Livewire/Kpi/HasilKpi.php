<?php

namespace App\Livewire\Kpi;

use App\Models\DataKpi;

use Livewire\Attributes\On;
use Livewire\Component;

class HasilKpi extends Component
{
    public $kpiId;

    public $updateData;

    public function render()
    {
        return view('livewire.kpi.hasil-kpi', [
            'kpi' => DataKpi::find($this->kpiId),
        ]);
    }

    #[On('updateData')]
    public function updateData($updateData = null): void
    {
        $this->updateData = $updateData;
    }
}
