<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\DataKpi;
use App\Models\ProgramKerjaData;

use Yajra\DataTables\Facades\DataTables;

class KpiProkerDatatable extends Controller
{
    public function __invoke(Request $request, $programKerjaId)
    {
        $programKerja = ProgramKerjaData::find($programKerjaId);
        $instansiId = $programKerja?->instansi_id;

        $dataKpi = DataKpi::query()
            ->with(['namaKpi', 'areaKinerjaUtama'])
            ->withCount('kpiPekerjaan as jumlahPekerjaan')
            ->when($instansiId, fn ($q) => $q->where('instansi_id', $instansiId))
            ->whereHas('programKerja', fn ($q) => $q->where('program_kerja_data.id', $programKerjaId));

        return DataTables::of($dataKpi)
            ->addColumn('namaKpi', function ($dataKpi) {
                $judul = e($dataKpi->namaKpi ? $dataKpi->namaKpi->nama : $dataKpi->nama);
                $area = $dataKpi->areaKinerjaUtama?->nama;
                $url = route('data-kpi.detail.index', $dataKpi->id);

                $html = '<div class="flex flex-col gap-0.5">'
                    . '<a href="' . $url . '" class="font-medium text-foreground hover:text-primary inline-flex items-center gap-1 transition-colors">'
                    . '<span>' . $judul . '</span>'
                    . '<i class="ki-filled ki-arrow-up-right text-xs text-muted-foreground"></i>'
                    . '</a>';

                if ($area) {
                    $html .= '<span class="text-xs text-muted-foreground">' . e($area) . '</span>';
                }
                $html .= '</div>';

                return $html;
            })
            ->addColumn('targetKpi', fn ($dataKpi) => view('contents.programKerja.kpi.customColumn.target', compact('dataKpi')))
            ->addColumn('skorKpi', fn ($dataKpi) => $dataKpi->skor === null ? '-' : $dataKpi->skor)
            ->addColumn('skorAkhirKpi', fn ($dataKpi) => $dataKpi->skor_akhir === null ? '-' : $dataKpi->skor_akhir)
            ->addColumn('tahunKpi', fn ($dataKpi) => $dataKpi->tahun)
            ->addColumn('jumlahPekerjaan', fn ($dataKpi) => $dataKpi->jumlahPekerjaan)
            ->addColumn('bobotKpi', fn ($dataKpi) => view('contents.programKerja.kpi.customColumn.bobot', compact('dataKpi')))
            ->addColumn('action', fn ($dataKpi) => view('contents.programKerja.kpi.customColumn.action', compact('dataKpi')))
            ->addColumn('detailKpi', fn ($dataKpi) => view('contents.programKerja.kpi.customColumn.detailKpi', compact('dataKpi')))
            ->rawColumns(['namaKpi', 'targetKpi', 'bobotKpi', 'action', 'detailKpi'])
            ->toJson();
    }
}
