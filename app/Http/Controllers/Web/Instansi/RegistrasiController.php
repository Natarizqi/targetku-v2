<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

use App\Helpers\Helpers;
use App\Http\Requests\Instansi\RegistrasiRequest;
use App\Services\Instansi\DataInstansiService;

use App\Models\SistemParameter;
use App\Models\Term;

class RegistrasiController extends Controller
{
    public Helpers $helpers;

    public string $pathUploadSuratRegistrasi = 'public/instansi/surat-pernyataan/data/';

    public string $pathUploadSuratRegistrasiTemp = 'public/instansi/surat-pernyataan/data/temp/';

    public function __construct(private readonly DataInstansiService $instansiService)
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        $sistemParameter = new SistemParameter;
        $globalLabel = $sistemParameter->settingDefault();
        $kebijakanPrivasi = Term::where('slug', 'kebijakan-privasi-platform')->first();
        $syaratKetentuan = Term::where('slug', 'syarat-dan-ketentuan-pengguna')->first();
        $pesanNonAktif = SistemParameter::where('nama_parameter', 'pesan_user_nonaktif')->first();

        return view('contents.instansi.registrasi.index', [
            'globalLabel' => $globalLabel,
            'kebijakanPrivasi' => $kebijakanPrivasi,
            'syaratKetentuan' => $syaratKetentuan,
            'pesan_user' => $pesanNonAktif
                ? $pesanNonAktif->isi
                : 'Silahkan mendaftar Pelatihan "IMPLEMENTASI SISTEM PROJECT MANAJEMEN SISTEM". Informasi Pendaftaran, Hubungi Mirza Hariadi (0812-1517-7755) / Erma Elliana (0823-0017-0363)',
        ]);
    }

    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'data_upload_surat' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ], [
            'data_upload_surat.required' => 'Pilih file surat pernyataan terlebih dahulu',
            'data_upload_surat.mimes' => 'Format file harus PDF, DOC, DOCX, JPG, atau PNG',
            'data_upload_surat.max' => 'Ukuran file maksimal 5 MB',
        ]);

        if ($validator->fails()) {
            return $this->helpers->retunJson(422, $validator->errors()->first(), $validator->errors());
        }

        $file = $request->file('data_upload_surat');
        $safeOriginal = preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
        $filename = Str::random(15) . '-' . $safeOriginal;
        $upload = $file->storeAs($this->pathUploadSuratRegistrasiTemp, $filename);

        return $upload
            ? $this->helpers->retunJson(200, 'Surat pernyataan berhasil diunggah', ['filename' => $filename])
            : $this->helpers->retunJson(400, 'Gagal mengunggah surat pernyataan');
    }

    public function delete(Request $request)
    {
        $fileSurat = basename((string) $request->filename);
        $fileSuratPath = $this->pathUploadSuratRegistrasiTemp . $fileSurat;

        if ($fileSurat !== '' && Storage::exists($fileSuratPath)) {
            Storage::delete($fileSuratPath);
        }

        return $this->helpers->retunJson(200, 'File surat pernyataan dihapus');
    }

    public function verifikasi()
    {
        $sistemParameter = new SistemParameter;

        return view('contents.registrasi.verifikasi', [
            'globalLabel' => $sistemParameter->settingDefault(),
        ]);
    }

    public function store(RegistrasiRequest $request)
    {
        $filename = basename((string) $request->get('filename'));
        $tempPath = $this->pathUploadSuratRegistrasiTemp . $filename;
        $finalPath = $this->pathUploadSuratRegistrasi . $filename;

        if (! Storage::exists($tempPath) && ! Storage::exists($finalPath)) {
            return $this->helpers->retunJson(422, 'File surat pernyataan tidak ditemukan, silakan unggah ulang', [
                'filename' => ['File surat pernyataan tidak ditemukan, silakan unggah ulang'],
            ]);
        }

        try {
            if (Storage::exists($tempPath)) {
                Storage::copy($tempPath, $finalPath);
                Storage::delete($tempPath);
            }

            $payload = $request->validated();
            $payload['filename'] = $filename;

            $this->instansiService->registerPublic($payload);

            return $this->helpers->retunJson(200, 'Registrasi instansi berhasil dikirim');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Registrasi gagal diproses, silakan coba kembali');
        }
    }
}
