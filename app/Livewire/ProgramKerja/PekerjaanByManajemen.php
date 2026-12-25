<?php

namespace App\Livewire\ProgramKerja;

use Livewire\Attributes\On;
use Livewire\Component;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaPekerjaan;

class PekerjaanByManajemen extends Component
{

    public $filterTanggal;
    public $mode;
    public $status;
    public $manajemenId;
    public $title;
    public $search;

    public function render()
    {
        $helpers = new Helpers;

        $filterTanggal = $this->filterTanggal;
        $mode = $this->mode;
        $now = date('Y-m-d');
        $status = $this->status;
        $manajemenId = $this->manajemenId;
        $search = $this->search;

        // Filter Tanggal
        $filterTanggal = $helpers->filterTanggal($filterTanggal);

        $mulai = $filterTanggal['mulai'];
        $selesai = $filterTanggal['selesai'];

        $data['mode'] = $mode;
        $data['title'] = $this->title;

        if ($mode == null) {
            return view('livewire.program-kerja.pekerjaan-by-manajemen', $data);
        }

        // Mapping
        $statusAktifitas = ['on progress', 'done', 'hold'];

        $data['pekerjaan'] = ProgramKerjaPekerjaan::query()
            ->whereHas('leader', function ($query) use ($manajemenId) {
                return $query->where('id', $manajemenId);
            })
            ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                return $query->whereDate('batas_waktu', $mulai)->orWhereDate('batas_waktu', $mulai);
            }, function ($query)  use ($mulai, $selesai) {
                return $query->whereDate('batas_waktu', '>=', $mulai)
                    ->whereDate('batas_waktu', '<=', $selesai);
            })
            ->when(in_array($status, $statusAktifitas), function ($query) use ($status, $now) {
                return $query->where('status_pekerjaan', $status);
            })
            ->when($status == 'terlambat', function ($query) use ($now) {
                return $query->where('status_pekerjaan', '!=', 'done')
                    ->whereDate('batas_waktu', '<', $now);
            })
            ->when($status == 'open', function ($query) {
                return $query->whereIn('status_pekerjaan', ['list', 'open']);
            })
            ->when($search, function ($query) use ($search) {
                $query->where('judul', 'like', '%' . $search . '%');
            })
            ->get();

        return view('livewire.program-kerja.pekerjaan-by-manajemen', $data);
    }

    #[On('dataLoading')]
    public function dataLoading($data)
    {
        $this->mode = $data['mode'];
        $this->status = $data['status'];
        $this->manajemenId = $data['manajemenId'];
        $this->title = $data['title'];
        $this->search = null;
    }

    #[On('searchData')]
    public function searchData($search)
    {
        $this->search = $search;
    }
}
