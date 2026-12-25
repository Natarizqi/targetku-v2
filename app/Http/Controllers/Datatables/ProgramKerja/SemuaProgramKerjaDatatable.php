<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaData;

class SemuaProgramKerjaDatatable extends Controller
{
    public $helpers;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
    }

    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        // Filter
        $now = date('Y-m-d');
        $statusProgramKerja = $request->get('filterStatusProgramKerja');
        $statusPengerjaan = $this->helpers->mappingStatusPengerjaan($request->get('filterStatusPengerjaan'));

        $filterBatasWaktu = trim((string) $request->get('filterBatasWaktu', ''));
        $batasWaktuMulai = null;
        $batasWaktuSelesai = null;

        if ($filterBatasWaktu !== '' && str_contains($filterBatasWaktu, ' - ')) {
            $batasWaktu = explode(' - ', $filterBatasWaktu, 2);
            $batasWaktuMulai = date('Y-m-d', strtotime(str_replace('/', '-', trim($batasWaktu[0]))));
            $batasWaktuSelesai = date('Y-m-d', strtotime(str_replace('/', '-', trim($batasWaktu[1]))));
        }

        // Query
        $programKerja = ProgramKerjaData::with(['totalBiaya', 'kategori', 'leader'])
            ->with('instansi')
            ->withCount([
                'pekerjaan as totalPekerjaan',
                'pekerjaan as selesai' => function ($query) use ($now) {
                    return $query->where('status_pekerjaan', 'done');
                },
                'pekerjaan as terlambat' => function ($query) use ($now) {
                    return $query->where('status_pekerjaan', '!=', 'done')
                        ->whereDate('batas_waktu', '<', $now);
                },
            ])
            ->when($statusProgramKerja, function ($query) use ($statusProgramKerja) {
                $query->where('status_program_kerja', $statusProgramKerja);
            })
            ->when($statusPengerjaan, function ($query) use ($statusPengerjaan) {
                $query->where('status_pengerjaan', $statusPengerjaan);
            })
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
            ->addColumn('namaProgramKerja', function ($programKerja) {
                return view('contents.programKerja.semuaProgramKerja.customColumn.namaProgramKerja', \compact('programKerja'));
            })
            ->addColumn('batasWaktu', function ($programKerja) {
                return view('contents.programKerja.semuaProgramKerja.customColumn.waktuPengerjaan', \compact('programKerja'));
            })
            ->addColumn('biaya', function ($programKerja) {
                return $programKerja->totalBiaya?->totalBiayaFormatHuman ?? 'Rp 0';
            })
            ->addColumn('kategoriProker', function ($programKerja) {
                return $programKerja->kategori ? $programKerja->kategori->nama : '-';
            })
            ->addColumn('leaderProker', function ($programKerja) {
                return $programKerja->leader?->nama_lengkap ?? '-';
            })
            ->addColumn('progressProgramKerja', function ($programKerja) {
                if ($programKerja->totalPekerjaan != 0) {
                    $dataProgress = round(($programKerja->selesai / $programKerja->totalPekerjaan) * 100, 1);
                } else {
                    $dataProgress = 0;
                }

                return view('contents.programKerja.semuaProgramKerja.customColumn.progress', \compact('programKerja', 'dataProgress'));
            })
            ->addColumn('namaInstansi', function ($programKerja) {
                return $programKerja->instansi?->nama_instansi ?? '-';
            })
            ->addColumn('statusPengerjaan', function ($programKerja) {
                return view('contents.programKerja.semuaProgramKerja.customColumn.statusPengerjaan', \compact('programKerja'));
            })
            ->addColumn('action', function ($programKerja) {
                return view('contents.programKerja.semuaProgramKerja.customColumn.action', \compact('programKerja'));
            })
            ->addColumn('lihatProgramKerja', function ($programKerja) {
                return view('contents.programKerja.semuaProgramKerja.customColumn.lihatProject', \compact('programKerja'));
            })
            ->toJson();
    }
}
