<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Helpers\Helpers;
use App\Http\Controllers\Controller;
use App\Http\Requests\Instansi\DataManajemenRequest;
use App\Imports\DataManajemenImport;
use App\Models\DataInstansi;
use App\Models\DataManajemen;
use App\Models\MasterSubscribeManajemen;
use App\Models\MasterUnitKerja;
use App\Services\Instansi\DataManajemenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class DataManajemenController extends Controller
{
    public Helpers $helpers;

    public string $pathImportDataManajemenTemp = 'public/dataSedih/data/temp/';

    public function __construct(private readonly DataManajemenService $service)
    {
        $this->helpers = new Helpers;
    }

    public function index(Request $request)
    {
        $isAdmin = Auth::user()?->user_type === 'App\Models\Admin';
        $selectedInstansiId = $isAdmin
            ? ($request->filled('instansi_id') ? (int) $request->get('instansi_id') : null)
            : (int) (Auth::user()?->user?->instansi_id ?? Auth::user()?->user_id);

        return view('contents.instansi.dataManajemen.index', [
            'instansiManajemen' => DataInstansi::withoutGlobalScope('statusAktif')->orderBy('nama_instansi')->get(),
            'paketSubscribe' => MasterSubscribeManajemen::orderBy('id')->get(),
            'unitKerjas' => MasterUnitKerja::orderBy('nama')->get(['id', 'nama', 'instansi_id']),
            'selectedInstansiId' => $selectedInstansiId,
            'summary' => $this->service->getSummary($selectedInstansiId),
        ]);
    }

    public function store(DataManajemenRequest $request)
    {
        $instansiId = Auth::user()->user_type === 'App\Models\DataInstansi'
            ? (int) Auth::user()->user->id
            : (int) $request->instansiId;

        try {
            $result = $this->service->create($request->validated(), $instansiId);

            return $this->helpers->retunJson($result['ok'] ? 200 : 400, $result['message']);
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Data Manajemen SDM gagal ditambahkan');
        }
    }

    public function preview($id)
    {
        $manajemen = DataManajemen::with(['instansiManajemen', 'jabatanPegawai', 'unitKerja', 'paketSubscribe', 'user'])
            ->find($id);

        if (! $manajemen) {
            return $this->helpers->retunJson(404, 'Data Manajemen SDM tidak ditemukan');
        }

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
            'instansiNama' => $manajemen->instansiManajemen?->nama_instansi ?? '-',
            'paketNama' => $manajemen->paketSubscribe?->nama_paket,
            'expiredLabel' => $manajemen->expired_date
                ? \Carbon\Carbon::parse($manajemen->expired_date)->translatedFormat('d M Y')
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
        $instansiId = Auth::user()->user_type === 'App\Models\DataInstansi'
            ? (int) Auth::user()->user->id
            : (int) $request->instansiId;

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
        $filename = Str::random(15) . '-' . $originalName;
        $fileOriginal->storeAs($this->pathImportDataManajemenTemp, $filename);
        $urlFile = $this->pathImportDataManajemenTemp . $filename;

        $import = new DataManajemenImport;
        Excel::import($import, $fileOriginal);
        $getRowCount = $import->getRowCount();

        if (Storage::exists($urlFile)) {
            Storage::delete($urlFile);
        }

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

    public function updateSubscribe(Request $request, $id)
    {
        $paketId = (int) $request->selectUpdateSubscribe;
        if (! $paketId) {
            return $this->helpers->retunJson(422, 'Paket subscribe wajib dipilih', [
                'selectUpdateSubscribe' => ['Paket subscribe wajib dipilih'],
            ]);
        }

        try {
            $ok = $this->service->updateSubscribe((int) $id, $paketId);

            return $ok
                ? $this->helpers->retunJson(200, 'Paket subscribe SDM berhasil diperbarui')
                : $this->helpers->retunJson(400, 'Paket subscribe SDM gagal diperbarui');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Paket subscribe SDM gagal diperbarui');
        }
    }
}
