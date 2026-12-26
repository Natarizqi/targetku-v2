<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;
use App\Http\Requests\Instansi\MasterJabatanPegawaiRequest;

use App\Models\DataInstansi;
use App\Models\MasterJabatan;

class MasterJabatanPegawaiController extends Controller
{
    public Helpers $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        return view('contents.instansi.master.jabatan.index', [
            'instansi' => DataInstansi::withoutGlobalScope('statusAktif')->orderBy('nama_instansi')->get(),
        ]);
    }

    public function store(MasterJabatanPegawaiRequest $request)
    {
        $instansiId = Auth::user()->user_type !== 'App\Models\Admin'
            ? Auth::user()->user->instansi_id
            : $request->get('instansiId');

        $saveData = DB::transaction(fn () => MasterJabatan::create([
            'instansi_id' => $instansiId,
            'status' => $request->get('statusData'),
            'nama' => $request->get('namaJabatan'),
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Jabatan Pegawai berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Jabatan Pegawai gagal ditambahkan');
    }

    public function show($id)
    {
        $jabatan = MasterJabatan::withoutGlobalScope('cekStatus')->find($id);

        if (! $jabatan) {
            return $this->helpers->retunJson(404, 'Jabatan Pegawai tidak ditemukan');
        }

        return $this->helpers->retunJson(200, 'Jabatan Pegawai ditemukan', [
            'namaJabatan' => $jabatan->nama,
            'statusData' => $jabatan->status,
            'instansiId' => $jabatan->instansi_id,
        ]);
    }

    public function edit($id)
    {
        return $this->show($id);
    }

    public function update(MasterJabatanPegawaiRequest $request, $id)
    {
        $instansiId = Auth::user()->user_type !== 'App\Models\Admin'
            ? Auth::user()->user->instansi_id
            : $request->get('instansiId');

        $jabatan = MasterJabatan::withoutGlobalScope('cekStatus')->find($id);

        if (! $jabatan) {
            return $this->helpers->retunJson(404, 'Jabatan Pegawai tidak ditemukan');
        }

        DB::transaction(fn () => $jabatan->update([
            'instansi_id' => $instansiId,
            'status' => $request->get('statusData'),
            'nama' => $request->get('namaJabatan'),
        ]));

        return $this->helpers->retunJson(200, 'Jabatan Pegawai berhasil diperbarui');
    }

    public function destroy($id)
    {
        $jabatan = MasterJabatan::withoutGlobalScope('cekStatus')->find($id);

        if (! $jabatan) {
            return $this->helpers->retunJson(400, 'Jabatan Pegawai tidak ditemukan');
        }

        DB::transaction(fn () => $jabatan->delete());

        return $this->helpers->retunJson(200, 'Jabatan Pegawai berhasil dihapus');
    }

    public function listJabatan(Request $request)
    {
        $instansiId = $request->get('instansiId');
        $search = (string) $request->get('search', '');

        $listJabatan = MasterJabatan::select('id', 'nama', 'instansi_id')
            ->when($instansiId, fn ($q) => $q->where('instansi_id', $instansiId))
            ->when($search !== '', fn ($q) => $q->where('nama', 'LIKE', '%' . $search . '%'))
            ->orderBy('nama')
            ->paginate(200, ['*'], 'page', (int) $request->get('page', 1));

        return $this->helpers->retunJson(200, 'List Jabatan Pegawai ditemukan', $listJabatan);
    }
}
