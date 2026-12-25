<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\Helpers;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\Instansi\DataInstansiRequest;
use App\Http\Requests\Instansi\AkunDataInstansiRequest;

use App\Models\DataInstansi;
use App\Models\DataManajemen;
use App\Models\MasterSubscribe;
use App\Models\User;
use App\Models\MasterPrioritasPekerjaan;
use Carbon\Carbon;

class DataInstansiController extends Controller
{
    public $helpers;

    public $pathUploadSuratPernyataan = 'public/instansi/surat-pernyataan/data/';
    public $pathUploadSuratPernyataanTemp = 'public/instansi/surat-pernyataan/data/temp/';

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
    }

    public function index()
    {
        $data = [
            'status' => $this->helpers->status(),
            'statusReg' => $this->helpers->statusRegistrasi(),
            'paketSubscribe' => MasterSubscribe::orderBy('id', 'ASC')->get()
        ];

        return view('contents.instansi.dataInstansi.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(DataInstansiRequest $request)
    {
        try {
            DB::beginTransaction();

            // Save Data
            $masterinstansi = DataInstansi::create([
                'instansi_id' => 99999,
                'nama_instansi' => $request->namaInstansi,
                'alamat' => $request->alamat,
                'kode_instansi' => $request->kodeInstansi,
                'telepon' => $request->telepon,
                'email' => $request->email,
                'status' => $request->status,
                'status_reg' => $request->statusReg
            ]);

            if ($masterinstansi) {
                $masterinstansi->update([
                    'instansi_id' => $masterinstansi->id
                ]);

                //Save User
                $saveData = $masterinstansi->user()->create([
                    'username' => $request->username,
                    'name' => $request->namaInstansi,
                    'email' => $request->email,
                    'password' => \Hash::make($request->password),
                    'is_aktif' => $request->status == 'Y' ? 'aktif' : 'tidak'
                ]);

                $user = User::where('id', $saveData->id)->first();
                if ($user) {
                    $simpan = $user->roles()->sync('2');
                }

                // Save Data Prioritas
                $savePrioritas = MasterPrioritasPekerjaan::insert([
                    [
                        'instansi_id' => $masterinstansi->id,
                        'nama' => 'Rendah',
                    ],
                    [
                        'instansi_id' => $masterinstansi->id,
                        'nama' => 'Medium',
                    ],
                    [
                        'instansi_id' => $masterinstansi->id,
                        'nama' => 'Tinggi',
                    ]
                ]);

                $saveData && $savePrioritas ?
                    $response = $this->helpers->retunJson(200, 'Data Instansi Berhasil ditambahkan') :
                    $response = $this->helpers->retunJson(400, 'Data Instansi Gagal ditambahkan');
            } else {
                $response = $this->helpers->retunJson(400, 'Data Instansi Gagal ditambahkan');
            }

            DB::commit();

            return $response;
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Data Instansi Gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function unduhSuratPernyataan($id)
    {
        $dataInstansi = DataInstansi::where('id', $id)->withoutGlobalScope('statusAktif')->first();
        if (!$dataInstansi->surat_pernyataan) {
            abort(404, 'Page not found.');
        }
        if (Storage::exists($this->pathUploadSuratPernyataan . $dataInstansi->surat_pernyataan)) {
            $filePath = $this->pathUploadSuratPernyataan . $dataInstansi->surat_pernyataan;

            $extension = pathinfo($filePath)['extension'];

            return Storage::download($filePath, 'Surat Pernyataan ' . $dataInstansi->nama_instansi . '.' . $extension, []);
        } else {
            abort(404, 'Page not found.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $datainstansi = DataInstansi::where('id', $id)->withoutGlobalScope('statusAktif')->first();

        $datainstansi ?
            $response = $this->helpers->retunJson(200, 'Data Instansi ditemukan', $datainstansi) :
            $response = $this->helpers->retunJson(404, 'Data Instansi tidak ditemukan');

        return $response;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(DataInstansiRequest $request, $id)
    {
        if ($request->mulaiMasaSubscribe || $request->selectUpdateSubscribe) {
            // Update Status Registrasi
            $paketId = $request->paketId ?? $request->selectUpdateSubscribe;
            $paketSubscribe = MasterSubscribe::where('id', $paketId)->first();
            $lamaMasaSubscribe = $paketSubscribe->lama_masa_subscribe ?? 30;
            $expiredDate =  Carbon::now()->addDays($lamaMasaSubscribe);

            try {
                DB::beginTransaction();

                $saveData = DataInstansi::where('id', $id)
                    ->withoutGlobalScope('statusAktif')
                    ->update([
                        'status' => 'Y',
                        'expired_date' => $expiredDate,
                        'subscribe_id' => $paketId
                    ]);

                $saveUser = User::where('user_id', $id)->where('user_type', 'App\Models\DataInstansi')->update([
                    'is_aktif' => 'aktif'
                ]);

                $saveData && $saveUser ?
                    $response = $this->helpers->retunJson(200, 'Update Paket Subscribe Berhasil') :
                    $response = $this->helpers->retunJson(400, 'Update Paket Subscribe Gagal');

                DB::commit();

                return $response;
            } catch (\Throwable $th) {
                return $this->helpers->retunJson(400, 'Update Paket Subscribe Gagal');
            }
        }

        if ($request->statusReg) {
            try {
                DB::beginTransaction();

                // Update Status Registrasi
                $lamaMasaSubscribe = MasterSubscribe::where('id', $request->paketId)->first() ?? 30;
                $expiredDate =  Carbon::now()->addDays($lamaMasaSubscribe->lama_masa_subscribe);

                $saveData = DataInstansi::where('id', $id)
                    ->withoutGlobalScope('statusAktif')
                    ->update([
                        'status_reg' => $request->statusReg,
                        'status' => $request->statusReg == 'Setuju' ? 'Y' : 'N',
                        'subscribe_id' => $request->statusReg == 'Setuju' ? $lamaMasaSubscribe->id : null,
                        'expired_date' => $request->statusReg == 'Setuju' ? $expiredDate : null,
                    ]);

                $saveUser = User::where('user_id', $id)->where('user_type', 'App\Models\DataInstansi')->update([
                    'is_aktif' => $request->statusReg == 'Setuju' ? 'aktif' : 'tidak'
                ]);

                // Save Data Prioritas
                $savePrioritas = MasterPrioritasPekerjaan::insert([
                    [
                        'instansi_id' => $id,
                        'nama' => 'Rendah',
                    ],
                    [
                        'instansi_id' => $id,
                        'nama' => 'Medium',
                    ],
                    [
                        'instansi_id' => $id,
                        'nama' => 'Tinggi',
                    ]
                ]);

                $saveData && $saveUser && $savePrioritas ?
                    $response = $this->helpers->retunJson(200, 'Ubah Status Registrasi Berhasil') :
                    $response = $this->helpers->retunJson(400, 'Ubah Status Registrasi Gagal');

                DB::commit();

                return $response;
            } catch (\Throwable $th) {
                DB::rollBack();

                return $this->helpers->retunJson(400, 'Ubah Status Registrasi Gagal');
            }
        }

        try {
            DB::beginTransaction();

            // Update Data Sebelum Update Prefix
            $saveData = DataInstansi::where('id', $id)
                ->withoutGlobalScope('statusAktif')
                ->update([
                    'nama_instansi' => $request->namaInstansi,
                    'alamat' => $request->alamat,
                    'kode_instansi' => $request->kodeInstansi,
                    'telepon' => $request->telepon,
                    'email' => $request->email,
                    'status' => $request->status,
                ]);

            //Update Prefix Username Peserta
            $updatePrefixManajemen = $this->updatePrefixManajemen($id, $request->kode_instansi);

            //Handle Data Hilang
            $cekuser = User::where('user_id', $id)->where('user_type', 'App\Models\DataInstansi')->count();
            if ($cekuser < 1) {
                //Save User
                $masterinstansi = DataInstansi::where('id', $id)->withoutGlobalScope('statusAktif')->first();

                //Save User
                $username = str_replace(' ', '', Str::lower($request->namaInstansi));

                //Check
                $checkUsername = User::where('username', $username)->count();
                if ($checkUsername > 0) {
                    $username = $username . Str::random(4);
                }

                $saveUser = $masterinstansi->user()->create([
                    'username' => $checkUsername,
                    'name' => $request->namaInstansi,
                    'email' => $request->email,
                    'password' => \Hash::make('12345678'),
                    'is_aktif' => $request->status == 'Y' ? 'aktif' : 'tidak'
                ]);

                $user = User::where('id', $saveUser->id)->first();
                if ($user) {
                    $simpan = $user->roles()->sync('2');
                }
            }

            $saveUser = User::where('user_id', $id)->where('user_type', 'App\Models\DataInstansi')->update([
                'name' => $request->namaInstansi,
                'is_aktif' => $request->status == 'Y' ? 'aktif' : 'tidak',
                'email' => $request->email
            ]);

            $user = User::where('user_id', $id)->where('user_type', 'App\Models\DataInstansi')->first();
            if ($user) {
                $simpan = $user->roles()->sync('2');
            }

            $saveData && $saveUser ?
                $response = $this->helpers->retunJson(200, 'Data Instansi Berhasil Diperbarui') :
                $response = $this->helpers->retunJson(400, 'Data Instansi Gagal Diperbarui');

            DB::commit();

            return $response;
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Data Instansi Gagal Diperbarui');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $datainstansi = DataInstansi::where('id', $id)->withoutGlobalScope('statusAktif')->first();

        if ($datainstansi) {
            try {
                DB::beginTransaction();

                $datainstansi->destroy($id);

                $user = User::where('user_id', $id)->where('user_type', 'App\Models\DataInstansi')->first();
                $user->roles()->detach('2');

                $datainstansi->user()->delete();

                DB::commit();

                return $this->helpers->retunJson(200, 'Data Instansi Berhasil dihapus');
            } catch (\Throwable $th) {
                DB::rollBack();

                return $this->helpers->retunJson(400, 'Data Instansi Gagal dihapus');
            }

            $response = $this->helpers->retunJson(200, 'Data Instansi Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Data Instansi Gagal dihapus');
        }

        return $response;
    }

    public function editAkunUser($id)
    {
        $datainstansi = DataInstansi::where('id', $id)->with('paketSubscribe')->withoutGlobalScope('statusAktif')->first();
        $user = $datainstansi->user()->first();

        $datainstansi->expired_date = $datainstansi->expired_date ? Carbon::parse($datainstansi->expired_date)->isoFormat('DD MMMM YYYY') : '<button class="btn btn-sm btn-primary" onclick="mulaiMasaSubscribe(' . $datainstansi->id . ')">Mulai Masa Subscribe</button>';

        $data = [
            'datainstansi' => $datainstansi,
            'user' => $user,
            'statusReg' => collect($this->helpers->statusRegistrasi())->where('value', $datainstansi->status_reg)->first(),
            'gambarBase64' => $datainstansi->gambar_base_64_ava
        ];
        $datainstansi ?
            $response = $this->helpers->retunJson(200, 'Akun User Data Instansi ditemukan', $data) :
            $response = $this->helpers->retunJson(404, 'Akun User Data Instansi tidak ditemukan');

        return $response;
    }

    public function updateAkunUser(AkunDataInstansiRequest $request, $id)
    {
        if ($request->password != '') {
            $dataUpdate = [
                'username' => $request->username,
                'password' => \Hash::make($request->password)
            ];
        } else {
            $dataUpdate = [
                'username' => $request->username
            ];
        }

        try {
            DB::beginTransaction();

            $saveUser = User::where('user_id', $id)->where('user_type', 'App\Models\DataInstansi')->update($dataUpdate);
            $user = User::where('user_id', $id)->where('user_type', 'App\Models\DataInstansi')->first();
            if ($user) {
                $simpan = $user->roles()->sync('2');
            }

            DB::commit();

            $saveUser ?
                $response = $this->helpers->retunJson(200, 'Akun User Data Instansi Berhasil Diperbarui') :
                $response = $this->helpers->retunJson(400, 'Akun User Data Instansi Gagal Diperbarui');

            return $response;
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Akun User Data Instansi Gagal Diperbarui');
        }
    }

    public function updatePrefixManajemen($id, $prefix)
    {
        $masterinstansi = DataInstansi::where('id', $id)->with('manajemen')->withoutGlobalScope('statusAktif')->first();
        $prefixLama = $masterinstansi->kode_instansi;
        $prefixBaru = $prefix;
        foreach ($masterinstansi->manajemen as $manajemen) {
            $nomor = substr($manajemen->noreg, -6);
            $no_reg_baru = $masterinstansi->kode_instansi . $nomor;

            $update = DataManajemen::where('id', $manajemen->id)
                ->update(['noreg' => $no_reg_baru]);
            $updateUser = User::where('user_id', $manajemen->id)
                ->where('user_type', 'App\Models\DataManajemen')
                ->update(['username' => $no_reg_baru]);
        }
    }
}
