<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\ProgramKerja\SemuaProgramKerjaRequest;
use App\Exports\SemuaProgramKerjaExport;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaData;
use App\Models\DataInstansi;
use App\Models\DataManajemen;
use App\Models\MasterKategoriProgramKerja;

class SemuaProgramKerjaController extends Controller
{
    public $helpers;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['instansi'] = DataInstansi::get();

        return view('contents.programKerja.semuaProgramKerja.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SemuaProgramKerjaRequest $request)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        try {
            DB::beginTransaction();

            // Save Data
            $saveData = ProgramKerjaData::create([
                'instansi_id' => $instansiId,
                'nama_program_kerja' => $request->get('namaProgramKerja'),
                'deskripsi' => $request->get('deskripsi'),
                'batas_waktu' => $request->get('batasWaktu'),
                'mulai_program_kerja' => $request->get('mulaiProgramKerja'),
                'status_program_kerja' => $request->get('statusProgramKerja'),
                'status_pengerjaan' => $request->get('statusPengerjaan'),
                'leader_id' => $request->get('leaderProgramKerja'),
            ]);

            // Simpan Biaya Project
            $saveData->totalBiaya()->create([
                'total_biaya' => $request->get('biayaProgramKerja')
            ]);

            DB::commit();

            $saveData ?
                $response = $this->helpers->retunJson(200, 'Program Kerja Baru Berhasil ditambahkan') :
                $response = $this->helpers->retunJson(400, 'Program Kerja Baru Gagal ditambahkan');

            return $response;
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Program Kerja Baru Gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $programKerja = ProgramKerjaData::where('id', $id)->with(['totalBiaya', 'instansi', 'leader'])->first();

        if ($programKerja == null) {
            return $this->helpers->retunJson(404, 'Data Program Kerja tidak ditemukan');
        }

        $programKerjaData = [
            'namaInstansi' => $programKerja->instansi->nama_instansi,
            'instansiId' => $programKerja->instansi_id,
            'namaProgramKerja' => $programKerja->nama_program_kerja,
            'deskripsi' => $programKerja->deskripsi,
            'batasWaktu' => $programKerja->batas_waktu,
            'mulaiProgramKerja' => $programKerja->mulai_program_kerja,
            'statusProgramKerja' => $programKerja->status_program_kerja,
            'statusPengerjaan' => $programKerja->status_pengerjaan,
            'totalBiaya' => $programKerja->totalBiaya->total_biaya,
            'leaderId' => $programKerja->leader_id,
            'leader' => $programKerja->leader->nama_lengkap,
        ];

        return $this->helpers->retunJson(200, 'Data Program Kerja ditemukan', $programKerjaData);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $programKerja = ProgramKerjaData::where('id', $id)->with(['totalBiaya', 'instansi', 'leader'])->first();

        if ($programKerja == null) {
            return $this->helpers->retunJson(404, 'Data Program Kerja tidak ditemukan');
        }

        $programKerjaData = [
            'namaInstansi' => $programKerja->instansi->nama_instansi,
            'instansiId' => $programKerja->instansi_id,
            'namaProgramKerja' => $programKerja->nama_program_kerja,
            'deskripsi' => $programKerja->deskripsi,
            'batasWaktu' => $programKerja->batasWaktuForm,
            'mulaiProgramKerja' => $programKerja->mulaiProgramKerjaForm,
            'statusProgramKerja' => $programKerja->status_program_kerja,
            'statusPengerjaan' => $programKerja->statusPengerjaanForm,
            'totalBiaya' => $programKerja->totalBiaya->total_biaya,
            'leaderId' => $programKerja->leader_id,
            'leader' => $programKerja->leader->nama_lengkap,
            'kategoriId' => $programKerja->kategori_id,
        ];

        return $this->helpers->retunJson(200, 'Data Program Kerja ditemukan', $programKerjaData);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(SemuaProgramKerjaRequest $request, $id)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        $programKerja = ProgramKerjaData::where('id', $id)->first();

        try {
            DB::beginTransaction();

            // Update Data
            $saveData = ProgramKerjaData::where('id', $id)
                ->update([
                    'instansi_id' => $instansiId,
                    'nama_program_kerja' => $request->get('namaProgramKerja'),
                    'deskripsi' => $request->get('deskripsi'),
                    'batas_waktu' => $request->get('batasWaktu'),
                    'mulai_program_kerja' => $request->get('mulaiProgramKerja'),
                    'status_program_kerja' => $request->get('statusProgramKerja'),
                    'status_pengerjaan' => $request->get('statusPengerjaan'),
                    'leader_id' => $request->get('leaderProgramKerja'),
                ]);

            // Update Biaya Project
            $programKerja->totalBiaya()->update([
                'total_biaya' => $request->get('biayaProgramKerja')
            ]);

            DB::commit();

            $saveData ?
                $response = $this->helpers->retunJson(200, 'Data Program Kerja Berhasil diupdate') :
                $response = $this->helpers->retunJson(400, 'Data Program Kerja Gagal diupdate');

            return $response;
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Data Program Kerja Gagal diupdate');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $programKerja = ProgramKerjaData::where('id', $id)->first();

        if ($programKerja->status_pengerjaan == 'selesai') {
            return $this->helpers->retunJson(400, 'Data Program Kerja Gagal dihapus. Karena sudah selesai');
        }

        if ($programKerja) {
            try {
                DB::beginTransaction();

                $programKerja->totalBiaya()->delete();
                $programKerja->pekerjaan()->delete();
                $programKerja->destroy($id);

                DB::commit();

                return $this->helpers->retunJson(200, 'Data Program Kerja Berhasil dihapus');
            } catch (\Throwable $th) {
                DB::rollBack();

                return $this->helpers->retunJson(400, 'Data Program Kerja Gagal dihapus');
            }
        } else {
            $response = $this->helpers->retunJson(400, 'Data Program Kerja Gagal dihapus');
        }

        return $response;
    }

    public function pilihanLeader(Request $request)
    {
        $dataManajemen = DataManajemen::checkInstansiManual()->where('instansi_id', $request->instansiId)
            ->when($request->search, function ($query) use ($request) {
                $query->where('nama_lengkap', 'like', '%' . $request->search . '%');
            })
            ->select('data_manajemen.id as id', 'data_manajemen.nama_lengkap as text')->get();


        $dataManajemen ?
            $response = $this->helpers->retunJson(200, 'User Manajemen ditemukan', $dataManajemen) :
            $response = $this->helpers->retunJson(404, 'User Manajemen tidak ditemukan');

        return $response;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function listKategori(Request $request)
    {
        $listKategori = MasterKategoriProgramKerja::select('id', 'nama')
            ->where('nama', 'LIKE', '%' . $request->get('search') . '%')
            ->paginate(20, ['*'], 'page', $request->get('page'));

        $listKategori ?
            $response = $this->helpers->retunJson(200, 'List Kategori ditemukan', $listKategori) :
            $response = $this->helpers->retunJson(404, 'List Kategori tidak ditemukan');

        return $response;
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new SemuaProgramKerjaExport($request), 'semua_program_kerja_' . date('Y-m-d_H-i-s') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        // Reusing the view as DomPDF format
        $export = new SemuaProgramKerjaExport($request);
        $view = $export->view();

        $pdf = PDF::loadView($view->name(), $view->getData())->setPaper('a4', 'landscape');
        return $pdf->download('semua_program_kerja_' . date('Y-m-d_H-i-s') . '.pdf');
    }
}
