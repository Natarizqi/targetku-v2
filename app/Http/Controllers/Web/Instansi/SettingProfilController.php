<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Helpers\Helpers;
use Validator;

use App\Http\Requests\Instansi\SettingProfilRequest;

use App\Models\DataInstansi;
use App\Models\DataManajemen;
use App\Models\User;

class SettingProfilController extends Controller
{
    public $helpers;

    public $pathFotoSdm = 'public/manajemen/foto/';
    public $pathFotoSdmTemp = 'public/manajemen/foto/temp/';
    public $pathLogoInstansi = 'public/instansi/logo/';
    public $pathLogoInstansiTemp = 'public/instansi/logo/temp/';

    /**
     * Constructor.
     *
     * @return void
     */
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
        return view('contents.instansi.settingProfil.index');
    }

    public function update(SettingProfilRequest $request)
    {
        $userId = Auth::user()->user->id;

        // Edit Profil Instansi Manajemen
        if (Auth::user()->user_type == 'App\Models\DataInstansi') {
            $dataUpdate = [
                'nama_instansi' => $request->get('namaInstansi'),
                'kode_instansi' => $request->get('kodeInstansi'),
                'telepon' => $request->get('telepon'),
                'email' => $request->get('email'),
                'alamat' => $request->get('alamat')
            ];

            if ($request->get('foto')) {
                if (!(Storage::exists($this->pathLogoInstansi . $request->get('foto')))) {
                    Storage::copy($this->pathLogoInstansiTemp . $request->get('foto'), $this->pathLogoInstansi . $request->get('foto'));
                    $this->hapusLogoFotoTemp($request->get('foto'));

                    $dataUpdate['logo_instansi'] = $request->get('foto');
                }
            } else {
                $dataUpdate['logo_instansi'] = null;
            }

            $saveData = DataInstansi::where('id', $userId)->update($dataUpdate);

            $updateNoRegPeserta = app('App\Http\Controllers\Web\Instansi\DataInstansiController')->updatePrefixManajemen($userId, $request->get('kodeInstansi'));
        }

        // Edit Profil Manajemen
        if (Auth::user()->user_type == 'App\Models\DataManajemen') {
            $dataUpdate = [
                'gelar_depan' => $request->get('gelarDepan'),
                'gelar_belakang' => $request->get('gelarBelakang'),
                'nama_lengkap' => $request->get('namaLengkap'),
                'no_hp' => $request->get('noHp'),
                'jabatan' => $request->get('jabatan'),
                'kelamin' => $request->get('kelamin'),
            ];

            if ($request->get('foto')) {
                if (!(Storage::exists($this->pathFotoPeserta . $request->get('foto')))) {
                    Storage::copy($this->pathFotoPesertaTemp . $request->get('foto'), $this->pathFotoPeserta . $request->get('foto'));
                    $this->hapusLogoFotoTemp($request->get('foto'));

                    $dataUpdate['foto'] = $request->get('foto');
                }
            }

            $saveData = DataManajemen::where('id', $userId)->update($dataUpdate);
        }

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Profil berhasil diubah') :
            $response = $this->helpers->retunJson(400, 'Profil gagal diubah');

        return $response;
    }

    /**
     * Upload Logo Diklat.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function upload(Request $request)
    {
        $originalName = $request->file('file')->getClientOriginalName();
        $filename = Str::random(15) . '-' . $originalName;

        if (Auth::user()->user_type == 'App\Models\DataInstansi') {
            $path = $request->file('file')->storeAs($this->pathLogoInstansiTemp, $filename);
        }

        if (Auth::user()->user_type == 'App\Models\DataManajemen') {
            $path = $request->file('file')->storeAs($this->pathFotoPesertaTemp, $filename);
        }

        return $this->helpers->retunJson(200, 'Foto Profil berhasil diupload', ['filename' => $filename]);
    }

    /**
     * Hapus Foto Profil.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request)
    {
        $foto = $request->get('foto');

        $foto ? $response = $this->hapusLogoFoto($foto) : $response = '';

        return $response;
    }

    public function hapusLogoFoto($foto)
    {
        $foto = $foto;

        if (Auth::user()->user_type == 'App\Models\DataInstansi') {
            $fotoPath = $this->pathLogoInstansi . $foto;
        }

        if (Auth::user()->user_type == 'App\Models\DataManajemen') {
            $fotoPath = $this->pathFotoSdm . $foto;
        }

        $hapusLogoFotoSdm = '';

        if (Storage::exists($fotoPath)) {
            $hapusLogoFotoSdm = Storage::delete($fotoPath);
        }
    }

    public function hapusLogoFotoTemp($foto)
    {
        $foto = $foto;

        if (Auth::user()->user_type == 'App\Models\DataInstansi') {
            $fotoPath = $this->pathLogoInstansiTemp . $foto;
        }

        if (Auth::user()->user_type == 'App\Models\DataManajemen') {
            $fotoPath = $this->pathFotoSdmTemp . $foto;
        }

        $hapusLogoFotoSdm = '';

        if (Storage::exists($fotoPath)) {
            $hapusLogoFotoSdm = Storage::delete($fotoPath);
        }
    }
}
