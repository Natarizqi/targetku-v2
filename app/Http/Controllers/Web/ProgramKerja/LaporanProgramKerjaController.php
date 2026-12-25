<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Helpers\Helpers;

use App\Models\DataManajemen;
use App\Models\DataInstansi;
use App\Models\ProgramKerjaData;

use App\Exports\LaporanProgramKerjaExport;
use App\Exports\LaporanKpiExport;
use App\Exports\LaporanMonevAktifitasExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanProgramKerjaController extends Controller
{
    public $helpers;
    public $manajemen;
    public $programKerja;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
        $this->manajemen = new DataManajemen;
        $this->programKerja = new ProgramKerjaData;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function manajemen(Request $request)
    {
        if ($request->get('tanggal')) {
            $data['tanggal'] = $request->get('tanggal');
        } else {
            $data['tanggal'] = date('d/m/Y', strtotime('-29 day')) . ' - ' . date('d/m/Y', strtotime('+29 day'));
        }

        // Filter Tanggal
        $filterTanggal = $this->helpers->filterTanggal($data['tanggal']);

        // Program Kerja
        $data['prokerTerbanyak'] = $this->manajemen->hitungTotalProkerRingkasan('desc', $filterTanggal);
        $data['prokerSedikit'] = $this->manajemen->hitungTotalProkerRingkasan('asc', $filterTanggal);

        $data['prokerTerlambatTerbanyak'] = $this->manajemen->hitungTotalTerlambatProkerRingkasan('desc', $filterTanggal);
        $data['prokerTerlambatSedikit'] = $this->manajemen->hitungTotalTerlambatProkerRingkasan('asc', $filterTanggal);

        // Pekerjaan
        $data['pekerjaanTerbanyak'] = $this->manajemen->hitungTotalPekerjaanRingkasan('desc', $filterTanggal);
        $data['pekerjaanSedikit'] = $this->manajemen->hitungTotalPekerjaanRingkasan('asc', $filterTanggal);

        $data['pekerjaanTerlambatTerbanyak'] = $this->manajemen->hitungTotalTerlambatPekerjaanRingkasan('desc', $filterTanggal);
        $data['pekerjaanTerlambatSedikit'] = $this->manajemen->hitungTotalTerlambatPekerjaanRingkasan('asc', $filterTanggal);

        return view('contents.programKerja.laporan.laporanByManajemen', $data);
    }

    public function exportExcelManajemen(Request $request)
    {
        $tanggal = $request->get('tanggal') ?: date('d/m/Y', strtotime('-29 day')) . ' - ' . date('d/m/Y', strtotime('+29 day'));
        $fileName = 'Laporan_Monev_Aktifitas_' . str_replace('/', '-', $tanggal) . '.xlsx';

        return Excel::download(new LaporanMonevAktifitasExport($tanggal), $fileName);
    }

    public function exportPdfManajemen(Request $request)
    {
        ini_set('max_execution_time', 300);
        ini_set("memory_limit", "512M");

        $tanggal = $request->get('tanggal') ?: date('d/m/Y', strtotime('-29 day')) . ' - ' . date('d/m/Y', strtotime('+29 day'));
        $export = new LaporanMonevAktifitasExport($tanggal);
        $view = $export->view();

        $pdf = Pdf::loadHtml($view->render())->setPaper('a4', 'landscape');
        $fileName = 'Laporan_Monev_Aktifitas_' . str_replace('/', '-', $tanggal) . '.pdf';
        return $pdf->download($fileName);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function programKerja(Request $request)
    {
        if ($request->get('tanggal')) {
            $data['tanggal'] = $request->get('tanggal');
        } else {
            $data['tanggal'] = date('d/m/Y', strtotime('-29 day')) . ' - ' . date('d/m/Y', strtotime('+29 day'));
        }

        // Filter Tanggal
        $filterTanggal = $this->helpers->filterTanggal($data['tanggal']);
        $data['filterTanggal'] = $filterTanggal;

        $data['prokerByMulaiPerBulan'] = $this->programKerja->dataProgramKerjaByMulaiPerBulan($filterTanggal);
        $data['rangkumanProgramKerja'] = $this->programKerja->rangkumanSemuaProgramKerja($filterTanggal);
        $data['totalBiaya'] = $this->programKerja->totalBiayaSemuaProgramKerja($filterTanggal);
        $data['rangkumanSemuaPekerjaan'] = $this->programKerja->rangkumanSemuaPekerjaan($filterTanggal);
        $data['waktuSemuaProgramKerja'] = $this->programKerja->totalWaktuSemuaProgramKerja($filterTanggal);
        $data['presentasePenggunaanBiaya'] = $data['totalBiaya']['biayaTotalRaw'] != 0 ? round(($data['rangkumanSemuaPekerjaan']['totalBiayaDigunakanRaw'] / $data['totalBiaya']['biayaTotalRaw']) * 100, 1) : 0;
        $data['presentasePekerjaanSelesai'] = $data['rangkumanSemuaPekerjaan']['totalPekerjaan'] != 0 ? round(($data['rangkumanSemuaPekerjaan']['totalPekerjaanSelesai'] / $data['rangkumanSemuaPekerjaan']['totalPekerjaan']) * 100, 1) : 0;

        return view('contents.programKerja.laporan.laporanByProgramKerja', $data);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function kpi()
    {
        $data['instansi'] = DataInstansi::get();
        $data['tahun'] = $this->helpers->generateTahun();

        return view('contents.programKerja.laporan.laporanByKpi', $data);
    }

    public function exportExcelProgramKerja(Request $request)
    {
        $tanggal = $request->get('tanggal') ?: date('d/m/Y', strtotime('-29 day')) . ' - ' . date('d/m/Y', strtotime('+29 day'));
        $batasWaktu = explode(' - ', $tanggal);
        $batasWaktuMulai = date('Y-m-d', strtotime(str_replace('/', '-', $batasWaktu[0])));
        $batasWaktuSelesai = date('Y-m-d', strtotime(str_replace('/', '-', $batasWaktu[1])));

        $fileName = 'Laporan_Program_Kerja_' . str_replace('/', '-', $tanggal) . '.xlsx';
        return Excel::download(new LaporanProgramKerjaExport($batasWaktuMulai, $batasWaktuSelesai), $fileName);
    }

    public function exportPdfProgramKerja(Request $request)
    {
        ini_set('max_execution_time', 300);
        ini_set("memory_limit", "512M");

        $tanggal = $request->get('tanggal') ?: date('d/m/Y', strtotime('-29 day')) . ' - ' . date('d/m/Y', strtotime('+29 day'));
        $batasWaktu = explode(' - ', $tanggal);
        $batasWaktuMulai = date('Y-m-d', strtotime(str_replace('/', '-', $batasWaktu[0])));
        $batasWaktuSelesai = date('Y-m-d', strtotime(str_replace('/', '-', $batasWaktu[1])));

        $export = new LaporanProgramKerjaExport($batasWaktuMulai, $batasWaktuSelesai);
        $view = $export->view();

        $pdf = Pdf::loadHtml($view->render())->setPaper('a4', 'landscape');
        $fileName = 'Laporan_Program_Kerja_' . str_replace('/', '-', $tanggal) . '.pdf';
        return $pdf->download($fileName);
    }

    public function exportExcelKpi(Request $request)
    {
        $instansiId = $request->get('instansiId');
        $tahun = $request->get('tahun');

        $fileName = 'Laporan_KPI_' . ($tahun ?: date('Y')) . '.xlsx';
        return Excel::download(new LaporanKpiExport($instansiId, $tahun), $fileName);
    }

    public function exportPdfKpi(Request $request)
    {
        ini_set('max_execution_time', 300);
        ini_set("memory_limit", "512M");

        $instansiId = $request->get('instansiId');
        $tahun = $request->get('tahun');

        $export = new LaporanKpiExport($instansiId, $tahun);
        $view = $export->view();

        $pdf = Pdf::loadHtml($view->render())->setPaper('a4', 'landscape');
        $fileName = 'Laporan_KPI_' . ($tahun ?: date('Y')) . '.pdf';
        return $pdf->download($fileName);
    }
}
