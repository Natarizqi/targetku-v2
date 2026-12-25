<?php

namespace App\Http\Controllers\Web\Kpi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests\Kpi\DataKpiRequest;

use App\Helpers\Helpers;

use App\Models\DataKpi;
use App\Models\DataInstansi;
use App\Models\ProgramKerjaData;
use App\Exports\DataKpiExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class DataKpiController extends Controller
{
    public $helpers;
    public $dataKpi;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
        $this->dataKpi = new DataKpi;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['instansi'] = DataInstansi::get();
        $data['tahun'] = $this->helpers->generateTahun();
        $data['pembandingKpi'] = $this->helpers->mappingPembandingKpi();
        $data['unitPengukuran'] = $this->helpers->mappingUnitPengukuranKpi();

        return view('contents.kpi.dataKpi.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(DataKpiRequest $request)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        // Save Data
        $saveData = DataKpi::create([
            'instansi_id' => $instansiId,
            'area_kinerja' => '-',
            'nama' => $request->get('namaKpi'),
            'target' => $request->get('targetKpi'),
            'tahun' => $request->get('tahunKpi'),
            'bobot' => $request->get('bobotKpi'),
            'pembanding_id' => $request->get('pembandingKpi'),
            'unit_pengukuran_id' => $request->get('unitPengukuran'),
        ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Data KPI Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Data KPI Gagal ditambahkan');

        return $response;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $dataKpi = DataKpi::where('id', $id)
            ->with(['areaKinerjaUtama', 'namaKpi'])
            ->first();

        if ($dataKpi == null) {
            return $this->helpers->retunJson(404, 'Data KPI tidak ditemukan');
        }

        $returnKpi = [
            'namaKpi' => $dataKpi->namaKpi ? $dataKpi->namaKpi->nama : $dataKpi->nama,
            'targetKpi' => $dataKpi->target,
            'tahunKpi' => $dataKpi->tahun,
            'instansiId' => $dataKpi->instansi_id,
            'bobotKpi' => $dataKpi->bobot,
            'pembandingKpi' => $dataKpi->pembanding_id,
            'unitPengukuran' => $dataKpi->unit_pengukuran_id,
        ];

        return $this->helpers->retunJson(200, 'Data KPI ditemukan', $returnKpi);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(DataKpiRequest $request, $id)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        $dataUpdate = [
            'instansi_id' => $instansiId,
            'area_kinerja' => '-',
            'nama' => $request->get('namaKpi'),
            'target' => $request->get('targetKpi'),
            'tahun' => $request->get('tahunKpi'),
            'bobot' => $request->get('bobotKpi'),
            'pembanding_id' => $request->get('pembandingKpi'),
            'unit_pengukuran_id' => $request->get('unitPengukuran')
        ];

        $dataKpi = DataKpi::where('id', $id)->first();

        // Update Skor akhir jika bobot berubah
        if ($dataKpi->bobot != $request->get('bobotKpi')) {
            if ($dataKpi->skor != null) {
                $dataUpdate['skor_akhir'] = $this->dataKpi->hitungSkorAkhir($request->get('bobotKpi'), $dataKpi->skor);
            }
        }

        // Update Data
        $saveData = DataKpi::where('id', $id)->update($dataUpdate);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Data KPI Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Data KPI Gagal diupdate');

        return $response;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $dataKpi = DataKpi::where('id', $id)
            ->withCount('kpiPekerjaan')
            ->withCount('programKerja')
            ->first();

        if ($dataKpi->program_kerja_count >= 1) {
            return $this->helpers->retunJson(400, 'Data KPI Gagal dihapus. Karena sudah ada Program Kerja didalamnya');
        }

        if ($dataKpi->kpi_pekerjaan_count >= 1) {
            return $this->helpers->retunJson(400, 'Data KPI Gagal dihapus. Karena sudah ada pekerjaan didalamnya');
        }

        if ($dataKpi) {
            $dataKpi->destroy($id);

            $response = $this->helpers->retunJson(200, 'Data KPI Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Data KPI Gagal dihapus');
        }

        return $response;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function listProgramKerja(Request $request)
    {
        $keyword = $request->get('search');

        $programKerja = ProgramKerjaData::select('id as id', 'nama_program_kerja as name')
            ->where(function ($query) use ($keyword) {
                $query->where('nama_program_kerja', 'LIKE', '%' . $keyword . '%');
            })
            ->doesntHave('kpi')
            ->get();

        $programKerja ?
            $response = $this->helpers->retunJson(200, 'List Program Kerja ditemukan', $programKerja) :
            $response = $this->helpers->retunJson(404, 'List Program Kerja tidak ditemukan');

        return $response;
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new DataKpiExport($request), 'data_kpi.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $export = new DataKpiExport($request);
        $data = $export->view()->getData();
        $pdf = Pdf::loadView('contents.kpi.dataKpi.export_excel_pdf', ['dataKpi' => $data['dataKpi'], 'tahun' => $data['tahun']])->setPaper('a4', 'landscape');
        return $pdf->download('data_kpi.pdf');
    }
}
