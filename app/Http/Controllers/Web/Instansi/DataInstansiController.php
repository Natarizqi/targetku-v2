<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;

use App\Helpers\Helpers;
use App\Http\Requests\Instansi\AkunDataInstansiRequest;
use App\Http\Requests\Instansi\DataInstansiRequest;
use App\Libraries\FileStorageLibrary;
use App\Services\Instansi\DataInstansiService;

use App\Models\Anggota;
use App\Models\DataInstansi;
use App\Models\MasterSubscribe;

use Carbon\Carbon;

class DataInstansiController extends Controller
{
    public Helpers $helpers;

    public string $pathUploadSuratPernyataan = RegistrasiController::PATH_SURAT;

    public function __construct(private readonly DataInstansiService $service)
    {
        $this->helpers = Helpers::instance();

        $this->middleware(function ($request, $next) {
            if (! $this->isSuperAdmin()) {
                abort(403, 'Menu Data Instansi hanya dapat diakses oleh Super Admin.');
            }

            return $next($request);
        });
    }

    public function index()
    {
        return view('contents.instansi.dataInstansi.index', [
            'status' => $this->helpers->status(),
            'statusReg' => $this->helpers->statusRegistrasi(),
            'paketSubscribe' => MasterSubscribe::orderBy('id')->get(),
            'summary' => $this->service->getSummary(),
        ]);
    }

    public function store(DataInstansiRequest $request)
    {
        if (! $this->isSuperAdmin()) {
            return $this->helpers->retunJson(403, 'Hanya Super Admin yang dapat menambah data instansi baru');
        }

        try {
            $this->service->create($request->validated());

            return $this->helpers->retunJson(200, 'Data Instansi berhasil ditambahkan');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Data Instansi gagal ditambahkan');
        }
    }

    public function unduhSuratPernyataan($id)
    {
        $dataInstansi = DataInstansi::withoutGlobalScope('statusAktif')->find($id);

        if (! $dataInstansi?->surat_pernyataan) {
            abort(404, 'Surat pernyataan tidak ditemukan.');
        }

        $storage = FileStorageLibrary::instance();
        $directory = $storage->exists($this->pathUploadSuratPernyataan, $dataInstansi->surat_pernyataan)
            ? $this->pathUploadSuratPernyataan
            : RegistrasiController::LEGACY_PATH_SURAT;

        $extension = pathinfo($dataInstansi->surat_pernyataan, PATHINFO_EXTENSION);

        return $storage->download(
            $directory,
            $dataInstansi->surat_pernyataan,
            'Surat Pernyataan ' . $dataInstansi->nama_instansi . ($extension ? '.' . $extension : '')
        );
    }

    public function preview($id)
    {
        $dataInstansi = DataInstansi::withoutGlobalScope('statusAktif')
            ->with(['paketSubscribe', 'user'])
            ->withCount(['manajemen', 'programKerja'])
            ->find($id);

        if (! $dataInstansi) {
            return $this->helpers->retunJson(404, 'Data Instansi tidak ditemukan');
        }

        $expiredDate = $dataInstansi->expired_date ? Carbon::parse($dataInstansi->expired_date) : null;
        $isExpired = $expiredDate ? $expiredDate->endOfDay()->isPast() : false;
        $statusReg = $dataInstansi->status_reg ?? 'Setuju';

        $statusBadge = $dataInstansi->status === 'Y'
            ? '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success">Aktif</span>'
            : '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-destructive">Tidak Aktif</span>';

        $statusRegBadge = match ($statusReg) {
            'Menunggu' => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-warning">Menunggu Verifikasi</span>',
            'Ditolak' => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-destructive">Ditolak</span>',
            default => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary">Disetujui</span>',
        };

        $karyawanCount = Anggota::where('instansi_id', $dataInstansi->id)->count();

        return $this->helpers->retunJson(200, 'Data Instansi ditemukan', [
            'id' => $dataInstansi->id,
            'namaInstansi' => $dataInstansi->nama_instansi,
            'kodeInstansi' => $dataInstansi->kode_instansi ?: '-',
            'alamat' => $dataInstansi->alamat ?: '-',
            'email' => $dataInstansi->email ?: '-',
            'telepon' => $dataInstansi->telepon ?: '-',
            'statusBadge' => $statusBadge,
            'statusReg' => $statusReg,
            'statusRegBadge' => $statusRegBadge,
            'paketNama' => $dataInstansi->paketSubscribe?->nama_paket,
            'expiredLabel' => $expiredDate ? $expiredDate->translatedFormat('d M Y') : null,
            'isExpired' => $isExpired,
            'manajemenCount' => (int) ($dataInstansi->manajemen_count ?? 0),
            'programKerjaCount' => (int) ($dataInstansi->program_kerja_count ?? 0),
            'karyawanCount' => $karyawanCount,
            'base64Logo' => $dataInstansi->gambar_base64_ava,
            'suratDownloadUrl' => $dataInstansi->surat_pernyataan
                ? route('data-instansi.unduh-surat', $dataInstansi->id)
                : null,
            'user' => $dataInstansi->user ? [
                'username' => $dataInstansi->user->username,
                'email' => $dataInstansi->user->email,
                'is_aktif' => $dataInstansi->user->is_aktif,
            ] : null,
        ]);
    }

