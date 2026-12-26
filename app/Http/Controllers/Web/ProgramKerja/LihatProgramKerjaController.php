<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaData;
use App\Models\ProgramKerjaDokumen;
use App\Models\ProgramKerjaPekerjaan;

class LihatProgramKerjaController extends Controller
{
    public Helpers $helpers;

    public ProgramKerjaPekerjaan $programKerjaPekerjaan;

    public ProgramKerjaDokumen $programKerjaDokumen;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
        $this->programKerjaPekerjaan = new ProgramKerjaPekerjaan;
        $this->programKerjaDokumen = new ProgramKerjaDokumen;
    }

    public function index($programKerjaId)
    {
        $now = date('Y-m-d');
        $userLogin = Auth::user()->user?->noreg ?? Auth::user()->username;

        $data['programKerja'] = ProgramKerjaData::ringkasanProgramKerja($programKerjaId, $now, $userLogin);
        $data['pekerjaanSaya'] = $this->programKerjaPekerjaan->pekerjaanSaya($programKerjaId, $now, $userLogin);

        $dokumenPendukung = $this->programKerjaDokumen->ringkasanDokumenPekerjaan($programKerjaId, $now, $userLogin);
        $data['dokumenPendukung'] = $dokumenPendukung['dokumenPendukung'];
        $data['jumlahDokumen'] = $dokumenPendukung['jumlahDokumen'];

        $data['kontribusiManajemen'] = ProgramKerjaData::kontribusiManajemen($programKerjaId, $now, $userLogin);

        return view('contents.programKerja.lihatProgramKerja.index', $data);
    }
}
