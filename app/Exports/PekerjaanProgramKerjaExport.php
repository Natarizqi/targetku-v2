<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;

use App\Models\ProgramKerjaData;
use App\Models\ProgramKerjaPekerjaan;

use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PekerjaanProgramKerjaExport implements FromView, ShouldAutoSize
{
    protected $programKerjaId;

    public function __construct($programKerjaId)
    {
        $this->programKerjaId = $programKerjaId;
    }

    public function view(): View
    {
        $pekerjaan = ProgramKerjaPekerjaan::where('program_kerja_id', $this->programKerjaId)
            ->with(['prioritas', 'jenisPekerjaan', 'leader', 'kpiPekerjaan'])
            ->orderBy('id', 'desc')
            ->get();

        $programKerja = ProgramKerjaData::find($this->programKerjaId);

        return view('contents.programKerja.pekerjaan.export_excel_pdf', [
            'pekerjaan' => $pekerjaan,
            'programKerja' => $programKerja,
        ]);
    }
}
