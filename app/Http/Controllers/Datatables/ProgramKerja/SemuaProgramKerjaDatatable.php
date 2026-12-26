<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Helpers\Helpers;
use App\Http\Controllers\Controller;
use App\Models\ProgramKerjaData;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SemuaProgramKerjaDatatable extends Controller
{
    public Helpers $helpers;

    public function __construct()
    {
        $this->helpers = new Helpers;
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
            ])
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
            ->addColumn('batasWaktu', fn ($programKerja) => view('contents.programKerja.semuaProgramKerja.customColumn.waktuPengerjaan', compact('programKerja')))
            ->addColumn('biaya', fn ($programKerja) => $programKerja->totalBiaya?->totalBiayaFormatHuman ?? 'Rp 0')
            ->addColumn('kategoriProker', fn ($programKerja) => $programKerja->kategori ? $programKerja->kategori->nama : '-')
            ->addColumn('leaderProker', fn ($programKerja) => $programKerja->leader?->nama_lengkap ?? '-')
            ->addColumn('progressProgramKerja', function ($programKerja) {
                $dataProgress = $programKerja->totalPekerjaan != 0
                    ? round(($programKerja->selesai / $programKerja->totalPekerjaan) * 100, 1)
                    : 0;

                return view('contents.programKerja.semuaProgramKerja.customColumn.progress', compact('programKerja', 'dataProgress'));
            })
            ->addColumn('namaInstansi', fn ($programKerja) => $programKerja->instansi?->nama_instansi ?? '-')
            ->addColumn('statusPengerjaan', fn ($programKerja) => view('contents.programKerja.semuaProgramKerja.customColumn.statusPengerjaan', compact('programKerja')))
            ->addColumn('action', fn ($programKerja) => view('contents.programKerja.semuaProgramKerja.customColumn.action', compact('programKerja')))
            ->addColumn('lihatProgramKerja', fn ($programKerja) => view('contents.programKerja.semuaProgramKerja.customColumn.lihatProject', compact('programKerja')))
            ->rawColumns(['namaProgramKerja', 'batasWaktu', 'progressProgramKerja', 'statusPengerjaan', 'action', 'lihatProgramKerja'])
            ->toJson();
    }
}
