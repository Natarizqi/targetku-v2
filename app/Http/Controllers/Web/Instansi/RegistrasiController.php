<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\Http\Requests\Instansi\RegistrasiRequest;
use App\Libraries\FileStorageLibrary;
use App\Services\Instansi\DataInstansiService;

use App\Models\SistemParameter;
use App\Models\Term;

class RegistrasiController extends Controller
{
    public const PATH_SURAT = 'public/instansi/surat-pernyataan/data/';

    public const PATH_SURAT_TEMP = 'public/instansi/surat-pernyataan/data/temp/';

    public function __construct(
        private readonly DataInstansiService $instansiService,
        private readonly FileStorageLibrary $files
    ) {}

    public function index()
    {
        $globalLabel = (new SistemParameter)->settingDefault();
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
            return $this->jsonError($validator->errors()->first(), 422, $validator->errors());
        }

        $uploaded = $this->files->uploadTemp($request->file('data_upload_surat'), self::PATH_SURAT_TEMP);

        return $this->jsonSuccess('Surat pernyataan berhasil diunggah', ['filename' => $uploaded['filename']]);
    }

    public function delete(Request $request)
    {
        $this->files->deleteTemp(self::PATH_SURAT_TEMP, (string) $request->filename);

        return $this->jsonSuccess('File surat pernyataan dihapus');
    }

    public function verifikasi()
    {
        return view('contents.registrasi.verifikasi', [
            'globalLabel' => (new SistemParameter)->settingDefault(),
        ]);
    }

    public function store(RegistrasiRequest $request)
    {
        $committed = $this->files->commitTempFile(
            self::PATH_SURAT_TEMP,
            (string) $request->get('filename'),
            self::PATH_SURAT
        );

        if (! $committed) {
            return $this->jsonError('File surat pernyataan tidak ditemukan, silakan unggah ulang', 422, [
                'filename' => ['File surat pernyataan tidak ditemukan, silakan unggah ulang'],
            ]);
        }

        try {
            $payload = $request->validated();
            $payload['filename'] = $committed['filename'];

            $this->instansiService->registerPublic($payload);

            return $this->jsonSuccess('Registrasi instansi berhasil dikirim');
        } catch (\Throwable $th) {
            return $this->jsonError('Registrasi gagal diproses, silakan coba kembali');
        }
    }
}
