<?php

namespace App\Services\Home;

use App\Helpers\Helpers;
use App\Models\DataInstansi;
use App\Models\DataManajemen;
use App\Models\ProgramKerjaData;
use App\Models\ProgramKerjaPekerjaan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function __construct(
        private readonly Helpers $helpers,
    ) {}

    public function getSummary(User $user): array
    {
        $isAdmin = $user->user_type === 'App\Models\Admin';
        $filterTanggal = $this->helpers->filterTanggal('01-01-' . date('Y') . ' - 31-12-' . date('Y'));

        $data = [
            'user' => $user,
            'statProgramKerja' => ProgramKerjaData::rangkumanSemuaProgramKerja($filterTanggal),
            'biayaProgramKerja' => ProgramKerjaData::totalBiayaSemuaProgramKerja($filterTanggal),
            'topProgramKerja' => ProgramKerjaData::query()
                ->with(['leader:id,nama_lengkap'])
                ->withCount([
                    'pekerjaan as totalSelesai' => fn ($q) => $q->where('status_pekerjaan', 'done'),
                    'user as jumlahManajemen',
                    'pekerjaan as totalPekerjaan',
                ])
                ->withSum('totalBiaya as biayaPekerjaan', 'total_biaya')
                ->orderBy('biayaPekerjaan', 'desc')
                ->first(),
            'prokerBerjalan' => ProgramKerjaData::query()
                ->where('status_pengerjaan', 'berjalan')
                ->with(['leader:id,nama_lengkap', 'instansi:id,nama_instansi'])
                ->withCount([
                    'pekerjaan as totalPekerjaan',
                    'pekerjaan as totalSelesai' => fn ($q) => $q->where('status_pekerjaan', 'done'),
                ])
                ->orderBy('batas_waktu', 'ASC')
                ->take(8)
                ->get(),
        ];

        if ($isAdmin) {
            $instansiStats = DataInstansi::withoutGlobalScope('statusAktif')
                ->selectRaw("SUM(CASE WHEN status = 'Y' THEN 1 ELSE 0 END) AS aktif, SUM(CASE WHEN status_reg = 'Menunggu' THEN 1 ELSE 0 END) AS menunggu")
                ->first();

            $data['semuaInstansi'] = ['jumlahInstansi' => (int) ($instansiStats->aktif ?? 0)];
            $data['menungguVerifikasi'] = (int) ($instansiStats->menunggu ?? 0);
            $data['topInstansi'] = DataInstansi::query()
                ->select(['id', 'nama_instansi'])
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

            $data['semuaManajemen'] = [
                'jumlahManajemen' => DataManajemen::query()->count(),
            ];
            $data['pekerjaanDikerjakan'] = ProgramKerjaPekerjaan::query()
                ->where('status_pekerjaan', 'on progress')
                ->when($instansiId, fn ($q) => $q->whereHas('programKerja', fn ($sub) => $sub->where('instansi_id', $instansiId)))
                ->with(['programKerja:id,nama_program_kerja,instansi_id'])
                ->orderBy('batas_waktu', 'ASC')
                ->take(7)
                ->get();
        }

        return $data;
    }
}
