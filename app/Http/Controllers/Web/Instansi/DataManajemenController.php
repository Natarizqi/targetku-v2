<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use App\Exceptions\Handler;
use App\Helpers\Helpers;
use App\Http\Requests\Instansi\DataManajemenRequest;
use App\Imports\DataManajemenImport;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

use App\Models\DataManajemen;
use App\Models\MasterSubscribeManajemen;
use App\Models\DataInstansi;
use App\Models\User;

use Carbon\Carbon;

class DataManajemenController extends Controller
{
    public $helpers, $pathFotoPeserta;

    public $pathImportDataManajemenTemp = 'public/dataSedih/data/temp/';

    public function __construct()
    {
        $this->helpers = new Helpers;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $instansiManajemen = DataInstansi::all();
        $paketSubscribe = MasterSubscribeManajemen::all();
        return view('contents.instansi.dataManajemen.index', compact('instansiManajemen', 'paketSubscribe'));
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
    public function store(DataManajemenRequest $request)
    {
        if (Auth::user()->user_type == 'App\Models\DataInstansi') {
            $instansi_id = Auth::user()->user->id;
            $request['instansiId'] = $instansi_id;
        } else {
            $instansi_id = $request->instansiId;
        }

        //Generate No. Registasi Manajemen
        $noregistrasi = $this->createNoRegistrasi($instansi_id);


        $request['noreg'] = $noregistrasi;

        // Hitung Max Manajemen
        $jumlahPeserta = DataManajemen::where('instansi_id', $instansi_id)->count();

        if ($jumlahPeserta >= 50) {
            return $this->helpers->retunJson(400, 'Anda Sudah Melebihi Kuota 50 Manajemen');
        }

        try {
            DB::beginTransaction();

            $dataManajemen = DataManajemen::create([
                'noreg' => $noregistrasi,
                'nama_lengkap' => $request->namaLengkap,
                'gelar_depan' => $request->gelarDepan,
                'gelar_belakang' => $request->gelarBelakang,
                'kelamin' => $request->kelamin,
                'jabatan' => $request->jabatan,
                'unit_kerja_id' => $request->unitKerja,
                'status' => $request->status,
                'instansi_id' => $request->instansiId,
                'no_hp' => $request->noHp
            ]);
            if ($dataManajemen) {
                try {
                    //Save User
                    $saveData = $dataManajemen->user()->create([
                        'username' => $noregistrasi,
                        'name' => $request->namaLengkap,
                        'email' => $request->email,
                        'password' => \Hash::make('12345678'),
                        'is_aktif' => 'aktif'
                    ]);

                    $user = User::where('id', $saveData->id)->first();
                    if ($user) {
                        $simpan = $user->roles()->sync('3');
                    }

                    $simpan ?
                        $response = $this->helpers->retunJson(200, 'Data Manajemen Berhasil ditambahkan') :
                        $response = $this->helpers->retunJson(400, 'Data Manajemen Gagal ditambahkan');
                } catch (\Exception $e) {
                    DataManajemen::where('id', $dataManajemen->id)->delete();
                    $response = $this->helpers->retunJson(400, 'Data Manajemen Gagal ditambahkan, E-mail Sudah Digunakan');
                }
            } else {
                $response = $this->helpers->retunJson(400, 'Data Manajemen Gagal ditambahkan');
            }

            DB::commit();

            return $response;
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Data Manajemen Gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function preview($id)
    {
        $manajemen = DataManajemen::where('id', $id)
            ->with(['instansiManajemen', 'jabatanPegawai', 'unitKerja'])
            ->first();
        $user = $manajemen->user()->first();
        $gambarbase64Foto = '';
        if ($manajemen->foto) {
            $fileFoto = Storage::get($this->pathFotoPeserta . $manajemen->foto);
            $gambarbase64Foto = base64_encode($fileFoto);
        }
        $dataManajemen = $manajemen->toArray();

        $dataManajemen['status'] = $manajemen->statusBadge;
        $dataManajemen['user'] = $user;
        $dataManajemen['base64Foto'] = $gambarbase64Foto;
        $dataManajemen['gelar_depan'] = $dataManajemen['gelar_depan'] ?? '';
        $dataManajemen['gelar_belakang'] = $dataManajemen['gelar_belakang'] ?? '';
        $dataManajemen['nama_lengkap'] = $dataManajemen['nama_lengkap'] ?? '';
        $dataManajemen['jabatanNama'] = $dataManajemen['jabatan_pegawai'] ? $dataManajemen['jabatan_pegawai']['nama'] : '-';
        $dataManajemen['unitKerjaNama'] = $dataManajemen['unit_kerja'] ? $dataManajemen['unit_kerja']['nama'] : '-';

        $gelarDepan = $dataManajemen['gelar_depan'] ? $dataManajemen['gelar_depan'] . ' ' : '';
        $gelarBelakang = $dataManajemen['gelar_belakang'] ? ' ' . $dataManajemen['gelar_belakang'] : '';
        $namaLengkap = $gelarDepan . $manajemen['nama_lengkap'] . $gelarBelakang;

        $dataManajemen['namaLengkap'] = $namaLengkap;
        $manajemen ?
            $response = $this->helpers->retunJson(200, 'Data Manajemen ditemukan', $dataManajemen) :
            $response = $this->helpers->retunJson(404, 'Data Manajemen tidak ditemukan');
        return $response;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $manajemen = DataManajemen::where('id', $id)
            ->with(['user', 'jabatanPegawai', 'unitKerja'])
            ->first();
        $gambarbase64Foto = '';
        if ($manajemen->foto) {
            if (Storage::exists($this->pathFotoPeserta . $manajemen->foto)) {
                $fileFoto = Storage::get($this->pathFotoPeserta . $manajemen->foto);
                $gambarbase64Foto = base64_encode($fileFoto);
            }
        }
        $dataManajemen = $manajemen->toArray();
        $dataManajemen['base64Foto'] = $gambarbase64Foto;
        $dataManajemen['jabatanNama'] =  $manajemen['jabatanPegawai'] ? $manajemen['jabatanPegawai']['nama'] : '-';
        $dataManajemen['unitKerjaNama'] =  $manajemen['unitKerja'] ? $manajemen['unitKerja']['nama'] : '-';

        $manajemen ?
            $response = $this->helpers->retunJson(200, 'Data Manajemen ditemukan', $dataManajemen) :
            $response = $this->helpers->retunJson(404, 'Data Manajemen tidak ditemukan');
        return $response;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(DataManajemenRequest $request, $id)
    {
        // Hapus Foto Lama
        $dataLama = DataManajemen::where('id', $id)->first();

        // Hitung Max Manajemen
        $jumlahPeserta = DataManajemen::where('instansi_id', $request->instansi_id)->count();

        if ($jumlahPeserta >= 50) {
            return $this->helpers->retunJson(400, 'Anda Sudah Melebihi Kuota 50 Manajemen');
        }

        if (Auth::user()->user_type == 'App\Models\DataInstansi') {
            $instansi_id = Auth::user()->user->id;
            $request['instansiId'] = $instansi_id;
        } else {
            $instansi_id = $request->instansiId;
        }

        $saveRequest = $request->only('gelarDepan', 'gelarBelakang', 'namaLengkap', 'email', 'status', 'instansi_id', 'no_hp', 'jabatan', 'kelamin');

        try {
            DB::beginTransaction();

            $dataManajemen = DataManajemen::where('id', $id)->update([
                'nama_lengkap' => $request->namaLengkap,
                'gelar_depan' => $request->gelarDepan,
                'gelar_belakang' => $request->gelarBelakang,
                'kelamin' => $request->kelamin,
                'jabatan' => $request->jabatan,
                'unit_kerja_id' => $request->unitKerja,
                'status' => $request->status,
                'instansi_id' => $request->instansiId,
                'no_hp' => $request->noHp
            ]);

            if ($dataManajemen) {
                try {
                    //Save User
                    $saveData = User::where('user_id', $id)->where('user_type', 'App\Models\DataManajemen')->update([
                        'name' => $request->namaLengkap,
                        'email' => $request->email
                    ]);

                    // $user = User::where('user_id', $id)->first();
                    $user = User::where('user_id', $id)->where('user_type', 'App\Models\DataManajemen')->first();
                    if ($user) {
                        $simpan = $user->roles()->sync('3');
                    }

                    $saveData ?
                        $response = $this->helpers->retunJson(200, 'Data Manajemen Berhasil diupdate') :
                        $response = $this->helpers->retunJson(400, 'Data Manajemen Gagal diupdate');
                } catch (\Exception $e) {
                    $response = $this->helpers->retunJson(400, 'Data Manajemen Gagal Diupdate, E-mail Mungkin Sudah Digunakan');
                }
            } else {
                $response = $this->helpers->retunJson(400, 'Data Manajemen Gagal diupdate');
            }

            DB::commit();

            return $response;
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Data Manajemen Gagal diupdate');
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
        $dataManajemen = DataManajemen::where('id', $id)->first();
        if (!$dataManajemen) {
            return $this->helpers->retunJson(400, 'Data Manajemen Gagal dihapus');
        }

        try {
            DB::beginTransaction();
            $user = User::where('user_id', $id)->where('user_type', 'App\Models\DataManajemen')->first();
            $user->roles()->detach('3');

            $dataManajemen->user()->delete();

            $dataManajemen->destroy($id);

            DB::commit();

            $response = $this->helpers->retunJson(200, 'Data Manajemen Berhasil dihapus');
            return $response;
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Data Manajemen gagal dihapus');
        }
    }


    public function createNoRegistrasi($instansi_id)
    {
        $dataInstansi = DataInstansi::where('id', $instansi_id)->first();
        $kodeManajemen = $dataInstansi->kode_instansi ?? 'JYI' . $dataInstansi->id . '-';
        $last_data = DataManajemen::where('instansi_id', $instansi_id)->orderBy('id', 'DESC')->first();

        if ($last_data) {
            $last_code = $last_data->noreg;
            $new_code = $last_data->noreg;
        } else {
            $last_code = $kodeManajemen . '000000';
            $new_code = $kodeManajemen . '000001';
        }


        if ($new_code == $last_code) {
            //Untuk Peserta Jaya Institute Beri Prefix Code JYI
            $last_number = substr($last_code, -6);
            $new_number = (int)$last_number + 1;
            $new_number_format = str_pad($new_number, 6, '0', STR_PAD_LEFT);
            $new_code = $kodeManajemen . $new_number_format;
        }

        return $new_code;
    }

    public function resetAkun(Request $request)
    {
        $id = $request->id;
        $dataManajemen = DataManajemen::where('id', $id)->first();

        //Save User
        $saveData = User::where('user_id', $id)->where('user_type', 'App\Models\DataManajemen')->update([
            'username' => $dataManajemen->noreg,
            'name' => $dataManajemen->nama_lengkap,
            'password' => \Hash::make('12345678'),
            'is_aktif' => 'aktif'
        ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Akun User Berhasil di Reset', $dataManajemen) :
            $response = $this->helpers->retunJson(404, 'Akun User Gagal di Reset');

        return $response;
    }

    public function import(Request $request)
    {
        if (!isset($request->instansi_id) || $request->instansi_id == '') {
            if (Auth::user()->user_type == 'App\Models\Admin') {
                return $this->helpers->retunJson(402, 'Pilih Instansi/Instansi Manajemen Terlebih Dahulu');
            } else {
                session(['instansi_id_temp' => Auth::user()->user_id]);
            }
        } else {
            session(['instansi_id_temp' => $request->instansi_id]);
        }

        // Hitung Max Manajemen
        $jumlahPeserta = DataManajemen::where('instansi_id', $request->instansi_id)->count();

        if ($jumlahPeserta >= 50) {
            return $this->helpers->retunJson(417, 'Anda Sudah Melebihi Kuota 50 Manajemen');
        }

        $userBaru = [];

        $fileOriginal = $request->file('data_manajemen_import');
        $originalName = $request->file('data_manajemen_import')->getClientOriginalName();

        $filename = Str::random(15) . '-' . $originalName;
        $path = $request->file('data_manajemen_import')->storeAs($this->pathImportDataManajemenTemp, $filename);

        $urlFile = $this->pathImportDataManajemenTemp . $filename;
        $file = Storage::get($urlFile);

        $import = new DataManajemenImport;
        Excel::import($import, $fileOriginal);
        $getRowCount = $import->getRowCount();

        if ($getRowCount <= 0) {
            return $this->helpers->retunJson(417, 'Tidak Ada Data yang Terimport, Periksa Kembali File Anda');
        }
        for ($i = 1; $i < $getRowCount + 1; $i++) {
            $userBaru['id'][] = session('new_user_' . $i);
        }

        if (Storage::exists($urlFile)) {
            $hapus = Storage::delete($urlFile);
        }

        $data = [
            'filename' => $originalName,
            'import' => $import,
            'id_user_baru' => $userBaru
        ];

        // Hitung Max Manajemen
        $jumlahPeserta = DataManajemen::where('instansi_id', $request->instansi_id)->count();

        if ($jumlahPeserta >= 50) {
            return $this->helpers->retunJson(200, 'Import Data Manajemen Berhasil, Kuota Manajemen Anda Sudah Penuh 50 Manajemen', $data);
        } else {
            return $this->helpers->retunJson(200, 'Import Data Manajemen Berhasil', $data);
        }
    }

    public function updateSubscribe(Request $request, $id)
    {
        // Update Status Registrasi
        $paketId = $request->selectUpdateSubscribe;
        $paketSubscribe = MasterSubscribeManajemen::where('id', $paketId)->first();
        $lamaMasaSubscribe = $paketSubscribe->lama_masa_subscribe ?? 30;
        $expiredDate =  Carbon::now()->addDays($lamaMasaSubscribe);

        try {
            DB::beginTransaction();

            $saveData = DataManajemen::where('id', $id)
                ->update([
                    'status' => 'Y',
                    'expired_date' => $expiredDate,
                    'subscribe_id' => $paketId
                ]);

            $saveUser = User::where('user_id', $id)->where('user_type', 'App\Models\DataManajemen')->update([
                'is_aktif' => 'aktif'
            ]);

            $saveData && $saveUser ?
                $response = $this->helpers->retunJson(200, 'Update Paket Subscribe Berhasil') :
                $response = $this->helpers->retunJson(400, 'Update Paket Subscribe Gagal');

            DB::commit();

            return $response;
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Update Paket Subscribe Gagal');
        }
    }
}
