<?php

namespace App\Http\Controllers\Datatables\Kpi;

use App\Http\Controllers\Controller;
use App\Models\DataKpi;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class DataKpiDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $instansiId = $request->get('instansiId');
        $tahun = $request->get('tahun');
        $areaKinerja = $request->get('areaKinerja');

        $dataKpi = DataKpi::query()
            ->with(['instansi', 'areaKinerjaUtama', 'namaKpi'])
            ->withCount('programKerja as totalProgramKerja')
            ->when($instansiId, fn ($q) => $q->where('instansi_id', $instansiId))
            ->when($tahun, fn ($q) => $q->where('tahun', $tahun))
            ->when($areaKinerja, fn ($q) => $q->where('area_kinerja', $areaKinerja));

        return DataTables::of($dataKpi)
            ->addColumn('namaKpi', function ($dataKpi) {
                $judul = e($dataKpi->namaKpi ? $dataKpi->namaKpi->nama : $dataKpi->nama);
                $area = $dataKpi->areaKinerjaUtama?->nama;
                $url = route('data-kpi.detail.index', $dataKpi->id);

                $html = '<div class="flex flex-col gap-0.5">'
                    . '<a href="' . $url . '" class="font-medium text-foreground hover:text-primary transition-colors">' . $judul . '</a>';
                if ($area) {
                    $html .= '<span class="text-xs text-muted-foreground">' . e($area) . '</span>';
                }
                $html .= '</div>';

                return $html;
            })
            ->addColumn('targetKpi', fn ($dataKpi) => view('contents.kpi.dataKpi.customColumn.target', compact('dataKpi')))
            ->addColumn('skorKpi', fn ($dataKpi) => $dataKpi->skor === null ? '-' : $dataKpi->skor)
            ->addColumn('skorAkhirKpi', fn ($dataKpi) => $dataKpi->skor_akhir === null ? '-' : $dataKpi->skor_akhir)
            ->addColumn('tahunKpi', fn ($dataKpi) => $dataKpi->tahun)
            ->addColumn('bobotKpi', fn ($dataKpi) => view('contents.kpi.dataKpi.customColumn.bobot', compact('dataKpi')))
            ->addColumn('namaInstansi', fn ($dataKpi) => $dataKpi->instansi ? $dataKpi->instansi->nama_instansi : '-')
            ->addColumn('detailKpi', fn ($dataKpi) => view('contents.kpi.dataKpi.customColumn.detailKpi', compact('dataKpi')))
            ->addColumn('action', fn ($dataKpi) => view('contents.kpi.dataKpi.customColumn.action', compact('dataKpi')))
            ->rawColumns(['namaKpi', 'targetKpi', 'bobotKpi', 'detailKpi', 'action'])
            ->toJson();
    }
}
