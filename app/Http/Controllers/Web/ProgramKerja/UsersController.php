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
        $this->helpers = new Helpers;
        $this->programKerjaData = new ProgramKerjaData;
        $this->programKerjaPekerjaan = new ProgramKerjaPekerjaan;
        $this->user = new User;
        $this->dataManajemen = new DataManajemen;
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
        $data['jumlahProgramKerja'] = $data['programKerjaData']->user()->count();
        return view('contents.programKerja.users.index', $data);
    }

    public function pilihanUsers(Request $request)
    {
        //Id yang diterima program_kerja_id
        $programKerjaData = $this->programKerjaData->where('id', $request->id)->first();
        $usersProgramKerja = $this->dataManajemen->where('instansi_id', $programKerjaData->instansi_id)
            ->when($request->search, function ($query) use ($request) {
                $query->where('nama_lengkap', 'like', '%' . $request->search . '%');
            })
            ->select('id as id', 'nama_lengkap as name')->get();


        $usersProgramKerja ?
            $response = $this->helpers->retunJson(200, 'User Manajemen ditemukan', $usersProgramKerja) :
            $response = $this->helpers->retunJson(404, 'User Manajemen tidak ditemukan');

        return $response;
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

        $programKerjaData = ProgramKerjaData::where('id', $id)->first();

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
        $programKerjaData = ProgramKerjaData::where('id', $id)->first();

        if ($programKerjaData) {
            DB::transaction(fn () => $programKerjaData->user()->detach($manajemen_id));

            $response = $this->helpers->retunJson(200, 'User Manajemen Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'User Manajemen Gagal dihapus');
        }

        return $response;
    }
}
