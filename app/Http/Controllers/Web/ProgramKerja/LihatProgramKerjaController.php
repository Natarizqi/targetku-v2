<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaData;
use App\Models\ProgramKerjaPekerjaan;
use App\Models\ProgramKerjaDokumen;

class LihatProgramKerjaController extends Controller
{
    public $helpers;
    public $programKerjaData;
    public $programKerjaPekerjaan;
    public $programKerjaDokumen;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
        $this->programKerjaData = new ProgramKerjaData;
        $this->programKerjaPekerjaan = new ProgramKerjaPekerjaan;
        $this->programKerjaDokumen = new ProgramKerjaDokumen;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($programKerjaId)
    {
        $now = date('Y-m-d');
        $userLogin = Auth::user()->user?->noreg ?? Auth::user()->username;

        // Hitung Pekerjaan
        $data['programKerja'] = $this->programKerjaData->ringkasanProgramKerja($programKerjaId, $now, $userLogin);

        // Pekerjaan Saya
        $data['pekerjaanSaya'] = $this->programKerjaPekerjaan->pekerjaanSaya($programKerjaId, $now, $userLogin);

        // Dokumen Pendukung
        $dokumenPendukung = $this->programKerjaDokumen->ringkasanDokumenPekerjaan($programKerjaId, $now, $userLogin);
        $data['dokumenPendukung'] = $dokumenPendukung['dokumenPendukung'];
        $data['jumlahDokumen'] = $dokumenPendukung['jumlahDokumen'];

        // Kontribusi Manajemen
        $data['kontribusiManajemen'] = $this->programKerjaData->kontribusiManajemen($programKerjaId, $now, $userLogin);

        return view('contents.programKerja.lihatProgramKerja.index', $data);
    }
}