    public function edit($id)
    {
        $dataInstansi = DataInstansi::withoutGlobalScope('statusAktif')
            ->with(['paketSubscribe', 'user'])
            ->find($id);

        if (! $dataInstansi) {
            return $this->helpers->retunJson(404, 'Data Instansi tidak ditemukan');
        }

        $payload = $dataInstansi->toArray();
        $payload['expired_label'] = $dataInstansi->expired_date
            ? Carbon::parse($dataInstansi->expired_date)->translatedFormat('d M Y')
            : null;
        $payload['surat_download_url'] = $dataInstansi->surat_pernyataan
            ? route('data-instansi.unduh-surat', $dataInstansi->id)
            : null;

        return $this->helpers->retunJson(200, 'Data Instansi ditemukan', $payload);
    }

    public function update(DataInstansiRequest $request, $id)
    {
        try {
            if ($request->filled('statusReg')) {
                if (! $this->isSuperAdmin()) {
                    return $this->helpers->retunJson(403, 'Hanya Super Admin yang dapat memverifikasi registrasi instansi');
                }

                $ok = $this->service->updateStatusRegistrasi(
                    (int) $id,
                    (string) $request->statusReg,
                    $request->paketId ? (int) $request->paketId : null,
                    $request->kodeInstansi ? (string) $request->kodeInstansi : null
                );

                $msg = $request->statusReg === 'Setuju'
                    ? 'Registrasi instansi disetujui dan akun telah diaktifkan'
                    : 'Status registrasi instansi diperbarui menjadi ' . $request->statusReg;

                return $ok
                    ? $this->helpers->retunJson(200, $msg)
                    : $this->helpers->retunJson(400, 'Status registrasi gagal diperbarui');
            }

            if ($request->mulaiMasaSubscribe || $request->has('selectUpdateSubscribe')) {
                if (! $this->isSuperAdmin()) {
                    return $this->helpers->retunJson(403, 'Hanya Super Admin yang dapat mengubah paket subscribe');
                }

                $paketId = (int) ($request->paketId ?? $request->selectUpdateSubscribe);
                $mode = (string) $request->get('subscribeMode', 'extend');
                $catatan = $request->get('catatan');
                $newExpiry = $this->service->updateSubscribe((int) $id, $paketId, $mode, $catatan ? (string) $catatan : null);

                return $newExpiry
                    ? $this->helpers->retunJson(200, 'Paket subscribe aktif s/d ' . $newExpiry->translatedFormat('d M Y'), [
                        'expired_date' => $newExpiry->toDateString(),
                        'expired_label' => $newExpiry->translatedFormat('d M Y'),
                    ])
                    : $this->helpers->retunJson(400, 'Paket subscribe gagal diperbarui');
            }

            $ok = $this->service->update((int) $id, $request->validated());

            return $ok
                ? $this->helpers->retunJson(200, 'Data Instansi berhasil diperbarui')
                : $this->helpers->retunJson(400, 'Data Instansi gagal diperbarui');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Terjadi kesalahan saat memperbarui data instansi');
        }
    }

    public function destroy($id)
    {
        if (! $this->isSuperAdmin()) {
            return $this->helpers->retunJson(403, 'Hanya Super Admin yang dapat menghapus data instansi');
        }

        try {
            $ok = $this->service->destroy((int) $id);

            return $ok
                ? $this->helpers->retunJson(200, 'Data Instansi berhasil dihapus')
                : $this->helpers->retunJson(400, 'Data Instansi tidak ditemukan');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Data Instansi gagal dihapus');
        }
    }

    public function editAkunUser($id)
    {
        $dataInstansi = DataInstansi::withoutGlobalScope('statusAktif')
            ->with('paketSubscribe')
            ->find($id);

        if (! $dataInstansi) {
            return $this->helpers->retunJson(404, 'Data Instansi tidak ditemukan');
        }

        $user = $dataInstansi->user()->first();
        $expiredLabel = $dataInstansi->expired_date
            ? Carbon::parse($dataInstansi->expired_date)->translatedFormat('d M Y')
            : null;

        return $this->helpers->retunJson(200, 'Akun User Data Instansi ditemukan', [
            'datainstansi' => [
                'id' => $dataInstansi->id,
                'nama_instansi' => $dataInstansi->nama_instansi,
                'kode_instansi' => $dataInstansi->kode_instansi,
                'subscribe_id' => $dataInstansi->subscribe_id,
                'paket_nama' => $dataInstansi->paketSubscribe?->nama_paket,
                'expired_label' => $expiredLabel,
            ],
            'user' => $user ? [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'is_aktif' => $user->is_aktif,
            ] : null,
            'statusReg' => collect($this->helpers->statusRegistrasi())->where('value', $dataInstansi->status_reg)->first(),
        ]);
    }

    public function updateAkunUser(AkunDataInstansiRequest $request, $id)
    {
        $instansi = DataInstansi::withoutGlobalScope('statusAktif')->find($id);

        if (! $instansi) {
            return $this->helpers->retunJson(404, 'Data Instansi tidak ditemukan');
        }

        try {
            $ok = $this->service->updateAkunUser(
                (int) $id,
                (string) $request->username,
                $request->password ?: null
            );

            return $ok
                ? $this->helpers->retunJson(200, 'Akun user instansi berhasil diperbarui')
                : $this->helpers->retunJson(400, 'Akun user instansi gagal diperbarui');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Akun user instansi gagal diperbarui');
        }
    }

    public function updatePrefixManajemen($id, $prefix = null): void
    {
        $this->service->updatePrefixManajemen((int) $id, $prefix);
    }

    public function riwayatSubscribe($id)
    {
        $instansi = DataInstansi::withoutGlobalScope('statusAktif')->find($id);

        if (! $instansi) {
            return $this->helpers->retunJson(404, 'Data Instansi tidak ditemukan');
        }

        return $this->helpers->retunJson(200, 'Riwayat subscribe ditemukan', [
            'logs' => $this->service->getSubscribeLogs((int) $id),
        ]);
    }
}
