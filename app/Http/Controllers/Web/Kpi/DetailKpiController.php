<?php

namespace App\Http\Controllers\Web\Kpi;

use App\Http\Controllers\Controller;

use App\Helpers\Helpers;
use App\Http\Requests\Kpi\DaftarProgramKerjaRequest;
use App\Http\Requests\Kpi\HasilKpiRequest;
use App\Services\Kpi\DataKpiService;

use App\Models\DataKpi;
use App\Models\ProgramKerjaData;

class DetailKpiController extends Controller
{
    public Helpers $helpers;

    public function __construct(private readonly DataKpiService $kpiService)
    {
        $this->helpers = Helpers::instance();
    }

    public function index($kpiId)
    {
        $kpi = DataKpi::with(['areaKinerjaUtama', 'namaKpi', 'instansi'])->find($kpiId);
        $data['kpi'] = $kpi;
        $data['availableProgramKerja'] = ProgramKerjaData::query()
            ->when($kpi?->instansi_id, fn ($q) => $q->where('instansi_id', $kpi->instansi_id))
            ->orderBy('nama_program_kerja')
            ->get(['id', 'nama_program_kerja', 'mulai_program_kerja']);

        return view('contents.kpi.detailKpi.index', $data);
    }

    public function editHasil($id)
    {
        $dataKpi = DataKpi::find($id);

        if (! $dataKpi) {
            return $this->helpers->retunJson(404, 'Data KPI tidak ditemukan');
        }

        return $this->helpers->retunJson(200, 'Data KPI ditemukan', [
            'realisasiKpi' => $dataKpi->realisasi,
            'skorKpi' => $dataKpi->skor,
            'targetKpi' => $dataKpi->target,
            'pembandingId' => $dataKpi->pembanding_id,
            'pembandingCode' => $dataKpi->pembanding_kpi,
            'pengukuranCode' => $dataKpi->pengukuran_kpi,
        ]);
    }

    public function updateHasil(HasilKpiRequest $request, $id)
    {
        $updated = $this->kpiService->updateHasil(
            (int) $id,
            (float) $request->get('realisasiKpi'),
            (float) $request->get('skorKpi')
        );

        return $updated
            ? $this->helpers->retunJson(200, 'Realisasi & skor KPI berhasil diupdate')
            : $this->helpers->retunJson(400, 'Data KPI gagal diupdate');
    }

    public function storeProgramKerja(DaftarProgramKerjaRequest $request, $id)
    {
        $attached = $this->kpiService->attachProgramKerja((int) $id, (int) $request->get('programKerja'));

        return $attached
            ? $this->helpers->retunJson(200, 'Program Kerja berhasil dihubungkan ke KPI')
            : $this->helpers->retunJson(400, 'KPI tidak ditemukan');
    }

    public function destroyProgramKerja($id, $programKerja)
    {
        $detached = $this->kpiService->detachProgramKerja((int) $id, (int) $programKerja);

        return $detached
            ? $this->helpers->retunJson(200, 'Program Kerja berhasil dilepas dari KPI')
            : $this->helpers->retunJson(400, 'Program Kerja gagal dilepas');
    }
}
