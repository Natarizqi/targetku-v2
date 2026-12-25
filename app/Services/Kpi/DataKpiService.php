<?php

namespace App\Services\Kpi;

use App\Models\DataKpi;
use Illuminate\Support\Facades\DB;

class DataKpiService
{
    public function createKpi(array $data, ?int $programKerjaId = null): DataKpi
    {
        return DB::transaction(function () use ($data, $programKerjaId) {
            $areaKinerja = ! empty($data['areaKinerja']) ? (string) $data['areaKinerja'] : '-';

            $kpi = DataKpi::create([
                'instansi_id' => $data['instansiId'],
                'area_kinerja' => $areaKinerja,
                'nama' => $data['namaKpi'],
                'target' => $data['targetKpi'],
                'tahun' => $data['tahunKpi'],
                'bobot' => $data['bobotKpi'],
                'pembanding_id' => $data['pembandingKpi'],
                'unit_pengukuran_id' => $data['unitPengukuran'],
            ]);

            if ($programKerjaId) {
                $kpi->programKerja()->syncWithoutDetaching($programKerjaId);
            }

            return $kpi;
        });
    }

    public function updateKpi(int $id, array $data): ?DataKpi
    {
        $kpi = DataKpi::find($id);

        if (! $kpi) {
            return null;
        }

        $areaKinerja = array_key_exists('areaKinerja', $data)
            ? (! empty($data['areaKinerja']) ? (string) $data['areaKinerja'] : '-')
            : $kpi->area_kinerja;

        $updatePayload = [
            'instansi_id' => $data['instansiId'] ?? $kpi->instansi_id,
            'area_kinerja' => $areaKinerja,
            'nama' => $data['namaKpi'],
            'target' => $data['targetKpi'],
            'tahun' => $data['tahunKpi'] ?? $kpi->tahun,
            'bobot' => $data['bobotKpi'],
            'pembanding_id' => $data['pembandingKpi'],
            'unit_pengukuran_id' => $data['unitPengukuran'],
        ];

        if ((float) $kpi->bobot !== (float) $data['bobotKpi'] && $kpi->skor !== null) {
            $updatePayload['skor_akhir'] = $kpi->hitungSkorAkhir($data['bobotKpi'], $kpi->skor);
        }

        DataKpi::where('id', $id)->update($updatePayload);

        return $kpi->fresh();
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function deleteKpi(int $id): array
    {
        $kpi = DataKpi::withCount(['kpiPekerjaan', 'programKerja'])->find($id);

        if (! $kpi) {
            return ['ok' => false, 'message' => 'Data KPI tidak ditemukan'];
        }

        if ($kpi->program_kerja_count >= 1) {
            return ['ok' => false, 'message' => 'Data KPI gagal dihapus karena sudah ada Program Kerja di dalamnya'];
        }

        if ($kpi->kpi_pekerjaan_count >= 1) {
            return ['ok' => false, 'message' => 'Data KPI gagal dihapus karena sudah ada pekerjaan di dalamnya'];
        }

        $kpi->delete();

        return ['ok' => true, 'message' => 'Data KPI berhasil dihapus'];
    }

    public function updateHasil(int $id, float $realisasi, float $skor): bool
    {
        $kpi = DataKpi::find($id);

        if (! $kpi) {
            return false;
        }

        $skorAkhir = $kpi->hitungSkorAkhir($kpi->bobot, $skor);

        return DataKpi::where('id', $id)->update([
            'realisasi' => $realisasi,
            'skor' => $skor,
            'skor_akhir' => $skorAkhir,
        ]) > 0;
    }

    public function attachProgramKerja(int $kpiId, int $programKerjaId): bool
    {
        $kpi = DataKpi::find($kpiId);

        if (! $kpi) {
            return false;
        }

        $kpi->programKerja()->syncWithoutDetaching($programKerjaId);

        return true;
    }

    public function detachProgramKerja(int $kpiId, int $programKerjaId): bool
    {
        $kpi = DataKpi::find($kpiId);

        if (! $kpi) {
            return false;
        }

        $kpi->programKerja()->detach($programKerjaId);

        return true;
    }
}
