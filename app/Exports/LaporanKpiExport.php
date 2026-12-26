<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;

use App\Models\DataInstansi;
use App\Models\DataKpi;

use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LaporanKpiExport implements FromView, ShouldAutoSize
{
    public $instansiId;

    public $tahun;

    public function __construct($instansiId, $tahun)
    {
        $this->instansiId = $instansiId;
        $this->tahun = $tahun;
    }

    public function view(): View
    {
        $now = date('Y-m-d');
        $instansiId = $this->instansiId;
        $tahun = $this->tahun;

        $kpi = DataKpi::hitungProgramKerjaKpi($now)
            ->with(['areaKinerjaUtama', 'namaKpi'])
            ->hitungTotalBiayaKpi()
            ->when($instansiId, function ($query) use ($instansiId) {
                $query->where('instansi_id', $instansiId);
            })
            ->when($tahun, function ($query) use ($tahun) {
                $query->where('tahun', $tahun);
            })
            ->get();

        $instansi = $instansiId ? DataInstansi::find($instansiId) : null;

        return view('contents.programKerja.laporan.laporanByKpiExport', [
            'kpi' => $kpi,
            'instansi' => $instansi,
            'tahun' => $tahun,
        ]);
    }
}
