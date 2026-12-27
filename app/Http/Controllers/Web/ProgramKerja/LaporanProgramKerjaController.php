<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Exports\LaporanKpiExport;
use App\Exports\LaporanMonevAktifitasExport;
use App\Exports\LaporanProgramKerjaExport;
use App\Helpers\Helpers;
use App\Services\ProgramKerja\LaporanService;

use App\Models\DataInstansi;

use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class LaporanProgramKerjaController extends Controller
{
    public Helpers $helpers;

    public function __construct(private readonly LaporanService $laporanService)
    {
        $this->helpers = Helpers::instance();
    }

    public function manajemen(Request $request)
    {
        $periode = $this->laporanService->resolvePeriode($request);
        $data = array_merge($periode, $this->laporanService->getMonevSummary($periode['filterTanggal']));

        return view('contents.programKerja.laporan.laporanByManajemen', $data);
    }

    public function exportExcelManajemen(Request $request)
    {
        $periode = $this->laporanService->resolvePeriode($request);
        $fileName = 'Laporan_Monev_Aktifitas_' . str_replace('/', '-', $periode['tanggal']) . '.xlsx';

        return Excel::download(new LaporanMonevAktifitasExport($periode['tanggal']), $fileName);
    }

    public function exportPdfManajemen(Request $request)
    {
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');

        $periode = $this->laporanService->resolvePeriode($request);
        $export = new LaporanMonevAktifitasExport($periode['tanggal']);
        $pdf = Pdf::loadHtml($export->view()->render())->setPaper('a4', 'landscape');
        $fileName = 'Laporan_Monev_Aktifitas_' . str_replace('/', '-', $periode['tanggal']) . '.pdf';

        return $pdf->download($fileName);
    }

    public function programKerja(Request $request)
    {
        $periode = $this->laporanService->resolvePeriode($request);
        $data = array_merge($periode, $this->laporanService->getProgramKerjaSummary($periode['filterTanggal']));

        return view('contents.programKerja.laporan.laporanByProgramKerja', $data);
    }

    public function kpi()
    {
        $data['instansi'] = DataInstansi::orderBy('nama_instansi')->get();
        $data['tahun'] = $this->helpers->generateTahun();

        return view('contents.programKerja.laporan.laporanByKpi', $data);
    }

    public function exportExcelProgramKerja(Request $request)
    {
        $periode = $this->laporanService->resolvePeriode($request);
        $fileName = 'Laporan_Program_Kerja_' . str_replace('/', '-', $periode['tanggal']) . '.xlsx';

        return Excel::download(new LaporanProgramKerjaExport($periode['startDate'], $periode['endDate']), $fileName);
    }

    public function exportPdfProgramKerja(Request $request)
    {
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');

        $periode = $this->laporanService->resolvePeriode($request);
        $export = new LaporanProgramKerjaExport($periode['startDate'], $periode['endDate']);
        $pdf = Pdf::loadHtml($export->view()->render())->setPaper('a4', 'landscape');
        $fileName = 'Laporan_Program_Kerja_' . str_replace('/', '-', $periode['tanggal']) . '.pdf';

        return $pdf->download($fileName);
    }

    public function exportExcelKpi(Request $request)
    {
        $instansiId = $this->resolveInstansiId($request, 'instansiId', nullable: true);
        $tahun = $request->get('tahun');
        $fileName = 'Laporan_KPI_' . ($tahun ?: date('Y')) . '.xlsx';

        return Excel::download(new LaporanKpiExport($instansiId, $tahun), $fileName);
    }

    public function exportPdfKpi(Request $request)
    {
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');

        $instansiId = $this->resolveInstansiId($request, 'instansiId', nullable: true);
        $tahun = $request->get('tahun');
        $export = new LaporanKpiExport($instansiId, $tahun);
        $pdf = Pdf::loadHtml($export->view()->render())->setPaper('a4', 'landscape');
        $fileName = 'Laporan_KPI_' . ($tahun ?: date('Y')) . '.pdf';

        return $pdf->download($fileName);
    }
}
