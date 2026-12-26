<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaData;

use Yajra\DataTables\Facades\DataTables;

class SemuaProgramKerjaDatatable extends Controller
{
    public Helpers $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function __invoke(Request $request)
    {
        $now = date('Y-m-d');
        $instansiId = $request->get('instansiId');
        $tahun = $request->get('tahun');
        $statusProgramKerja = $request->get('filterStatusProgramKerja');

        $rawStatus = $request->get('statusPengerjaan') ?: $request->get('filterStatusPengerjaan');
        $statusPengerjaan = in_array($rawStatus, ['berjalan', 'pending', 'selesai'], true)
            ? $rawStatus
            : $this->helpers->mappingStatusPengerjaan($rawStatus);

        $filterBatasWaktu = trim((string) $request->get('filterBatasWaktu', ''));
        $batasWaktuMulai = null;
        $batasWaktuSelesai = null;

        if ($filterBatasWaktu !== '' && str_contains($filterBatasWaktu, ' - ')) {
            $batasWaktu = explode(' - ', $filterBatasWaktu, 2);
            $batasWaktuMulai = date('Y-m-d', strtotime(str_replace('/', '-', trim($batasWaktu[0]))));
            $batasWaktuSelesai = date('Y-m-d', strtotime(str_replace('/', '-', trim($batasWaktu[1]))));
        }

        $programKerja = ProgramKerjaData::with(['totalBiaya', 'kategori', 'leader', 'instansi'])
            ->withCount([
                'pekerjaan as totalPekerjaan',
                'pekerjaan as selesai' => fn ($q) => $q->where('status_pekerjaan', 'done'),
                'pekerjaan as terlambat' => fn ($q) => $q->where('status_pekerjaan', '!=', 'done')->whereDate('batas_waktu', '<', $now),
                'kpi as totalKpi',
            ])
            ->withSum('pekerjaan as totalRealisasi', 'biaya')
            ->when($instansiId, fn ($q) => $q->where('instansi_id', $instansiId))
            ->when($tahun, function ($q) use ($tahun) {
                $q->where(function ($sub) use ($tahun) {
                    $sub->whereYear('mulai_program_kerja', $tahun)
                        ->orWhereYear('batas_waktu', $tahun);
                });
            })
            ->when($statusProgramKerja, fn ($q) => $q->where('status_program_kerja', $statusProgramKerja))
            ->when($statusPengerjaan, fn ($q) => $q->where('status_pengerjaan', $statusPengerjaan))
            ->when($batasWaktuMulai && $batasWaktuSelesai, function ($query) use ($batasWaktuMulai, $batasWaktuSelesai) {
                if (strtotime($batasWaktuMulai) === strtotime($batasWaktuSelesai)) {
                    return $query->where(function ($subQuery) use ($batasWaktuMulai) {
                        $subQuery->whereDate('mulai_program_kerja', $batasWaktuMulai)
                            ->orWhereDate('batas_waktu', $batasWaktuMulai);
                    });
                }

                return $query->whereDate('batas_waktu', '>=', $batasWaktuMulai)
                    ->whereDate('mulai_program_kerja', '<=', $batasWaktuSelesai);
            });

        return DataTables::of($programKerja)
            ->addColumn('namaProgramKerja', fn ($programKerja) => view('contents.programKerja.semuaProgramKerja.customColumn.namaProgramKerja', compact('programKerja')))
            ->addColumn('leaderPeriode', fn ($programKerja) => view('contents.programKerja.semuaProgramKerja.customColumn.leaderPeriode', compact('programKerja')))
            ->addColumn('biaya', fn ($programKerja) => view('contents.programKerja.semuaProgramKerja.customColumn.biaya', compact('programKerja')))
            ->addColumn('progressProgramKerja', function ($programKerja) {
                $dataProgress = $programKerja->totalPekerjaan != 0
                    ? round(($programKerja->selesai / $programKerja->totalPekerjaan) * 100)
                    : 0;

                return view('contents.programKerja.semuaProgramKerja.customColumn.progress', compact('programKerja', 'dataProgress'));
            })
            ->addColumn('statusPengerjaan', fn ($programKerja) => view('contents.programKerja.semuaProgramKerja.customColumn.statusPengerjaan', compact('programKerja')))
            ->addColumn('action', fn ($programKerja) => view('contents.programKerja.semuaProgramKerja.customColumn.action', compact('programKerja')))
            ->rawColumns(['namaProgramKerja', 'leaderPeriode', 'biaya', 'progressProgramKerja', 'statusPengerjaan', 'action'])
            ->toJson();
    }
}
