<?php

namespace App\Http\Livewire\ProgramKerja;

use Livewire\Component;

use App\Models\ProgramKerjaBiaya;
use App\Models\ProgramKerjaPekerjaan;

class StatusBiayaProgramKerja extends Component
{
    protected $listeners = ['updateData'];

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
        if ($data['biayaTotal']->total_biaya == 0) {
            $data['persentase'] = 0;
        } else {
            $data['persentase'] = round($data['totalBiayaPekerjaan']['nonFormat']/$data['biayaTotal']->total_biaya * 100);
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

    public function updateData($updateData)
    {
        $this->$updateData = $updateData;
    }
}
