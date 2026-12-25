<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaData;

class LaporanSemuaProgramKerjaDatatable extends Controller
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
        $filterTanggal = $this->helpers->filterTanggal($request->get('filterBatasWaktu'));
        $batasWaktuMulai = $filterTanggal['mulai'];
        $batasWaktuSelesai = $filterTanggal['selesai'];

        // Query
        $programKerja = ProgramKerjaData::query()
            ->with([
                'kpi' => function ($query) {
                    return $query->with(['namaKpi']);
                }, 'totalBiaya', 'instansi', 'leader'
            ])
            ->withSum('pekerjaan as total_biaya_pekerjaan', 'biaya')
            ->when(strtotime($batasWaktuMulai) == strtotime($batasWaktuSelesai), function ($query) use ($batasWaktuMulai) {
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

                return view('contents.programKerja.laporan.customColumn.namaProgramKerja', \compact('itemAktifitas'));
            })
            ->addColumn('batasWaktu', function ($programKerja) {
                $itemAktifitas = $programKerja;

                return view('contents.programKerja.laporan.customColumn.waktuPengerjaan', \compact('itemAktifitas'));
            })
            ->addColumn('dataKpi', function ($programKerja) {
                if ($programKerja->kpi->isNotEmpty()) {
                    return $programKerja->kpi[0]->namaKpi ? $programKerja->kpi[0]->namaKpi->nama : $programKerja->kpi[0]->nama;
                } else {
                    return '-';
                }
            })
            ->addColumn('biaya', function ($programKerja) {
                $itemAktifitas = $programKerja;
                $hitungAnggaran = $this->helpers->hitungAnggaranAktifitas($itemAktifitas);

                return view('contents.programKerja.laporan.customColumn.biaya', \compact('itemAktifitas', 'hitungAnggaran'));
            })
            ->addColumn('pekerjaanProker', function ($programKerja) {
                $itemAktifitas = $programKerja;
                $dataProgress = $this->helpers->progressPekerjaanAktifitas($itemAktifitas);

                return view('contents.programKerja.laporan.customColumn.pekerjaan', \compact('itemAktifitas', 'dataProgress'));
            })
            ->toJson();
    }
}
