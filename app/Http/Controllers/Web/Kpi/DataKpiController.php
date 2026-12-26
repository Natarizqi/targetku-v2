<?php

namespace App\Http\Controllers\Web\Kpi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Exports\DataKpiExport;
use App\Helpers\Helpers;
use App\Http\Requests\Kpi\DataKpiRequest;
use App\Services\Kpi\DataKpiService;

use App\Models\DataInstansi;
use App\Models\DataKpi;
use App\Models\MasterAreaKinerjaUtama;
use App\Models\ProgramKerjaData;

use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class DataKpiController extends Controller
{
    public Helpers $helpers;

    public function __construct(private readonly DataKpiService $kpiService)
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        $data['instansi'] = DataInstansi::orderBy('nama_instansi')->get();
        $data['areaKinerja'] = MasterAreaKinerjaUtama::orderBy('nama')->get();
        $data['tahun'] = $this->helpers->generateTahun();
        $data['pembandingKpi'] = $this->helpers->mappingPembandingKpi();
        $data['unitPengukuran'] = $this->helpers->mappingUnitPengukuranKpi();

        return view('contents.kpi.dataKpi.index', $data);
    }

    public function store(DataKpiRequest $request)
    {
        $instansiId = Auth::user()->user_type !== 'App\Models\Admin'
            ? Auth::user()->user->instansi_id
            : $request->get('instansiId');

        $saved = $this->kpiService->createKpi([
            'instansiId' => $instansiId,
            'areaKinerja' => $request->get('areaKinerja'),
            'namaKpi' => $request->get('namaKpi'),
            'targetKpi' => $request->get('targetKpi'),
            'tahunKpi' => $request->get('tahunKpi'),
            'bobotKpi' => $request->get('bobotKpi'),
            'pembandingKpi' => $request->get('pembandingKpi'),
            'unitPengukuran' => $request->get('unitPengukuran'),
        ]);

        return $saved
            ? $this->helpers->retunJson(200, 'Data KPI berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Data KPI gagal ditambahkan');
    }

    public function edit($id)
    {
        $dataKpi = DataKpi::with(['areaKinerjaUtama', 'namaKpi'])->find($id);

        if (! $dataKpi) {
            return $this->helpers->retunJson(404, 'Data KPI tidak ditemukan');
        }

        $returnKpi = [
            'areaKinerja' => $dataKpi->areaKinerjaUtama ? (string) $dataKpi->areaKinerjaUtama->id : '',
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

    public function update(DataKpiRequest $request, $id)
    {
        $instansiId = Auth::user()->user_type !== 'App\Models\Admin'
            ? Auth::user()->user->instansi_id
            : $request->get('instansiId');

        $updated = $this->kpiService->updateKpi((int) $id, [
            'instansiId' => $instansiId,
            'areaKinerja' => $request->get('areaKinerja'),
            'namaKpi' => $request->get('namaKpi'),
            'targetKpi' => $request->get('targetKpi'),
            'tahunKpi' => $request->get('tahunKpi'),
            'bobotKpi' => $request->get('bobotKpi'),
            'pembandingKpi' => $request->get('pembandingKpi'),
            'unitPengukuran' => $request->get('unitPengukuran'),
        ]);

        return $updated
            ? $this->helpers->retunJson(200, 'Data KPI berhasil diupdate')
            : $this->helpers->retunJson(400, 'Data KPI gagal diupdate');
    }

    public function destroy($id)
    {
        $result = $this->kpiService->deleteKpi((int) $id);

        return $this->helpers->retunJson($result['ok'] ? 200 : 400, $result['message']);
    }

    public function listProgramKerja(Request $request)
    {
        $keyword = (string) $request->get('search', '');

        $programKerja = ProgramKerjaData::select('id', 'nama_program_kerja as name')
            ->when($keyword !== '', fn ($q) => $q->where('nama_program_kerja', 'LIKE', '%' . $keyword . '%'))
            ->orderBy('nama_program_kerja')
            ->get();

        return $this->helpers->retunJson(200, 'List Program Kerja ditemukan', $programKerja);
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new DataKpiExport($request), 'data_kpi.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $export = new DataKpiExport($request);
        $data = $export->view()->getData();
        $pdf = Pdf::loadView('contents.kpi.dataKpi.export_excel_pdf', [
            'dataKpi' => $data['dataKpi'],
            'tahun' => $data['tahun'],
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data_kpi.pdf');
    }
}
