<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaData;

use Yajra\DataTables\Facades\DataTables;

class LaporanSemuaProgramKerjaDatatable extends Controller
{
    public Helpers $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function __invoke(Request $request)
    {
        $now = date('Y-m-d');
        $filterTanggal = $this->helpers->filterTanggal($request->get('filterBatasWaktu'));
        $batasWaktuMulai = $filterTanggal['mulai'];
        $batasWaktuSelesai = $filterTanggal['selesai'];

        $programKerja = ProgramKerjaData::query()
            ->with(['kpi.namaKpi', 'totalBiaya', 'instansi', 'leader'])
            ->withSum('pekerjaan as total_biaya_pekerjaan', 'biaya')
            ->when(strtotime($batasWaktuMulai) === strtotime($batasWaktuSelesai), function ($query) use ($batasWaktuMulai) {
                return $query->where(function ($subQuery) use ($batasWaktuMulai) {
                    $subQuery->whereDate('mulai_program_kerja', $batasWaktuMulai)
                        ->orWhereDate('batas_waktu', $batasWaktuMulai);
                });
            }, function ($query) use ($batasWaktuMulai, $batasWaktuSelesai) {
                return $query->whereDate('batas_waktu', '>=', $batasWaktuMulai)
                    ->whereDate('mulai_program_kerja', '<=', $batasWaktuSelesai);
            })
            ->hitungPekerjaan($now);

        return DataTables::of($programKerja)
            ->addColumn('namaProgramKerja', function ($programKerja) {
                $itemAktifitas = $programKerja;

                return view('contents.programKerja.laporan.customColumn.namaProgramKerja', compact('itemAktifitas'));
            })
            ->addColumn('batasWaktu', function ($programKerja) {
                $itemAktifitas = $programKerja;

                return view('contents.programKerja.laporan.customColumn.waktuPengerjaan', compact('itemAktifitas'));
            })
            ->addColumn('dataKpi', function ($programKerja) {
                if ($programKerja->kpi->isEmpty()) {
                    return '<span class="text-xs text-muted-foreground">—</span>';
                }

                $links = $programKerja->kpi->take(2)->map(function ($k) {
                    $label = e($k->namaKpi ? $k->namaKpi->nama : $k->nama);
                    $url = route('data-kpi.detail.index', $k->id);

                    return '<a href="' . $url . '" class="text-xs font-medium text-foreground hover:text-primary inline-flex items-center gap-1 transition-colors">'
                        . '<span>' . $label . '</span>'
                        . '<i class="ki-filled ki-arrow-up-right text-[10px] text-muted-foreground"></i>'
                        . '</a>';
                })->implode('');

                if ($programKerja->kpi->count() > 2) {
                    $links .= '<span class="text-2xs text-muted-foreground">+' . ($programKerja->kpi->count() - 2) . ' KPI lainnya</span>';
                }

                return '<div class="flex flex-col gap-1">' . $links . '</div>';
            })
            ->addColumn('biaya', function ($programKerja) {
                $itemAktifitas = $programKerja;
                $hitungAnggaran = $this->helpers->hitungAnggaranAktifitas($itemAktifitas);

                return view('contents.programKerja.laporan.customColumn.biaya', compact('itemAktifitas', 'hitungAnggaran'));
            })
            ->addColumn('pekerjaanProker', function ($programKerja) {
                $itemAktifitas = $programKerja;
                $dataProgress = $this->helpers->progressPekerjaanAktifitas($itemAktifitas);

                return view('contents.programKerja.laporan.customColumn.pekerjaan', compact('itemAktifitas', 'dataProgress'));
            })
            ->rawColumns(['namaProgramKerja', 'batasWaktu', 'dataKpi', 'biaya', 'pekerjaanProker'])
            ->toJson();
    }
}
