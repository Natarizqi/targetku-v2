<?php

namespace App\Livewire\Kpi;

use Illuminate\Support\Facades\DB;

use App\Models\DataKpi;

use Livewire\Attributes\On;
use Livewire\Component;

class RangkumanKpi extends Component
{
    public $tahun;

    public $instansiId = 'null';

    public $areaKinerja = 'null';

    public function render()
    {
        $tahun = $this->tahun ?: date('Y');
        $isAllYears = $tahun === 'all';
        $instansiId = ($this->instansiId && $this->instansiId !== 'null') ? $this->instansiId : null;
        $areaKinerja = ($this->areaKinerja && $this->areaKinerja !== 'null') ? $this->areaKinerja : null;

        $baseQuery = DataKpi::query()
            ->when($instansiId, fn ($q) => $q->where('instansi_id', $instansiId))
            ->when($areaKinerja, fn ($q) => $q->where('area_kinerja', $areaKinerja))
            ->when(! $isAllYears, fn ($q) => $q->where('tahun', $tahun));

        $summary = (clone $baseQuery)
            ->select(DB::raw('
                COUNT(*) AS totalKpi,
                COALESCE(SUM(bobot), 0) AS bobotTotal,
                COALESCE(SUM(skor_akhir), 0) AS skorAkhir,
                COUNT(DISTINCT CASE WHEN area_kinerja IS NOT NULL AND area_kinerja != "-" THEN area_kinerja END) AS totalArea
            '))
            ->first();

        $totalKpi = (int) ($summary->totalKpi ?? 0);
        $kpiTerhubung = (clone $baseQuery)->whereHas('programKerja')->count();

        return view('livewire.kpi.rangkuman-kpi', [
            'kpi' => $summary,
            'tahunAktif' => $tahun,
            'filteredSingleInstansi' => $instansiId !== null,
            'totalKpi' => $totalKpi,
            'totalArea' => (int) ($summary->totalArea ?? 0),
            'kpiTerhubung' => $kpiTerhubung,
            'persenTerhubung' => $totalKpi > 0 ? round(($kpiTerhubung / $totalKpi) * 100) : 0,
            'rataSkorAkhir' => $totalKpi > 0 ? ((float) ($summary->skorAkhir ?? 0) / $totalKpi) : 0,
        ]);
    }

    #[On('updateData')]
    public function updateData($data)
    {
        $this->instansiId = $data['instansi'] ?? 'null';
        $this->tahun = $data['tahun'] ?? date('Y');
        $this->areaKinerja = $data['areaKinerja'] ?? 'null';
    }
}
