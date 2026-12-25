<?php

namespace App\Livewire\ProgramKerja;

use Livewire\Attributes\On;
use Livewire\Component;

use App\Models\ProgramKerjaBiaya;
use App\Models\ProgramKerjaPekerjaan;

class StatusBiayaProgramKerja extends Component
{

    public $programKerjaId;
    public $updateData;

    public function render()
    {
        $programKerjaId = $this->programKerjaId;

        // Hitung Sisa Biaya
        // Total Biaya Program Kerja
        $data['biayaTotal'] = ProgramKerjaBiaya::where('program_kerja_id', $programKerjaId)->select('total_biaya')->first();

        // Total Biaya Pekerjaan
        $pekerjaan = new ProgramKerjaPekerjaan;
        $data['totalBiayaPekerjaan'] = $pekerjaan->getTotalBiayaPekerjaan($programKerjaId);
        $data['totalAnggaranPekerjaan'] = $pekerjaan->getTotalAnggaranPekerjaan($programKerjaId);

        // Total Pekerjaan
        $data['totalPekerjaan'] = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)->count();

        // Persentase
        $totalAnggaranProker = (float) ($data['biayaTotal']?->total_biaya ?? 0);
        if ($totalAnggaranProker == 0) {
            $data['persentase'] = 0;
        } else {
            $data['persentase'] = round($data['totalBiayaPekerjaan']['nonFormat'] / $totalAnggaranProker * 100);
        }

        if ($data['persentase'] <= 50) {
            $data['bg'] = 'bg-success';
        } else if($data['persentase'] > 50 && $data['persentase'] <= 90) {
            $data['bg'] = 'bg-warning';
        } else if($data['persentase'] > 90) {
            $data['bg'] = 'bg-danger';
        }
        
        return view('livewire.program-kerja.status-biaya-program-kerja', $data);
    }

    #[On('updateData')]
    public function updateData($updateData = null)
    {
        $this->updateData = $updateData;
    }
}
