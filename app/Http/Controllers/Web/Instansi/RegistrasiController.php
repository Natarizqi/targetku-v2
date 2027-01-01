<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

use App\Http\Requests\Instansi\RegistrasiRequest;
use App\Libraries\FileStorageLibrary;
use App\Services\Auth\LocalCaptchaService;
use App\Services\Instansi\DataInstansiService;

use App\Models\SistemParameter;
use App\Models\Term;

class RegistrasiController extends Controller
{
    public const PATH_SURAT = 'private/instansi/surat-pernyataan/data/';

    public const PATH_SURAT_TEMP = 'private/instansi/surat-pernyataan/data/temp/';

    public const LEGACY_PATH_SURAT = 'public/instansi/surat-pernyataan/data/';

    public const CAPTCHA_SCOPE = 'registrasi';

    private const SESSION_UPLOAD_KEY = 'registrasi.uploaded_surat';

    private const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];

    public function __construct(
        private readonly DataInstansiService $instansiService,
        private readonly FileStorageLibrary $files,
        private readonly LocalCaptchaService $localCaptcha
    ) {}

    public function index(Request $request)
    {
        $globalLabel = (new SistemParameter)->settingDefault();
        $kebijakanPrivasi = Term::where('slug', 'kebijakan-privasi-platform')->first();
        $syaratKetentuan = Term::where('slug', 'syarat-dan-ketentuan-pengguna')->first();
        $pesanNonAktif = SistemParameter::where('nama_parameter', 'pesan_user_nonaktif')->first();
        $useLocalCaptcha = $this->localCaptcha->shouldUseLocalCaptcha();

        return view('contents.instansi.registrasi.index', [
            'globalLabel' => $globalLabel,
            'kebijakanPrivasi' => $kebijakanPrivasi,
            'syaratKetentuan' => $syaratKetentuan,
            'useLocalCaptcha' => $useLocalCaptcha,
            'captchaImage' => $useLocalCaptcha ? $this->localCaptcha->generateDataUri($request, self::CAPTCHA_SCOPE) : null,
            'pesan_user' => $pesanNonAktif
                ? $pesanNonAktif->isi
                : 'Silahkan mendaftar Pelatihan "IMPLEMENTASI SISTEM PROJECT MANAJEMEN SISTEM". Informasi Pendaftaran, Hubungi Mirza Hariadi (0812-1517-7755) / Erma Elliana (0823-0017-0363)',
        ]);
    }

    public function captcha(Request $request): JsonResponse
    {
        return response()
            ->json(['image' => $this->localCaptcha->generateDataUri($request, self::CAPTCHA_SCOPE)])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'data_upload_surat' => [
                'required',
                'file',
                'max:5120',
                'extensions:pdf,doc,docx,jpg,jpeg,png',
                'mimes:pdf,doc,docx,jpg,jpeg,png',
                'mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,image/jpeg,image/png',
            ],
        ], [
            'data_upload_surat.required' => 'Pilih file surat pernyataan terlebih dahulu',
            'data_upload_surat.extensions' => 'Ekstensi file harus PDF, DOC, DOCX, JPG, atau PNG',
            'data_upload_surat.mimes' => 'Format file harus PDF, DOC, DOCX, JPG, atau PNG',
            'data_upload_surat.mimetypes' => 'Konten file tidak sesuai dengan format dokumen/gambar yang diizinkan',
            'data_upload_surat.max' => 'Ukuran file maksimal 5 MB',
        ]);

        if ($validator->fails()) {
            return $this->jsonError($validator->errors()->first(), 422, $validator->errors());
        }

        $file = $request->file('data_upload_surat');
        $guessedExt = strtolower((string) ($file->guessExtension() ?: ''));
        $clientExt = strtolower((string) $file->getClientOriginalExtension());
        $ext = in_array($guessedExt, self::ALLOWED_EXTENSIONS, true)
            ? $guessedExt
            : (in_array($clientExt, self::ALLOWED_EXTENSIONS, true) ? $clientExt : 'pdf');

        // Clean up any previous unsubmitted temp upload belonging to this session
        $previousTemp = (string) $request->session()->get(self::SESSION_UPLOAD_KEY, '');

        if ($previousTemp !== '') {
            $this->files->deleteTemp(self::PATH_SURAT_TEMP, $previousTemp);
        }

        $safeFilename = 'surat-' . Str::uuid() . '.' . $ext;
        $file->storeAs(trim(self::PATH_SURAT_TEMP, '/'), $safeFilename);
        $request->session()->put(self::SESSION_UPLOAD_KEY, $safeFilename);

        return $this->jsonSuccess('Surat pernyataan berhasil diunggah', ['filename' => $safeFilename]);
    }

    public function delete(Request $request)
    {
        $sessionFilename = (string) $request->session()->get(self::SESSION_UPLOAD_KEY, '');
        $requestedFilename = $this->files->sanitizeFilename((string) $request->input('filename'));

        if ($sessionFilename === '' || $requestedFilename === '' || ! hash_equals($sessionFilename, $requestedFilename)) {
            Log::warning('Unauthorized registration temp file deletion attempt', [
                'ip' => $request->ip(),
                'requested' => $requestedFilename,
            ]);

            return $this->jsonError('File surat pernyataan tidak valid untuk sesi ini', 403);
        }

        $this->files->deleteTemp(self::PATH_SURAT_TEMP, $sessionFilename);
        $request->session()->forget(self::SESSION_UPLOAD_KEY);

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
        if (
            $this->localCaptcha->shouldUseLocalCaptcha()
            && ! $this->localCaptcha->verify($request, (string) $request->input('captcha_code', ''), self::CAPTCHA_SCOPE)
        ) {
            Log::warning('Public registration CAPTCHA verification failed', [
                'ip' => $request->ip(),
                'username' => (string) $request->input('username_regis', ''),
            ]);

            return $this->jsonError('Kode keamanan tidak sesuai atau sudah kedaluwarsa.', 422, [
                'captcha_code' => ['Kode keamanan tidak sesuai atau sudah kedaluwarsa.'],
            ]);
        }

        $sessionFilename = (string) $request->session()->get(self::SESSION_UPLOAD_KEY, '');
        $requestedFilename = $this->files->sanitizeFilename((string) $request->input('filename'));

        if ($sessionFilename === '' || $requestedFilename === '' || ! hash_equals($sessionFilename, $requestedFilename)) {
            Log::warning('Public registration file ownership mismatch', [
                'ip' => $request->ip(),
                'requested' => $requestedFilename,
            ]);

            return $this->jsonError('File surat pernyataan tidak valid atau sesi unggahan berakhir, silakan unggah ulang', 422, [
                'filename' => ['File surat pernyataan tidak valid, silakan unggah ulang'],
            ]);
        }

        if (! $this->files->exists(self::PATH_SURAT_TEMP, $sessionFilename)) {
            $request->session()->forget(self::SESSION_UPLOAD_KEY);

            return $this->jsonError('File surat pernyataan tidak ditemukan, silakan unggah ulang', 422, [
                'filename' => ['File surat pernyataan tidak ditemukan, silakan unggah ulang'],
            ]);
        }

        $committed = $this->files->commitTempFile(
            self::PATH_SURAT_TEMP,
            $sessionFilename,
            self::PATH_SURAT
        );

        if (! $committed) {
            return $this->jsonError('File surat pernyataan tidak ditemukan, silakan unggah ulang', 422, [
                'filename' => ['File surat pernyataan tidak ditemukan, silakan unggah ulang'],
            ]);
        }

        $request->session()->forget(self::SESSION_UPLOAD_KEY);

        try {
            $payload = $request->validated();
            $payload['filename'] = $committed['filename'];

            $instansi = $this->instansiService->registerPublic($payload);

            Log::info('Public instansi registration submitted', [
                'instansi_id' => $instansi->id,
                'username' => $payload['username_regis'],
                'ip' => $request->ip(),
            ]);

            return $this->jsonSuccess('Registrasi instansi berhasil dikirim');
        } catch (\Throwable $th) {
            $this->files->deletePermanent(self::PATH_SURAT, $committed['filename']);
            Log::error('Public instansi registration failed: ' . $th->getMessage());

            return $this->jsonError('Registrasi gagal diproses, silakan coba kembali');
        }
    }
}
