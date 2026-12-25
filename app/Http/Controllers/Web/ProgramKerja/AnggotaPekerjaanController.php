<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaData;
use App\Models\ProgramKerjaPekerjaan;
use App\Models\Anggota;
use App\Models\DataManajemen;

class AnggotaPekerjaanController extends Controller
{
    public $helpers;
    public $programKerjaData;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
        $this->programKerjaData = new ProgramKerjaData;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($programKerjaId)
    {
        $data['programKerja'] = $this->programKerjaData->dataHeaderProgramKerja($programKerjaId);
        $data['programKerjaData'] = $this->programKerjaData->where('id', $programKerjaId)->first();
        $data['jumlahAnggota'] = Anggota::whereHas('pekerjaan', function ($query) use ($programKerjaId) {
            $query->where('program_kerja_pekerjaan.program_kerja_id', $programKerjaId);
        })->count();

        return view('contents.programKerja.anggota.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $programKerjaId, $pekerjaanId)
    {
        $anggotaId = [];

        $anggotaPekerjaan = json_decode($request->anggotaPekerjaan);

        try {
            DB::beginTransaction();

            $pekerjaan = ProgramKerjaPekerjaan::where('id', $pekerjaanId)->with('programKerja')->first();
            if ($anggotaPekerjaan != null) {
                foreach ($anggotaPekerjaan as $anggota) {
                    $checkAnggota = Anggota::firstOrCreate([
                        'nama_anggota' => $anggota->value,
                        'instansi_id' => $pekerjaan->programKerja->instansi_id
                    ]);

                    $anggotaId[] = $checkAnggota->id;
                }
            }

            //Sync Anggota ke Pekerjaan
            $syncToAnggota = $pekerjaan->anggota()->sync($anggotaId);

            //Hapus Anggota yang tidak punya pekerjaan
            $deleteAnggota = Anggota::whereNotIn('id', $anggotaId)->whereDoesntHave('pekerjaan')->delete();

            DB::commit();

            $syncToAnggota  ?
                $response = $this->helpers->retunJson(200, 'Anggota Berhasil ditambahkan') :
                $response = $this->helpers->retunJson(400, 'Anggota Gagal ditambahkan');

            return $response;
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Anggota Gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($programKerjaId, $pekerjaanId)
    {
        $pekerjaan = ProgramKerjaPekerjaan::where('id', $pekerjaanId)->with('programKerja')->first();
        $data['pekerjaan'] = $pekerjaan;
        $data['anggotaInstansi'] = Anggota::where('instansi_id', $pekerjaan->programKerja->instansi_id)->select('nama_anggota')->pluck('nama_anggota');
        $data['anggotaPekerjaan'] = $pekerjaan->anggota()->pluck('nama_anggota');
        $data['leaderPekerjaan'] = DataManajemen::where('id', $pekerjaan->leader_id)->select('id', 'nama_lengkap')->first();
        return $this->helpers->retunJson(200, 'Anggota ditemukan', $data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($programKerjaId, $id)
    {
        $anggota = ProgramKerjaPekerjaan::where('id', $id)->first();

        if ($anggota) {
            $anggota->destroy($id);

            $response = $this->helpers->retunJson(200, 'Pekerjaan Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Pekerjaan Gagal dihapus');
        }

        return $response;
    }
}
