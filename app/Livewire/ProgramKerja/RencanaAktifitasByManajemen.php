<?php

namespace App\Livewire\ProgramKerja;

use Livewire\Attributes\On;
use Livewire\Component;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaData;

class RencanaAktifitasByManajemen extends Component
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
            return view('livewire.program-kerja.rencana-aktifitas-by-manajemen', $data);
        }

        // Mapping
        $statusAktifitas = ['berjalan', 'selesai', 'pending'];

        $data['rencanaAktifitas'] = ProgramKerjaData::where('leader_id', $manajemenId)
            ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                return $query->whereDate('mulai_program_kerja', $mulai)->orWhereDate('batas_waktu', $mulai);
            }, function ($query)  use ($mulai, $selesai) {
                return $query->whereDate('batas_waktu', '>=', $mulai)
                    ->whereDate('mulai_program_kerja', '<=', $selesai);
            })
            ->with([
                'kpi' => function ($query) {
                    return $query->with(['namaKpi']);
                }, 'totalBiaya', 'instansi', 'leader'
            ])
            ->when(in_array($status, $statusAktifitas), function ($query) use ($status, $now) {
                return $query->where('status_pengerjaan', $status)
                    ->where('status_program_kerja', 'aktif');
            })
            ->when($status == 'terlambat', function ($query) use ($now) {
                return $query->where('status_program_kerja', 'aktif')
                    ->whereDate('batas_waktu', '<', $now);
            })
            ->when($status == 'tidak aktif', function ($query) {
                return $query->where('status_program_kerja', 'tidak');
            })
            ->when($search, function ($query) use ($search) {
                $query->where('nama_program_kerja', 'like', '%' . $search . '%');
            })
            ->withSum('pekerjaan as total_biaya_pekerjaan', 'biaya')
            ->withCount('pekerjaan')
            ->hitungPekerjaan($now)
            ->get();

        return view('livewire.program-kerja.rencana-aktifitas-by-manajemen', $data);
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
