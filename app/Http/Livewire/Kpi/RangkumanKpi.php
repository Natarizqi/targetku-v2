<?php

namespace App\Http\Livewire\Kpi;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

use App\Models\DataKpi;

class RangkumanKpi extends Component
{
    protected $listeners = ['updateData'];

    public $tahun;
    public $instansiId = 'null';

    public function render()
    {
        if ($this->tahun == null) {
            $tahun = date('Y');
        } else {
            $tahun = $this->tahun;
        }

        if ($this->instansiId == 'null') {
            $instansiId = null;
        } else {
            $instansiId = $this->instansiId;
        }

        $data['kpi'] = DataKpi::select(DB::raw('
                                    SUM(bobot) AS "bobotTotal",
                                    SUM(skor_akhir) AS "skorAkhir"
                                '))
            ->when($instansiId, function ($query) use ($instansiId) {
                $query->where('instansi_id', $instansiId);
            })
            ->where('tahun', $tahun)
            ->first();

        return view('livewire.kpi.rangkuman-kpi', $data);
    }

    public function updateData($data)
    {
        $this->instansiId = $data['instansi'];
        $this->tahun = $data['tahun'];
    }
}
