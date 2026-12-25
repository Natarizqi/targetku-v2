<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use App\Models\ProgramKerjaData;
use App\Helpers\Helpers;

class SemuaProgramKerjaExport implements FromView, ShouldAutoSize
{
    protected $request;
    protected $helpers;

    public function __construct(Request $request)
    {
        $this->request = $request ?: request();
        $this->helpers = new Helpers();
    }

    public function view(): View
    {
        $now = date('Y-m-d');

        $search = $this->request->get('search');
        $statusProgramKerja = $this->request->get('statusProgramKerja');
        $statusPengerjaan = $this->helpers->mappingStatusPengerjaan($this->request->get('statusPengerjaan'));

        $batasWaktuParam = $this->request->get('batasWaktu');
        $batasWaktuMulai = null;
        $batasWaktuSelesai = null;

        if ($batasWaktuParam) {
            $batasWaktu = explode(' - ', $batasWaktuParam);
            if (isset($batasWaktu[0]) && isset($batasWaktu[1])) {
                $batasWaktuMulai = date('Y-m-d', strtotime(str_replace('/', '-', $batasWaktu[0])));
                $batasWaktuSelesai = date('Y-m-d', strtotime(str_replace('/', '-', $batasWaktu[1])));
            }
        }

        $programKerja = ProgramKerjaData::with(['totalBiaya', 'kategori', 'leader', 'instansi'])
            ->withCount([
                'pekerjaan as totalPekerjaan',
                'pekerjaan as selesai' => function ($query) use ($now) {
                    return $query->where('status_pekerjaan', 'done');
                },
                'pekerjaan as terlambat' => function ($query) use ($now) {
                    return $query->where('status_pekerjaan', '!=', 'done')
                        ->whereDate('batas_waktu', '<', $now);
                },
            ])
            ->when($search, function ($query) use ($search) {
                $query->where('nama_program_kerja', 'like', '%' . $search . '%');
            })
            ->when($statusProgramKerja, function ($query) use ($statusProgramKerja) {
                $query->where('status_program_kerja', $statusProgramKerja);
            })
            ->when($statusPengerjaan, function ($query) use ($statusPengerjaan) {
                $query->where('status_pengerjaan', $statusPengerjaan);
            })
            ->when($batasWaktuMulai && $batasWaktuSelesai, function ($query) use ($batasWaktuMulai, $batasWaktuSelesai) {
                if (strtotime($batasWaktuMulai) == strtotime($batasWaktuSelesai)) {
                    return $query->where(function ($q) use ($batasWaktuMulai) {
                        $q->whereDate('mulai_program_kerja', $batasWaktuMulai)
                            ->orWhereDate('batas_waktu', $batasWaktuMulai);
                    });
                } else {
                    return $query->whereDate('batas_waktu', '>=', $batasWaktuMulai)
                        ->whereDate('mulai_program_kerja', '<=', $batasWaktuSelesai);
                }
            })->get();

        return view('contents.programKerja.semuaProgramKerja.export_excel_pdf', ['programKerja' => $programKerja]);
    }
}
