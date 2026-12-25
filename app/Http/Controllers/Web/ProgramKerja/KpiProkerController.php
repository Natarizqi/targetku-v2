<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\ProgramKerja\DataKpiRequest;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaData;
use App\Models\DataKpi;

class KpiProkerController extends Controller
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
    public function index($programKerjaId)
    {
        $data['programKerja'] = ProgramKerjaData::where('id', $programKerjaId)->first();
        $data['tahunProker'] = $this->helpers->convertTanggal($data['programKerja']->mulai_program_kerja, 'Y');
        $data['pembandingKpi'] = $this->helpers->mappingPembandingKpi();
        $data['unitPengukuran'] = $this->helpers->mappingUnitPengukuranKpi();

        return view('contents.programKerja.kpi.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(DataKpiRequest $request, $programKerjaId)
    {
        $programKerja = ProgramKerjaData::where('id', $programKerjaId)->first();

        try {
            DB::beginTransaction();

            $dataKpi = DataKpi::create([
                'area_kinerja' => '-',
                'instansi_id' => $programKerja->instansi_id,
                'nama' => $request->get('namaKpi'),
                'target' => $request->get('targetKpi'),
                'tahun' => $this->helpers->convertTanggal($programKerja->mulai_program_kerja, 'Y'),
                'bobot' => $request->get('bobotKpi'),
                'pembanding_id' => $request->get('pembandingKpi'),
                'unit_pengukuran_id' => $request->get('unitPengukuran'),
            ]);

            $dataKpi->programKerja()->syncWithoutDetaching($programKerjaId);

            DB::commit();

            return $this->helpers->retunJson(200, 'Data KPI Berhasil ditambahkan');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Data KPI Gagal ditambahkan');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($programKerjaId, $id)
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
    public function update(DataKpiRequest $request, $programKerjaId, $id)
    {
        $programKerja = ProgramKerjaData::where('id', $programKerjaId)->first();

        try {
            DB::beginTransaction();
            $dataUpdate = [
                'area_kinerja' => '-',
                'instansi_id' => $programKerja->instansi_id,
                'nama' => $request->get('namaKpi'),
                'target' => $request->get('targetKpi'),
                'tahun' => $this->helpers->convertTanggal($programKerja->mulai_program_kerja, 'Y'),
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
            DataKpi::where('id', $id)->update($dataUpdate);

            $dataKpi->programKerja()->syncWithoutDetaching($programKerjaId);

            DB::commit();

            return $this->helpers->retunJson(200, 'Data KPI Berhasil diupdate');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Data KPI Gagal diupdate');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($programKerjaId, $id)
    {
        try {
            $dataKpi = DataKpi::where('id', $id)
                ->withCount('kpiPekerjaan')
                ->first();

            if ($dataKpi->kpi_pekerjaan_count >= 1) {
                return $this->helpers->retunJson(400, 'Data KPI Gagal dihapus. Karena sudah ada pekerjaan didalamnya');
            }

            DB::beginTransaction();

            $dataKpi->destroy($id);
            $dataKpi->programKerja()->detach($programKerjaId);

            DB::commit();

            return $this->helpers->retunJson(200, 'Data KPI Berhasil dihapus');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Data KPI Gagal dihapus');
        }
    }
}
