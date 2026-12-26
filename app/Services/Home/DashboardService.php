<?php

namespace App\Services\Home;

use App\Helpers\Helpers;
use App\Models\DataInstansi;
use App\Models\DataManajemen;
use App\Models\ProgramKerjaData;
use App\Models\ProgramKerjaPekerjaan;
use App\Models\User;

class DashboardService
{
    public function __construct(
        private readonly Helpers $helpers,
        private readonly ProgramKerjaData $programKerja,
        private readonly DataInstansi $dataInstansi,
        private readonly DataManajemen $dataManajemen,
    ) {}

    public function getSummary(User $user): array
    {
        $isAdmin = $user->user_type === 'App\Models\Admin';
        $filterTanggal = $this->helpers->filterTanggal('01-01-' . date('Y') . ' - 31-12-' . date('Y'));

        $data = [
            'user' => $user,
            'statProgramKerja' => $this->programKerja->rangkumanSemuaProgramKerja($filterTanggal),
            'biayaProgramKerja' => $this->programKerja->totalBiayaSemuaProgramKerja($filterTanggal),
            'topProgramKerja' => $this->programKerja
                ->with([
                    'leader',
                    'totalBiaya',
                    'user' => fn ($query) => $query->select('nama_lengkap'),
                ])
                ->withCount([
                    'pekerjaan as totalSelesai' => fn ($q) => $q->where('status_pekerjaan', 'done'),
                    'user as jumlahManajemen',
                    'pekerjaan as totalPekerjaan',
                ])
                ->withSum('totalBiaya as biayaPekerjaan', 'total_biaya')
                ->orderBy('biayaPekerjaan', 'desc')
                ->first(),
            'prokerBerjalan' => $this->programKerja
                ->where('status_pengerjaan', 'berjalan')
                ->with(['totalBiaya', 'leader', 'instansi'])
                ->withCount([
                    'pekerjaan as totalPekerjaan',
                    'pekerjaan as totalSelesai' => fn ($q) => $q->where('status_pekerjaan', 'done'),
                ])
                ->orderBy('batas_waktu', 'ASC')
                ->take(8)
                ->get(),
        ];

        if ($isAdmin) {
            $data['semuaInstansi'] = $this->dataInstansi->semuaInstansi();
            $data['menungguVerifikasi'] = DataInstansi::withoutGlobalScope('statusAktif')
                ->where('status_reg', 'Menunggu')
                ->count();
            $data['topInstansi'] = $this->dataInstansi
                ->withCount([
                    'manajemen as jumlahManajemen',
                    'programKerja as jumlahProgramKerja',
                ])
                ->orderByDesc('jumlahProgramKerja')
                ->take(7)
                ->get();
        } else {
            $instansiId = $user->user_type === 'App\Models\DataInstansi'
                ? $user->user?->id
                : $user->user?->instansi_id;

            $data['semuaManajemen'] = $this->dataManajemen->semuaManajemen();
            $data['pekerjaanDikerjakan'] = ProgramKerjaPekerjaan::query()
                ->where('status_pekerjaan', 'on progress')
                ->when($instansiId, fn ($q) => $q->whereHas('programKerja', fn ($sub) => $sub->where('instansi_id', $instansiId)))
                ->with(['programKerja.instansi'])
                ->orderBy('batas_waktu', 'ASC')
                ->take(7)
                ->get();
        }

        return $data;
    }
}
