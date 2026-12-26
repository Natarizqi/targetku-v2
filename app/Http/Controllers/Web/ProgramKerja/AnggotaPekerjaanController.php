<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaData;
use App\Models\ProgramKerjaPekerjaan;
use App\Models\Anggota;
use App\Models\DataManajemen;

class AnggotaPekerjaanController extends Controller
{
    public $helpers;
    public $programKerjaData;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
        $this->programKerjaData = new ProgramKerjaData;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($programKerjaId)
    {
        $data['programKerja'] = $this->programKerjaData->dataHeaderProgramKerja($programKerjaId);
        $data['programKerjaData'] = $this->programKerjaData->where('id', $programKerjaId)->first();
        $data['jumlahAnggota'] = Anggota::whereHas('pekerjaan', function ($query) use ($programKerjaId) {
            $query->where('program_kerja_pekerjaan.program_kerja_id', $programKerjaId);
        })->count();

        return view('contents.programKerja.anggota.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $programKerjaId, $pekerjaanId)
    {
        $pekerjaan = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)
            ->where('id', $pekerjaanId)
            ->with('programKerja')
            ->first();

        if (! $pekerjaan) {
            return $this->helpers->retunJson(404, 'Pekerjaan tidak ditemukan');
        }

        // Terima array nama langsung (Tom Select) maupun format JSON Tagify [{value: "..."}]
        $rawInput = $request->input('anggotaPekerjaan', []);
        $names = [];

        if (is_string($rawInput)) {
            $decoded = json_decode($rawInput, true);
            if (is_array($decoded)) {
                foreach ($decoded as $item) {
                    $val = is_array($item) ? ($item['value'] ?? '') : (string) $item;
                    $val = trim($val);
                    if ($val !== '') {
                        $names[] = $val;
                    }
                }
            } elseif (trim($rawInput) !== '') {
                $names[] = trim($rawInput);
            }
        } elseif (is_array($rawInput)) {
            foreach ($rawInput as $item) {
                $val = is_array($item) ? ($item['value'] ?? '') : (string) $item;
                $val = trim($val);
                if ($val !== '') {
                    $names[] = $val;
                }
            }
        }

        $names = array_values(array_unique($names));
        $anggotaIds = [];

        try {
            DB::beginTransaction();

            $instansiId = $pekerjaan->programKerja->instansi_id ?? 1;
            foreach ($names as $nama) {
                $anggota = Anggota::firstOrCreate([
                    'nama_anggota' => $nama,
                    'instansi_id' => $instansiId,
                ]);
                $anggotaIds[] = $anggota->id;
            }

            $pekerjaan->anggota()->sync($anggotaIds);

            // Bersihkan anggota yatim yang tidak lagi terhubung ke pekerjaan mana pun
            Anggota::where('instansi_id', $instansiId)
                ->whereDoesntHave('pekerjaan')
                ->delete();

            DB::commit();

            return $this->helpers->retunJson(200, 'Anggota pekerjaan berhasil disimpan', [
                'anggota' => $names,
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Anggota pekerjaan gagal disimpan');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($programKerjaId, $pekerjaanId)
    {
        $pekerjaan = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)
            ->where('id', $pekerjaanId)
            ->with('programKerja')
            ->first();

        if (! $pekerjaan) {
            return $this->helpers->retunJson(404, 'Pekerjaan tidak ditemukan');
        }

        $instansiId = $pekerjaan->programKerja->instansi_id ?? 1;
        $now = date('Y-m-d');

        $instansiMembers = Anggota::where('instansi_id', $instansiId)
            ->kontribusiAnggota($programKerjaId, $now)
            ->orderBy('nama_anggota')
            ->get();

        $assignedIds = $pekerjaan->anggota()->pluck('anggota.id')->all();
        $assignedSet = array_flip($assignedIds);

        $mapMember = fn (Anggota $a) => [
            'id' => $a->id,
            'nama' => $a->nama_anggota,
            'total_pekerjaan' => (int) ($a->totalPekerjaan ?? 0),
            'selesai' => (int) ($a->selesai ?? 0),
            'berjalan' => (int) ($a->berjalan ?? 0),
            'terlambat' => (int) ($a->terlambat ?? 0),
        ];

        $data['pekerjaan'] = $pekerjaan;
        $data['anggotaInstansi'] = $instansiMembers->pluck('nama_anggota')->values();
        $data['anggotaPekerjaan'] = $instansiMembers
            ->filter(fn (Anggota $a) => isset($assignedSet[$a->id]))
            ->pluck('nama_anggota')
            ->values();
        $data['anggotaInstansiDetail'] = $instansiMembers->map($mapMember)->values();
        $data['anggotaPekerjaanDetail'] = $instansiMembers
            ->filter(fn (Anggota $a) => isset($assignedSet[$a->id]))
            ->map($mapMember)
            ->values();
        $data['leaderPekerjaan'] = DataManajemen::where('id', $pekerjaan->leader_id)
            ->select('id', 'nama_lengkap')
            ->first();

        return $this->helpers->retunJson(200, 'Anggota ditemukan', $data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($programKerjaId, $id)
    {
        $anggota = ProgramKerjaPekerjaan::where('id', $id)->first();

        if ($anggota) {
            $anggota->destroy($id);

            $response = $this->helpers->retunJson(200, 'Pekerjaan Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Pekerjaan Gagal dihapus');
        }

        return $response;
    }
}
