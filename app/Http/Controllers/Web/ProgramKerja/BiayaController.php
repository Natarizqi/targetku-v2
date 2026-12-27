<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;
use App\Http\Requests\ProgramKerja\BiayaProgramKerjaRequest;

use App\Models\ProgramKerjaBiaya;
use App\Models\ProgramKerjaData;

class BiayaController extends Controller
{
    public $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index($programKerjaId)
    {
        $data['programKerja'] = ProgramKerjaData::find($programKerjaId);
        $data['biayaProgramKerja'] = ProgramKerjaBiaya::where('program_kerja_id', $programKerjaId)->first();

        return view('contents.programKerja.biaya.index', $data);
    }

    public function edit($programKerjaId)
    {
        $biayaProgramKerja = ProgramKerjaBiaya::where('program_kerja_id', $programKerjaId)->first();

        if ($biayaProgramKerja == null) {
            return $this->helpers->retunJson(404, 'Anggaran belum diinputkan.');
        }

        $biayaProgramKerjaData = [
            'namaInstansi' => 'Test Instansi',
            'instansiId' => $biayaProgramKerja->instansi_id,
            'totalBiaya' => $biayaProgramKerja->total_biaya,
            'catatan' => $biayaProgramKerja->catatan,
        ];

        return $this->helpers->retunJson(200, 'Anggaran ditemukan', $biayaProgramKerjaData);
    }

    public function store(BiayaProgramKerjaRequest $request, $programKerjaId)
    {
        $programKerja = ProgramKerjaData::find($programKerjaId);

        if (! $programKerja || ! $programKerja->canBeManagedByCurrentUser()) {
            return $this->helpers->retunJson(403, 'Hanya Leader Program Kerja yang dapat mengubah anggaran Program Kerja.');
        }

        $saveData = DB::transaction(fn () => ProgramKerjaBiaya::updateOrCreate(
            ['program_kerja_id' => $programKerjaId],
            [
                'total_biaya' => $request->get('totalBiaya'),
                'catatan' => $request->get('catatan'),
            ]
        ));

        return $saveData
            ? $this->helpers->retunJson(200, 'Anggaran Berhasil diubah')
            : $this->helpers->retunJson(400, 'Anggaran Gagal diubah');
    }
}
