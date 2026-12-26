<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;
use App\Http\Requests\Instansi\DataKaryawanRequest;

use App\Models\Anggota;
use App\Models\DataInstansi;
use App\Models\MasterUnitKerja;

class DataKaryawanController extends Controller
{
    public Helpers $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index(Request $request)
    {
        $isAdmin = Auth::user()?->user_type === 'App\Models\Admin';
        $selectedInstansiId = $isAdmin
            ? ($request->filled('instansi_id') ? (int) $request->get('instansi_id') : null)
            : (int) (Auth::user()?->user?->instansi_id ?? Auth::user()?->user_id);

        $now = date('Y-m-d');
        $rows = Anggota::query()
            ->when($selectedInstansiId, fn ($q) => $q->where('instansi_id', $selectedInstansiId))
            ->kontribusiSemua($now)
            ->get(['id', 'status']);

        $total = $rows->count();
        $aktif = $rows->where('status', 'Y')->count();
        $bertugas = $rows->filter(fn ($a) => ((int) ($a->berjalan ?? 0) + (int) ($a->terlambat ?? 0)) > 0)->count();
        $belumBertugas = $rows->filter(fn ($a) => (int) ($a->totalPekerjaan ?? 0) === 0)->count();

        return view('contents.instansi.dataKaryawan.index', [
            'instansi' => DataInstansi::withoutGlobalScope('statusAktif')->orderBy('nama_instansi')->get(),
            'unitKerjas' => MasterUnitKerja::orderBy('nama')->get(['id', 'nama', 'instansi_id']),
            'selectedInstansiId' => $selectedInstansiId,
            'summary' => [
                'total' => $total,
                'aktif' => $aktif,
                'nonaktif' => $total - $aktif,
                'bertugas' => $bertugas,
                'belumBertugas' => $belumBertugas,
            ],
        ]);
    }

    public function store(DataKaryawanRequest $request)
    {
        $instansiId = Auth::user()->user_type !== 'App\Models\Admin'
            ? (Auth::user()->user?->instansi_id ?? Auth::user()->user_id)
            : $request->get('instansiId');

        $karyawan = DB::transaction(fn () => Anggota::create([
            'instansi_id' => $instansiId,
            'nama_anggota' => trim((string) $request->get('namaAnggota')),
            'jabatan_id' => $request->filled('jabatanId') ? (int) $request->get('jabatanId') : null,
            'unit_kerja_id' => $request->filled('unitKerjaId') ? (int) $request->get('unitKerjaId') : null,
            'no_hp' => $request->get('noHp') ?: null,
            'status' => $request->get('statusData', 'Y'),
        ]));

        return $karyawan
            ? $this->helpers->retunJson(200, 'Data Karyawan berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Data Karyawan gagal ditambahkan');
    }

    public function edit($id)
    {
        $karyawan = Anggota::with(['jabatan', 'unitKerja'])->find($id);

        if (! $karyawan) {
            return $this->helpers->retunJson(404, 'Data Karyawan tidak ditemukan');
        }

        return $this->helpers->retunJson(200, 'Data Karyawan ditemukan', [
            'id' => $karyawan->id,
            'instansiId' => $karyawan->instansi_id,
            'namaAnggota' => $karyawan->nama_anggota,
            'jabatanId' => $karyawan->jabatan_id,
            'jabatanNama' => $karyawan->jabatan?->nama ?? '',
            'unitKerjaId' => $karyawan->unit_kerja_id,
            'unitKerjaNama' => $karyawan->unitKerja?->nama ?? '',
            'noHp' => $karyawan->no_hp,
            'statusData' => $karyawan->status ?? 'Y',
        ]);
    }

    public function update(DataKaryawanRequest $request, $id)
    {
        $karyawan = Anggota::find($id);

        if (! $karyawan) {
            return $this->helpers->retunJson(404, 'Data Karyawan tidak ditemukan');
        }

        $instansiId = Auth::user()->user_type !== 'App\Models\Admin'
            ? (Auth::user()->user?->instansi_id ?? Auth::user()->user_id)
            : $request->get('instansiId');

        DB::transaction(fn () => $karyawan->update([
            'instansi_id' => $instansiId,
            'nama_anggota' => trim((string) $request->get('namaAnggota')),
            'jabatan_id' => $request->filled('jabatanId') ? (int) $request->get('jabatanId') : null,
            'unit_kerja_id' => $request->filled('unitKerjaId') ? (int) $request->get('unitKerjaId') : null,
            'no_hp' => $request->get('noHp') ?: null,
            'status' => $request->get('statusData', 'Y'),
        ]));

        return $this->helpers->retunJson(200, 'Data Karyawan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $karyawan = Anggota::withCount('pekerjaan')->find($id);

        if (! $karyawan) {
            return $this->helpers->retunJson(400, 'Data Karyawan tidak ditemukan');
        }

        if ((int) $karyawan->pekerjaan_count > 0) {
            return $this->helpers->retunJson(
                400,
                "Karyawan masih terhubung ke {$karyawan->pekerjaan_count} pekerjaan. Lepas dari pekerjaan terlebih dahulu atau ubah statusnya menjadi Tidak Aktif."
            );
        }

        DB::transaction(fn () => $karyawan->delete());

        return $this->helpers->retunJson(200, 'Data Karyawan berhasil dihapus');
    }
}
