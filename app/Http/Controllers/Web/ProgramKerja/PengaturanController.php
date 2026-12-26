<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;
use App\Http\Requests\ProgramKerja\PengaturanProgramKerjaRequest;

use App\Models\DataInstansi;
use App\Models\ProgramKerjaData;

class PengaturanController extends Controller
{
    public $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index($programKerjaId)
    {
        $data['instansi'] = DataInstansi::select(['id', 'nama_instansi'])->orderBy('nama_instansi')->get();
        $data['programKerja'] = ProgramKerjaData::find($programKerjaId);

        return view('contents.programKerja.pengaturan.index', $data);
    }

    public function edit($programKerjaId)
    {
        $programKerja = ProgramKerjaData::where('id', $programKerjaId)->with('instansi', 'leader', 'kategori')->first();

        if ($programKerja == null) {
            return $this->helpers->retunJson(404, 'Data Program Kerja tidak ditemukan');
        }

        $ProgramKerjaData = [
            'namaInstansi' => $programKerja->instansi->nama_instansi,
            'instansiId' => $programKerja->instansi_id,
            'namaProgramKerja' => $programKerja->nama_program_kerja,
            'deskripsi' => $programKerja->deskripsi,
            'mulaiProgramKerja' => $programKerja->mulaiProgramKerjaForm,
            'batasWaktu' => $programKerja->batasWaktuForm,
            'statusProgramKerja' => $programKerja->status_program_kerja,
            'statusPengerjaan' => $programKerja->statusPengerjaanForm,
            'leaderId' => $programKerja->leader_id,
            'leader' => $programKerja->leader->nama_lengkap ?? 'Pilih Leader Program Kerja',
            'kategoriId' => $programKerja->kategori_id,
            'namaKategori' => $programKerja->kategori ? $programKerja->kategori->nama : '-',
        ];

        return $this->helpers->retunJson(200, 'Data Program Kerja ditemukan', $ProgramKerjaData);
    }

    public function store(PengaturanProgramKerjaRequest $request, $programKerjaId)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        $programKerja = ProgramKerjaData::find($programKerjaId);

        $saveData = DB::transaction(fn () => ProgramKerjaData::where('id', $programKerjaId)->update([
            'instansi_id' => $instansiId,
            'nama_program_kerja' => $request->get('namaProgramKerja'),
            'deskripsi' => $request->get('deskripsi'),
            'batas_waktu' => $request->get('batasWaktu'),
            'status_program_kerja' => $request->get('statusProgramKerja'),
            'status_pengerjaan' => $request->get('statusPengerjaan'),
            'leader_id' => $request->get('leaderProgramKerja'),
            'kategori_id' => $request->get('kategoriProker'),
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Data Program Kerja Berhasil diubah')
            : $this->helpers->retunJson(400, 'Data Program Kerja Gagal diubah');
    }
}
