<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;

use App\Helpers\Helpers;
use App\Http\Requests\ProgramKerja\DataKpiRequest;
use App\Services\Kpi\DataKpiService;

use App\Models\DataKpi;
use App\Models\MasterAreaKinerjaUtama;
use App\Models\ProgramKerjaData;

class KpiProkerController extends Controller
{
    public Helpers $helpers;

    public function __construct(private readonly DataKpiService $kpiService)
    {
        $this->helpers = Helpers::instance();
    }

    public function index($programKerjaId)
    {
        $programKerja = ProgramKerjaData::with('kpi')->findOrFail($programKerjaId);
        $linkedIds = $programKerja->kpi->pluck('id')->all();

        $data['programKerja'] = $programKerja;
        $data['tahunProker'] = $this->helpers->convertTanggal($programKerja->mulai_program_kerja, 'Y');
        $data['pembandingKpi'] = $this->helpers->mappingPembandingKpi();
        $data['unitPengukuran'] = $this->helpers->mappingUnitPengukuranKpi();
        $data['areaKinerja'] = MasterAreaKinerjaUtama::orderBy('nama')->get();
        $data['existingKpis'] = DataKpi::with(['areaKinerjaUtama', 'namaKpi'])
            ->where('instansi_id', $programKerja->instansi_id)
            ->when(! empty($linkedIds), fn ($q) => $q->whereNotIn('id', $linkedIds))
            ->orderByDesc('tahun')
            ->orderBy('nama')
            ->get();

        return view('contents.programKerja.kpi.index', $data);
    }

    public function store(DataKpiRequest $request, $programKerjaId)
    {
        $programKerja = ProgramKerjaData::find($programKerjaId);

        if (! $programKerja) {
            return $this->helpers->retunJson(404, 'Program Kerja tidak ditemukan');
        }

        try {
            $this->kpiService->createKpi([
                'instansiId' => $programKerja->instansi_id,
                'areaKinerja' => $request->get('areaKinerja'),
                'namaKpi' => $request->get('namaKpi'),
                'targetKpi' => $request->get('targetKpi'),
                'tahunKpi' => $this->helpers->convertTanggal($programKerja->mulai_program_kerja, 'Y'),
                'bobotKpi' => $request->get('bobotKpi'),
                'pembandingKpi' => $request->get('pembandingKpi'),
                'unitPengukuran' => $request->get('unitPengukuran'),
            ], (int) $programKerjaId);

            return $this->helpers->retunJson(200, 'Data KPI berhasil ditambahkan');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Data KPI gagal ditambahkan');
        }
    }

    public function edit($programKerjaId, $id)
    {
        $dataKpi = DataKpi::with(['areaKinerjaUtama', 'namaKpi'])->find($id);

        if (! $dataKpi) {
            return $this->helpers->retunJson(404, 'Data KPI tidak ditemukan');
        }

        return $this->helpers->retunJson(200, 'Data KPI ditemukan', [
            'areaKinerja' => $dataKpi->areaKinerjaUtama ? (string) $dataKpi->areaKinerjaUtama->id : '',
            'namaKpi' => $dataKpi->namaKpi ? $dataKpi->namaKpi->nama : $dataKpi->nama,
            'targetKpi' => $dataKpi->target,
            'tahunKpi' => $dataKpi->tahun,
            'instansiId' => $dataKpi->instansi_id,
            'bobotKpi' => $dataKpi->bobot,
            'pembandingKpi' => $dataKpi->pembanding_id,
            'unitPengukuran' => $dataKpi->unit_pengukuran_id,
        ]);
    }

    public function update(DataKpiRequest $request, $programKerjaId, $id)
    {
        $programKerja = ProgramKerjaData::find($programKerjaId);

        if (! $programKerja) {
            return $this->helpers->retunJson(404, 'Program Kerja tidak ditemukan');
        }

        try {
            $updated = $this->kpiService->updateKpi((int) $id, [
                'instansiId' => $programKerja->instansi_id,
                'areaKinerja' => $request->get('areaKinerja'),
                'namaKpi' => $request->get('namaKpi'),
                'targetKpi' => $request->get('targetKpi'),
                'tahunKpi' => $this->helpers->convertTanggal($programKerja->mulai_program_kerja, 'Y'),
                'bobotKpi' => $request->get('bobotKpi'),
                'pembandingKpi' => $request->get('pembandingKpi'),
                'unitPengukuran' => $request->get('unitPengukuran'),
            ]);

            return $updated
                ? $this->helpers->retunJson(200, 'Data KPI berhasil diupdate')
                : $this->helpers->retunJson(400, 'Data KPI gagal diupdate');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Data KPI gagal diupdate');
        }
    }

    public function destroy($programKerjaId, $id)
    {
        $detached = $this->kpiService->detachProgramKerja((int) $id, (int) $programKerjaId);

        return $detached
            ? $this->helpers->retunJson(200, 'KPI berhasil dilepas dari Program Kerja')
            : $this->helpers->retunJson(400, 'KPI gagal dilepas');
    }
}
