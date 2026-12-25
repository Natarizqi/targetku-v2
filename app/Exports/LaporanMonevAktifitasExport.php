<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

use App\Models\DataManajemen;
use App\Helpers\Helpers;

class LaporanMonevAktifitasExport implements FromView, ShouldAutoSize
{
    public $tanggal;

    public function __construct($tanggal)
    {
        $this->tanggal = $tanggal;
    }

    public function view(): View
    {
        $helpers = new Helpers;
        $now = date('Y-m-d');
        $filterTanggal = $helpers->filterTanggal($this->tanggal);

        $mulai = $filterTanggal['mulai'];
        $selesai = $filterTanggal['selesai'];

        $dataManajemen = DataManajemen::checkInstansiManual()
            ->withCount([
                'programKerja as totalAnggotaProgramKerja' => function ($query) use ($mulai, $selesai) {
                    return $query->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                        return $query->whereDate('mulai_program_kerja', $mulai)->orWhereDate('batas_waktu', $mulai);
                    }, function ($query)  use ($mulai, $selesai) {
                        return $query->whereDate('batas_waktu', '>=', $mulai)
                            ->whereDate('mulai_program_kerja', '<=', $selesai);
                    });
                }
            ])
            ->kontribusiPekerjaanManajemenSemua($now, $filterTanggal)
            ->kontribusiProgramKerjaManajemenSemua($now, $filterTanggal)
            ->orderBy('totalPekerjaan', 'desc')
            ->get();

        return view('contents.programKerja.laporan.laporanByManajemenExport', [
            'dataManajemen' => $dataManajemen,
            'tanggal' => $this->tanggal
        ]);
    }
}
