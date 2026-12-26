<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Exports\SemuaProgramKerjaExport;
use App\Helpers\Helpers;
use App\Http\Requests\ProgramKerja\SemuaProgramKerjaRequest;
use App\Services\ProgramKerja\ProgramKerjaService;

use App\Models\DataInstansi;
use App\Models\DataManajemen;
use App\Models\MasterKategoriProgramKerja;
use App\Models\ProgramKerjaData;

use Maatwebsite\Excel\Facades\Excel;
use PDF;

class SemuaProgramKerjaController extends Controller
{
    public Helpers $helpers;

    public function __construct(private readonly ProgramKerjaService $programKerjaService)
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        $data['instansi'] = DataInstansi::orderBy('nama_instansi')->get();
        $data['tahun'] = $this->helpers->generateTahun();

        return view('contents.programKerja.semuaProgramKerja.index', $data);
    }

    public function store(SemuaProgramKerjaRequest $request)
    {
        $instansiId = Auth::user()->user_type !== 'App\Models\Admin'
            ? Auth::user()->user->instansi_id
            : $request->get('instansiId');

        try {
            $this->programKerjaService->create([
                'instansiId' => $instansiId,
                'namaProgramKerja' => $request->get('namaProgramKerja'),
                'deskripsi' => $request->get('deskripsi'),
                'batasWaktu' => $request->get('batasWaktu'),
                'mulaiProgramKerja' => $request->get('mulaiProgramKerja'),
                'statusProgramKerja' => $request->get('statusProgramKerja'),
                'statusPengerjaan' => $request->get('statusPengerjaan'),
                'leaderProgramKerja' => $request->get('leaderProgramKerja'),
                'biayaProgramKerja' => $request->get('biayaProgramKerja'),
            ]);

            return $this->helpers->retunJson(200, 'Program Kerja baru berhasil ditambahkan');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Program Kerja baru gagal ditambahkan');
        }
    }

    public function show($id)
    {
        $programKerja = ProgramKerjaData::with(['totalBiaya', 'instansi', 'leader'])->find($id);

        if (! $programKerja) {
            return $this->helpers->retunJson(404, 'Data Program Kerja tidak ditemukan');
        }

        return $this->helpers->retunJson(200, 'Data Program Kerja ditemukan', [
            'namaInstansi' => $programKerja->instansi?->nama_instansi,
            'instansiId' => $programKerja->instansi_id,
            'namaProgramKerja' => $programKerja->nama_program_kerja,
            'deskripsi' => $programKerja->deskripsi,
            'batasWaktu' => $programKerja->batas_waktu,
            'mulaiProgramKerja' => $programKerja->mulai_program_kerja,
            'statusProgramKerja' => $programKerja->status_program_kerja,
            'statusPengerjaan' => $programKerja->status_pengerjaan,
            'totalBiaya' => $programKerja->totalBiaya?->total_biaya ?? 0,
            'leaderId' => $programKerja->leader_id,
            'leader' => $programKerja->leader?->nama_lengkap,
        ]);
    }

    public function edit($id)
    {
        $programKerja = ProgramKerjaData::with(['totalBiaya', 'instansi', 'leader'])->find($id);

        if (! $programKerja) {
            return $this->helpers->retunJson(404, 'Data Program Kerja tidak ditemukan');
        }

        return $this->helpers->retunJson(200, 'Data Program Kerja ditemukan', [
            'namaInstansi' => $programKerja->instansi?->nama_instansi,
            'instansiId' => $programKerja->instansi_id,
            'namaProgramKerja' => $programKerja->nama_program_kerja,
            'deskripsi' => $programKerja->deskripsi,
            'batasWaktu' => $programKerja->batasWaktuForm,
            'mulaiProgramKerja' => $programKerja->mulaiProgramKerjaForm,
            'statusProgramKerja' => $programKerja->status_program_kerja,
            'statusPengerjaan' => $programKerja->status_pengerjaan,
            'totalBiaya' => $programKerja->totalBiaya?->total_biaya ?? 0,
            'leaderId' => $programKerja->leader_id,
            'leader' => $programKerja->leader?->nama_lengkap,
            'kategoriId' => $programKerja->kategori_id,
        ]);
    }

    public function update(SemuaProgramKerjaRequest $request, $id)
    {
        $instansiId = Auth::user()->user_type !== 'App\Models\Admin'
            ? Auth::user()->user->instansi_id
            : $request->get('instansiId');

        try {
            $updated = $this->programKerjaService->update((int) $id, [
                'instansiId' => $instansiId,
                'namaProgramKerja' => $request->get('namaProgramKerja'),
                'deskripsi' => $request->get('deskripsi'),
                'batasWaktu' => $request->get('batasWaktu'),
                'mulaiProgramKerja' => $request->get('mulaiProgramKerja'),
                'statusProgramKerja' => $request->get('statusProgramKerja'),
                'statusPengerjaan' => $request->get('statusPengerjaan'),
                'leaderProgramKerja' => $request->get('leaderProgramKerja'),
                'biayaProgramKerja' => $request->get('biayaProgramKerja'),
            ]);

            return $updated
                ? $this->helpers->retunJson(200, 'Data Program Kerja berhasil diupdate')
                : $this->helpers->retunJson(400, 'Data Program Kerja gagal diupdate');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Data Program Kerja gagal diupdate');
        }
    }

    public function destroy($id)
    {
        try {
            $result = $this->programKerjaService->delete((int) $id);

            return $this->helpers->retunJson($result['ok'] ? 200 : 400, $result['message']);
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Data Program Kerja gagal dihapus');
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $result = $this->programKerjaService->updateStatus(
            (int) $id,
            (string) $request->input('statusPengerjaan', '')
        );

        return $this->helpers->retunJson($result['ok'] ? 200 : 400, $result['message']);
    }

    public function pilihanLeader(Request $request)
    {
        $dataManajemen = DataManajemen::checkInstansiManual()
            ->when($request->filled('instansiId'), fn ($q) => $q->where('instansi_id', $request->instansiId))
            ->when($request->filled('search'), fn ($q) => $q->where('nama_lengkap', 'like', '%' . $request->search . '%'))
            ->select('data_manajemen.id as id', 'data_manajemen.nama_lengkap as text')
            ->orderBy('nama_lengkap')
            ->get();

        return $this->helpers->retunJson(200, 'User Manajemen ditemukan', $dataManajemen);
    }

    public function listKategori(Request $request)
    {
        $listKategori = MasterKategoriProgramKerja::select('id', 'nama')
            ->where('nama', 'LIKE', '%' . $request->get('search') . '%')
            ->paginate(20, ['*'], 'page', $request->get('page'));

        return $this->helpers->retunJson(200, 'List Kategori ditemukan', $listKategori);
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new SemuaProgramKerjaExport($request), 'semua_program_kerja_' . date('Y-m-d_H-i-s') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $export = new SemuaProgramKerjaExport($request);
        $view = $export->view();

        $pdf = PDF::loadView($view->name(), $view->getData())->setPaper('a4', 'landscape');

        return $pdf->download('semua_program_kerja_' . date('Y-m-d_H-i-s') . '.pdf');
    }
}
