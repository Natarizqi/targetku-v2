<?php

namespace App\Services\ProgramKerja;

use App\Helpers\Helpers;
use App\Models\DataManajemen;
use App\Models\ProgramKerjaData;
use Illuminate\Http\Request;

class LaporanService
{
    public Helpers $helpers;

    public function __construct()
    {
        $this->helpers = new Helpers;
    }

    /**
     * Normalisasi periode dari parameter `tanggal` (dd/mm/yyyy - dd/mm/yyyy)
     * atau `start_date` & `end_date` (Y-m-d).
     *
     * @return array{tanggal: string, startDate: string, endDate: string, filterTanggal: array}
     */
    public function resolvePeriode(Request $request): array
    {
        $rawStart = $request->get('start_date');
        $rawEnd = $request->get('end_date');

        if ($rawStart && $rawEnd) {
            $startTs = strtotime($rawStart);
            $endTs = strtotime($rawEnd);
            if ($startTs && $endTs) {
                $tanggal = date('d/m/Y', $startTs) . ' - ' . date('d/m/Y', $endTs);
            } else {
                $tanggal = $this->defaultRangeString();
            }
        } else {
            $tanggal = trim((string) $request->get('tanggal', '')) ?: $this->defaultRangeString();
        }

        $filterTanggal = $this->helpers->filterTanggal($tanggal);

        return [
            'tanggal' => $tanggal,
            'startDate' => $filterTanggal['mulai'],
            'endDate' => $filterTanggal['selesai'],
            'filterTanggal' => $filterTanggal,
        ];
    }

    public function getMonevSummary(array $filterTanggal): array
    {
        $manajemen = new DataManajemen;

        return [
            'prokerTerbanyak' => $manajemen->hitungTotalProkerRingkasan('desc', $filterTanggal),
            'prokerSedikit' => $manajemen->hitungTotalProkerRingkasan('asc', $filterTanggal),
            'prokerTerlambatTerbanyak' => $manajemen->hitungTotalTerlambatProkerRingkasan('desc', $filterTanggal),
            'prokerTerlambatSedikit' => $manajemen->hitungTotalTerlambatProkerRingkasan('asc', $filterTanggal),
            'pekerjaanTerbanyak' => $manajemen->hitungTotalPekerjaanRingkasan('desc', $filterTanggal),
            'pekerjaanSedikit' => $manajemen->hitungTotalPekerjaanRingkasan('asc', $filterTanggal),
            'pekerjaanTerlambatTerbanyak' => $manajemen->hitungTotalTerlambatPekerjaanRingkasan('desc', $filterTanggal),
            'pekerjaanTerlambatSedikit' => $manajemen->hitungTotalTerlambatPekerjaanRingkasan('asc', $filterTanggal),
        ];
    }

    public function getProgramKerjaSummary(array $filterTanggal): array
    {
        $programKerja = new ProgramKerjaData;

        $totalBiaya = $programKerja->totalBiayaSemuaProgramKerja($filterTanggal);
        $rangkumanSemuaPekerjaan = $programKerja->rangkumanSemuaPekerjaan($filterTanggal);

        return [
            'prokerByMulaiPerBulan' => $programKerja->dataProgramKerjaByMulaiPerBulan($filterTanggal),
            'rangkumanProgramKerja' => $programKerja->rangkumanSemuaProgramKerja($filterTanggal),
            'totalBiaya' => $totalBiaya,
            'rangkumanSemuaPekerjaan' => $rangkumanSemuaPekerjaan,
            'waktuSemuaProgramKerja' => $programKerja->totalWaktuSemuaProgramKerja($filterTanggal),
            'presentasePenggunaanBiaya' => $totalBiaya['biayaTotalRaw'] != 0
                ? round(($rangkumanSemuaPekerjaan['totalBiayaDigunakanRaw'] / $totalBiaya['biayaTotalRaw']) * 100, 1)
                : 0,
            'presentasePekerjaanSelesai' => $rangkumanSemuaPekerjaan['totalPekerjaan'] != 0
                ? round(($rangkumanSemuaPekerjaan['totalPekerjaanSelesai'] / $rangkumanSemuaPekerjaan['totalPekerjaan']) * 100, 1)
                : 0,
        ];
    }

    private function defaultRangeString(): string
    {
        return date('d/m/Y', strtotime('-29 day')) . ' - ' . date('d/m/Y', strtotime('+29 day'));
    }
}
