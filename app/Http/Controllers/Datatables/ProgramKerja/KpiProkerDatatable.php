<?php

namespace App\Http\Controllers\Datatables\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

use App\Models\DataKpi;
use App\Models\ProgramKerjaData;

class KpiProkerDatatable extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {}

    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request, $programKerjaId)
    {
        $programKerja = ProgramKerjaData::where('id', $programKerjaId)->first();

        $instansiId = $programKerja?->instansi_id;
        $tahun = $request->get('tahun');

        $dataKpi = DataKpi::query()
            ->with(['namaKpi'])
            ->withCount('kpiPekerjaan as jumlahPekerjaan')
            ->when($instansiId, function ($query) use ($instansiId) {
                $query->where('instansi_id', $instansiId);
            })
            ->when($tahun, function ($query) use ($tahun) {
                $query->where('tahun', $tahun);
            })
            ->whereHas('programKerja', function ($query) use ($programKerjaId) {
                $query->where('program_kerja_data.id', $programKerjaId);
            });

        return DataTables::of($dataKpi)
            ->addColumn('namaKpi', function ($dataKpi) {
                return $dataKpi->namaKpi ? $dataKpi->namaKpi->nama : $dataKpi->nama;
            })
            ->addColumn('targetKpi', function ($dataKpi) {
                return view('contents.programKerja.kpi.customColumn.target', \compact('dataKpi'));
            })
            ->addColumn('skorKpi', function ($dataKpi) {
                return $dataKpi->skor == null ? '-' : $dataKpi->skor;
            })
            ->addColumn('skorAkhirKpi', function ($dataKpi) {
                return $dataKpi->skor_akhir == null ? '-' : $dataKpi->skor_akhir;
            })
            ->addColumn('tahunKpi', function ($dataKpi) {
                return $dataKpi->tahun;
            })
            ->addColumn('jumlahPekerjaan', function ($dataKpi) {
                return $dataKpi->jumlahPekerjaan;
            })
            ->addColumn('bobotKpi', function ($dataKpi) {
                return view('contents.programKerja.kpi.customColumn.bobot', \compact('dataKpi'));
            })
            ->addColumn('action', function ($dataKpi) {
                return view('contents.programKerja.kpi.customColumn.action', \compact('dataKpi'));
            })
            ->addColumn('detailKpi', function ($dataKpi) {
                return view('contents.programKerja.kpi.customColumn.detailKpi', \compact('dataKpi'));
            })
            ->toJson();
    }
}
