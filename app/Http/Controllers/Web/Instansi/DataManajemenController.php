<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Helpers\Helpers;
use App\Http\Requests\Instansi\AkunDataManajemenRequest;
use App\Http\Requests\Instansi\DataManajemenRequest;
use App\Imports\DataManajemenImport;
use App\Libraries\FileStorageLibrary;
use App\Services\Instansi\DataManajemenService;

use App\Models\DataInstansi;
use App\Models\DataManajemen;
use App\Models\MasterUnitKerja;

use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class DataManajemenController extends Controller
{
    public Helpers $helpers;

    public string $pathImportDataManajemenTemp = 'public/dataSedih/data/temp/';

    public function __construct(private readonly DataManajemenService $service)
    {
        $this->helpers = Helpers::instance();
    }

    public function index(Request $request)
    {
        $selectedInstansiId = $this->resolveInstansiId($request, 'instansi_id', nullable: true);

        return view('contents.instansi.dataManajemen.index', [
            'instansiManajemen' => DataInstansi::withoutGlobalScope('statusAktif')->orderBy('nama_instansi')->get(),
            'unitKerjas' => MasterUnitKerja::orderBy('nama')->get(['id', 'nama', 'instansi_id']),
            'selectedInstansiId' => $selectedInstansiId,
            'summary' => $this->service->getSummary($selectedInstansiId),
        ]);
    }

    public function store(DataManajemenRequest $request)
    {
        $instansiId = (int) $this->resolveInstansiId($request, 'instansiId');

        try {
            $result = $this->service->create($request->validated(), $instansiId);

            return $this->helpers->retunJson($result['ok'] ? 200 : 400, $result['message']);
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Data Manajemen SDM gagal ditambahkan');
        }
    }

    public function preview($id)
    {
        $manajemen = DataManajemen::with(['instansiManajemen.paketSubscribe', 'jabatanPegawai', 'unitKerja', 'user'])
            ->find($id);

        if (! $manajemen) {
            return $this->helpers->retunJson(404, 'Data Manajemen SDM tidak ditemukan');
        }

        $instansi = $manajemen->instansiManajemen;

        return $this->helpers->retunJson(200, 'Data Manajemen ditemukan', [
            'id' => $manajemen->id,
            'noreg' => $manajemen->noreg,
            'namaLengkap' => $manajemen->nama_gelar,
            'kelamin' => $manajemen->kelamin === 'P' ? 'Perempuan' : 'Laki-laki',
            'no_hp' => $manajemen->no_hp,
            'status' => $manajemen->status_badge,
            'statusCode' => $manajemen->status,
            'jabatanNama' => $manajemen->jabatan_display,
            'unitKerjaNama' => $manajemen->unitKerja?->nama ?? '-',
            'instansiNama' => $instansi?->nama_instansi ?? '-',
            'paketNama' => $instansi?->paketSubscribe?->nama_paket,
            'expiredLabel' => $instansi?->expired_date
                ? Carbon::parse($instansi->expired_date)->translatedFormat('d M Y')
                : null,
            'base64Foto' => $manajemen->foto_base64,
            'user' => $manajemen->user ? [
                'username' => $manajemen->user->username,
                'email' => $manajemen->user->email,
            ] : null,
        ]);
    }

    public function edit($id)
    {
        $manajemen = DataManajemen::with(['user', 'jabatanPegawai', 'unitKerja'])->find($id);

        if (! $manajemen) {
            return $this->helpers->retunJson(404, 'Data Manajemen SDM tidak ditemukan');
        }

        $payload = $manajemen->toArray();
        $payload['base64Foto'] = $manajemen->foto_base64;
        $payload['jabatanNama'] = $manajemen->jabatan_display;
        $payload['unitKerjaNama'] = $manajemen->unitKerja?->nama ?? '-';

        return $this->helpers->retunJson(200, 'Data Manajemen ditemukan', $payload);
    }

    public function update(DataManajemenRequest $request, $id)
    {
        $instansiId = (int) $this->resolveInstansiId($request, 'instansiId');

        try {
            $result = $this->service->update((int) $id, $request->validated(), $instansiId);

            return $this->helpers->retunJson($result['ok'] ? 200 : 400, $result['message']);
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Data Manajemen SDM gagal diperbarui');
        }
    }

    public function destroy($id)
    {
        try {
            $ok = $this->service->destroy((int) $id);

            return $ok
                ? $this->helpers->retunJson(200, 'Data Manajemen SDM berhasil dihapus')
                : $this->helpers->retunJson(400, 'Data Manajemen SDM tidak ditemukan');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Data Manajemen SDM gagal dihapus');
        }
    }

    public function editAkunUser($id)
    {
        $manajemen = DataManajemen::with(['instansiManajemen.paketSubscribe', 'jabatanPegawai', 'unitKerja', 'user'])
            ->find($id);

        if (! $manajemen) {
            return $this->helpers->retunJson(404, 'Data Manajemen SDM tidak ditemukan');
        }

        $instansi = $manajemen->instansiManajemen;
        $expiredLabel = $instansi?->expired_date
            ? Carbon::parse($instansi->expired_date)->translatedFormat('d M Y')
            : null;

        return $this->helpers->retunJson(200, 'Akun User SDM ditemukan', [
            'manajemen' => [
                'id' => $manajemen->id,
                'nama_lengkap' => $manajemen->nama_gelar,
                'noreg' => $manajemen->noreg,
                'jabatan' => $manajemen->jabatan_display,
                'unit_kerja' => $manajemen->unitKerja?->nama ?? '-',
                'instansi_nama' => $instansi?->nama_instansi ?? '-',
                'paket_nama' => $instansi?->paketSubscribe?->nama_paket,
                'expired_label' => $expiredLabel,
            ],
            'user' => $manajemen->user ? [
                'id' => $manajemen->user->id,
                'username' => $manajemen->user->username,
                'email' => $manajemen->user->email,
                'is_aktif' => $manajemen->user->is_aktif,
            ] : null,
        ]);
    }

    public function updateAkunUser(AkunDataManajemenRequest $request, $id)
    {
        $manajemen = DataManajemen::find($id);

        if (! $manajemen) {
            return $this->helpers->retunJson(404, 'Data Manajemen SDM tidak ditemukan');
        }

        try {
            $ok = $this->service->updateAkunUser(
                (int) $id,
                (string) $request->username,
                $request->password ?: null
            );

            return $ok
                ? $this->helpers->retunJson(200, 'Akun login SDM berhasil diperbarui')
                : $this->helpers->retunJson(400, 'Akun login SDM gagal diperbarui');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Akun login SDM gagal diperbarui');
        }
    }

    public function resetAkun(Request $request)
    {
        $manajemen = $this->service->resetAkun((int) $request->id);

        return $manajemen
            ? $this->helpers->retunJson(200, 'Password akun berhasil direset ke 12345678', $manajemen)
            : $this->helpers->retunJson(404, 'Data SDM tidak ditemukan');
    }

    public function import(Request $request)
    {
        if (! $request->filled('instansi_id')) {
            if (Auth::user()->user_type === 'App\Models\Admin') {
                return $this->helpers->retunJson(422, 'Pilih instansi tujuan terlebih dahulu', [
                    'instansi_id' => ['Instansi tujuan wajib dipilih'],
                ]);
            }
            $instansiId = (int) Auth::user()->user_id;
        } else {
            $instansiId = (int) $request->instansi_id;
        }

        if (! $request->hasFile('data_manajemen_import')) {
            return $this->helpers->retunJson(422, 'File Excel belum dipilih', [
                'data_manajemen_import' => ['File Excel wajib diunggah'],
            ]);
        }

        session(['instansi_id_temp' => $instansiId]);

        $jumlahPeserta = DataManajemen::where('instansi_id', $instansiId)->count();

        if ($jumlahPeserta >= DataManajemenService::MAX_QUOTA_PER_INSTANSI) {
            return $this->helpers->retunJson(400, 'Kuota instansi sudah mencapai batas maksimal 50 SDM');
        }

        $fileOriginal = $request->file('data_manajemen_import');
        $originalName = $fileOriginal->getClientOriginalName();
        $uploaded = FileStorageLibrary::instance()->uploadTemp($fileOriginal, $this->pathImportDataManajemenTemp);

        $import = new DataManajemenImport;
        Excel::import($import, $fileOriginal);
        $getRowCount = $import->getRowCount();

        FileStorageLibrary::instance()->deleteTemp($this->pathImportDataManajemenTemp, $uploaded['filename']);

        if ($getRowCount <= 0) {
            return $this->helpers->retunJson(400, 'Tidak ada data yang terimpor, periksa kembali isi file Excel Anda');
        }

        $userBaru = [];

        for ($i = 1; $i <= $getRowCount; $i++) {
            $userBaru['id'][] = session('new_user_' . $i);
        }

        $data = [
            'filename' => $originalName,
            'import' => $import,
            'id_user_baru' => $userBaru,
        ];

        $jumlahSetelah = DataManajemen::where('instansi_id', $instansiId)->count();
        $msg = $jumlahSetelah >= DataManajemenService::MAX_QUOTA_PER_INSTANSI
            ? 'Impor berhasil, kuota instansi kini telah mencapai 50 SDM'
            : 'Impor Data Manajemen SDM berhasil';

        return $this->helpers->retunJson(200, $msg, $data);
    }
}
