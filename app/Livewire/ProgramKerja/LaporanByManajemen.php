<?php

namespace App\Livewire\ProgramKerja;

use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

use App\Helpers\Helpers;

use App\Models\DataManajemen;

class LaporanByManajemen extends Component
{
    use WithPagination;


    public $programKerjaId;
    public $filterTanggal;
    public $paneMode;

    public $search = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $helpers = new Helpers;

        $programKerjaId = $this->programKerjaId;
        $filterTanggal = $this->filterTanggal;
        $search = $this->search;
        $now = date('Y-m-d');

        // Filter Tanggal
        $filterTanggal = $helpers->filterTanggal($filterTanggal);

        $mulai = $filterTanggal['mulai'];
        $selesai = $filterTanggal['selesai'];

        $data['dataManajemen'] = DataManajemen::checkInstansiManual()
            ->withCount([
                'programKerja as totalAnggotaProgramKerja' => function ($query) use ($mulai, $selesai) {
                    return $query->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                        return $query->whereDate('mulai_program_kerja', $mulai)->orWhereDate('batas_waktu', $mulai);
                    }, function ($query)  use ($mulai, $selesai) {
                        return $query->whereDate('batas_waktu', '>=', $mulai)
                            ->whereDate('mulai_program_kerja', '<=', $selesai);
                    });
                }
            ])
            ->kontribusiPekerjaanManajemenSemua($now, $filterTanggal)
            ->kontribusiProgramKerjaManajemenSemua($now, $filterTanggal)
            ->when($search, function ($query) use ($search) {
                $query->where('nama_lengkap', 'like', '%' . $search . '%');
            })
            ->orderBy('totalPekerjaan', 'desc')
            ->paginate(4);

        $data['randomClassColor'] = $helpers->randomClassColor();

        return view('livewire.program-kerja.laporan-by-manajemen', $data);
    }

    #[On('cariData')]
    public function cariData($term)
    {
        $this->updatingSearch();
        $this->search = $term;
    }
}
