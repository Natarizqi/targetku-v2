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
use Illuminate\Support\Facades\DB;

use App\Http\Requests\Instansi\RegistrasiRequest;

use App\Models\DataInstansi;
use App\Models\User;
use App\Models\SistemParameter;
use App\Models\Term;

class RegistrasiController extends Controller
{
    public $helpers;

    public $pathUploadSuratRegistrasi = 'public/instansi/surat-pernyataan/data/';
    public $pathUploadSuratRegistrasiTemp = 'public/instansi/surat-pernyataan/data/temp/';

    public function __construct()
    {
        $this->helpers = new Helpers;
    }

    public function index()
    {
        $sistemParameter = new SistemParameter;
        $globalLabel = $sistemParameter->settingDefault();
        $kebijakanPrivasi = Term::where('slug', 'kebijakan-privasi-platform')->first();
        $syaratKetentuan = Term::where('slug', 'syarat-dan-ketentuan-pengguna')->first();
        $pesanNonAktif = $sistemParameter->where('nama_parameter', 'pesan_user_nonaktif')->first();

        $data = [
            'globalLabel' => $globalLabel,
            'kebijakanPrivasi' => $kebijakanPrivasi,
            'syaratKetentuan' => $syaratKetentuan,
            'pesan_user' => $pesanNonAktif ? $pesanNonAktif->isi : 'Silahkan mendaftar Pelatihan "IMPLEMENTASI SISTEM PROJECT MANAJEMEN SISTEM". Informasi Pendaftaran, Hubungi Mirza Hariadi (0812-1517-7755) / Erma Elliana (0823-0017-0363)'
        ];

        return view('contents.instansi.registrasi.index', $data);
    }

    public function upload(Request $request)
    {
        $fileOriginal = $request->file('data_upload_surat');
        $originalName = $request->file('data_upload_surat')->getClientOriginalName();

        $filename = Str::random(15) . '-' . $originalName;
        $upload = $request->file('data_upload_surat')->storeAs($this->pathUploadSuratRegistrasiTemp, $filename);

        $data = [
            'filename' => $filename
        ];

        $upload ?
            $response = $this->helpers->retunJson(200, 'Upload Surat Pernyataan Berhasil', $data) :
            $response =  $this->helpers->retunJson(400, 'Upload Surat Pernyataan Gagal', $data);

        return $response;
    }

    public function delete(Request $request)
    {
        $fileSurat = $request->filename;
        $fileSuratPath = $this->pathUploadSuratRegistrasiTemp . $fileSurat;
        $hapusSurat = '';
        if (Storage::exists($fileSuratPath)) {
            $hapusSurat = Storage::delete($fileSuratPath);
        }
    }

    public function verifikasi()
    {
        $sistemParameter = new SistemParameter;
        $globalLabel = $sistemParameter->settingDefault();
        $data = [
            'globalLabel' => $globalLabel
        ];
        return view('contents.registrasi.verifikasi', $data);
    }

    public function store(RegistrasiRequest $request)
    {

        if ($request->get('filename')) {
            if (Storage::exists($this->pathUploadSuratRegistrasiTemp . $request->get('filename'))) {
                Storage::copy($this->pathUploadSuratRegistrasiTemp . $request->get('filename'), $this->pathUploadSuratRegistrasi . $request->get('filename'));
            }
        }

        if (Storage::exists($this->pathUploadSuratRegistrasiTemp . $request->get('filename'))) {
            $hapusSurat = Storage::delete($this->pathUploadSuratRegistrasiTemp . $request->get('filename'));
        }

        // Cek Email
        $cekEmail = DataInstansi::where('email', $request->email)->first();

        if ($cekEmail) {
            return $this->helpers->retunJson(400, 'Registrasi Gagal. Email sudah digunakan');
        }

        try {
            DB::beginTransaction();

            // Save Data
            $dataInstansi = DataInstansi::create([
                'instansi_id' => 99999,
                'nama_instansi' => $request->nama_instansi,
                'telepon' => $request->telepon,
                'surat_pernyataan' => $request->filename,
                'email' => $request->email,
                'status' => 'N',
                'alamat' => '',
                'status_reg' => 'Menunggu'
            ]);

            if ($dataInstansi) {
                $dataInstansi->update([
                    'instansi_id' => $dataInstansi->id
                ]);

                $saveData = $dataInstansi->user()->create([
                    'username' => $request->username_regis,
                    'name' => $request->nama_instansi,
                    'email' => $request->email,
                    'password' => \Hash::make($request->password),
                    'is_aktif' => 'tidak'
                ]);

                $user = User::where('id', $saveData->id)->first();
                if ($user) {
                    $simpan = $user->roles()->sync('2');
                }

                $saveData ?
                    $response = $this->helpers->retunJson(200, 'Registrasi Berhasil') :
                    $response = $this->helpers->retunJson(400, 'Registrasi Gagal');
            } else {
                $response = $this->helpers->retunJson(400, 'Registrasi Gagal');
            }

            DB::commit();

            return $response;
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Registrasi Gagal');
        }
    }
}
