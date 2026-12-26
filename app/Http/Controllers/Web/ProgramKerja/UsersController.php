<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Validator;

use App\Helpers\Helpers;
use App\Models\ProgramKerjaData;
use App\Models\ProgramKerjaPekerjaan;
use App\Models\User;
use App\Models\DataManajemen;

class UsersController extends Controller
{
    public $helpers;
    public $programKerjaData;
    public $programKerjaPekerjaan;
    public $user;
    public $dataManajemen;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index($programKerjaId)
    {
        $programKerjaData = ProgramKerjaData::withCount('user')->find($programKerjaId);

        return view('contents.programKerja.users.index', [
            'programKerja' => ProgramKerjaData::dataHeaderProgramKerja($programKerjaId),
            'programKerjaData' => $programKerjaData,
            'jumlahProgramKerja' => $programKerjaData?->user_count ?? 0,
        ]);
    }

    public function pilihanUsers(Request $request)
    {
        $instansiId = ProgramKerjaData::where('id', $request->id)->value('instansi_id');
        $usersProgramKerja = DataManajemen::where('instansi_id', $instansiId)
            ->when($request->search, fn ($query) => $query->where('nama_lengkap', 'like', '%' . $request->search . '%'))
            ->select('id as id', 'nama_lengkap as name')
            ->get();

        return $usersProgramKerja
            ? $this->helpers->retunJson(200, 'User Manajemen ditemukan', $usersProgramKerja)
            : $this->helpers->retunJson(404, 'User Manajemen tidak ditemukan');
    }

    public function storeUsers($id, Request $request)
    {
        // Validasi
        $validator = Validator::make($request->all(), [
            'usersProgramKerja' => 'required',
        ], [
            'usersProgramKerja.required' => 'User Manajemen tidak boleh kosong',
        ]);

        if ($validator->fails()) {
            return $this->helpers->retunJson(422, 'Inputan Error. Mohon Cek Ulang', $validator->errors());
        }

        $programKerjaData = ProgramKerjaData::find($id);

        if (empty($programKerjaData)) {
            return $this->helpers->retunJson(400, 'Program Kerja tidak ditemukan');
        }

        $saveData = DB::transaction(fn () => $programKerjaData->user()->syncWithoutDetaching($request->get('usersProgramKerja')));

        $saveData ?
            $response = $this->helpers->retunJson(200, 'User Manajemen Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'User Manajemen Gagal ditambahkan');

        return $response;
    }

    public function destroyUsers($id, $manajemen_id)
    {
        $programKerjaData = ProgramKerjaData::find($id);

        if ($programKerjaData) {
            DB::transaction(fn () => $programKerjaData->user()->detach($manajemen_id));

            $response = $this->helpers->retunJson(200, 'User Manajemen Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'User Manajemen Gagal dihapus');
        }

        return $response;
    }
}
