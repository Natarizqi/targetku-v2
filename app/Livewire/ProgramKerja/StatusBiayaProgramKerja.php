<?php

namespace App\Livewire\ProgramKerja;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaBiaya;
use App\Models\ProgramKerjaPekerjaan;

use Livewire\Attributes\On;
use Livewire\Component;

class StatusBiayaProgramKerja extends Component
{
    public $programKerjaId;

    public $updateData;

    public function render()
    {
        $programKerjaId = $this->programKerjaId;
        $helper = Helpers::instance();

        $data['biayaTotal'] = ProgramKerjaBiaya::where('program_kerja_id', $programKerjaId)
            ->select('total_biaya')
            ->first();

        // Single aggregate query instead of 3 separate queries (sum biaya, sum anggaran, count)
        $agg = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)
            ->selectRaw('COUNT(*) as total_pekerjaan, COALESCE(SUM(biaya), 0) as total_biaya, COALESCE(SUM(anggaran), 0) as total_anggaran')
            ->first();

        $realisasiNonFormat = (float) ($agg->total_biaya ?? 0);
        $alokasiNonFormat = (float) ($agg->total_anggaran ?? 0);

        $data['totalBiayaPekerjaan'] = [
            'format' => $helper->formatRupiah($realisasiNonFormat),
            'nonFormat' => $realisasiNonFormat,
        ];
        $data['totalAnggaranPekerjaan'] = [
            'format' => $helper->formatRupiah($alokasiNonFormat),
            'nonFormat' => $alokasiNonFormat,
        ];
        $data['totalPekerjaan'] = (int) ($agg->total_pekerjaan ?? 0);

        $totalAnggaranProker = (float) ($data['biayaTotal']?->total_biaya ?? 0);
        $data['sisaAnggaran'] = $totalAnggaranProker - $realisasiNonFormat;
        $data['persentaseAlokasi'] = $totalAnggaranProker > 0
            ? round(($alokasiNonFormat / $totalAnggaranProker) * 100)
            : 0;
        $data['persentase'] = $totalAnggaranProker > 0
            ? round(($realisasiNonFormat / $totalAnggaranProker) * 100)
            : 0;

        $data['bg'] = match (true) {
            $data['persentase'] <= 50 => 'bg-success',
            $data['persentase'] <= 90 => 'bg-warning',
            default => 'bg-danger',
        };

        return view('livewire.program-kerja.status-biaya-program-kerja', $data);
    }

    #[On('updateData')]
    public function updateData($updateData = null): void
    {
        $this->updateData = $updateData;
    }
}
