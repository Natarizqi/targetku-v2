<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use App\Models\ProgramKerjaData;

class LaporanProgramKerjaExport implements FromView, ShouldAutoSize
{
    public $batasWaktuMulai;
    public $batasWaktuSelesai;

    public function __construct($batasWaktuMulai, $batasWaktuSelesai)
    {
        $this->batasWaktuMulai = $batasWaktuMulai;
        $this->batasWaktuSelesai = $batasWaktuSelesai;
    }

    public function view(): View
    {
        $now = date('Y-m-d');
        $batasWaktuMulai = $this->batasWaktuMulai;
        $batasWaktuSelesai = $this->batasWaktuSelesai;

        $programKerja = ProgramKerjaData::query()
            ->with([
                'kpi' => function ($query) {
                    return $query->with(['namaKpi']);
                }, 'totalBiaya', 'instansi', 'leader'
            ])
            ->withSum('pekerjaan as total_biaya_pekerjaan', 'biaya')
            ->when(strtotime($batasWaktuMulai) == strtotime($batasWaktuSelesai), function ($query) use ($batasWaktuMulai, $batasWaktuSelesai) {
                return $query->whereDate('mulai_program_kerja', $batasWaktuMulai)->orWhereDate('batas_waktu', $batasWaktuMulai);
            }, function ($query)  use ($batasWaktuMulai, $batasWaktuSelesai) {
                return $query->whereDate('batas_waktu', '>=', $batasWaktuMulai)
                    ->whereDate('mulai_program_kerja', '<=', $batasWaktuSelesai);
            })
            ->hitungPekerjaan($now)
            ->get();

        $tanggalVisual = date('d/m/Y', strtotime($batasWaktuMulai)) . ' - ' . date('d/m/Y', strtotime($batasWaktuSelesai));

        return view('contents.programKerja.laporan.laporanByProgramKerjaExport', [
            'programKerja' => $programKerja,
            'tanggal' => $tanggalVisual
        ]);
    }
}
