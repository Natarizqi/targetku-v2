<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Helpers\Helpers;
use App\Http\Requests\ProgramKerja\RencanaTerpaduRequest;
use App\Services\ProgramKerja\RencanaTerpaduService;

use App\Models\DataInstansi;
use App\Models\DataKpi;

class RencanaTerpaduController extends Controller
{
    public Helpers $helpers;

    public function __construct(private readonly RencanaTerpaduService $service)
    {
        $this->helpers = Helpers::instance();
    }

    public function index(Request $request)
    {
        $isAdmin = (Auth::user()->user_type ?? '') === 'App\Models\Admin';
        $instansi = DataInstansi::orderBy('nama_instansi')->get();

        $prefillKpi = null;

        if ($request->filled('kpi_id')) {
            $prefillKpi = DataKpi::find((int) $request->input('kpi_id'));
        }

        $defaultInstansiId = $prefillKpi
            ? (int) $prefillKpi->instansi_id
            : ($isAdmin ? (int) ($instansi->first()?->id ?? 0) : (int) (Auth::user()->user?->instansi_id ?? 0));

        $defaultTahun = $prefillKpi
            ? (int) $prefillKpi->tahun
            : (int) date('Y');

        return view('contents.programKerja.rencanaTerpadu.index', [
            'isAdmin' => $isAdmin,
            'instansi' => $instansi,
            'defaultInstansiId' => $defaultInstansiId,
            'defaultTahun' => $defaultTahun,
            'prefillKpiId' => $prefillKpi?->id,
            'tahunList' => $this->helpers->generateTahun(),
            'pembandingKpi' => $this->helpers->mappingPembandingKpi(),
            'unitPengukuran' => $this->helpers->mappingUnitPengukuranKpi(),
            'initialOptions' => $defaultInstansiId > 0
                ? $this->service->getOptionsByInstansi($defaultInstansiId, $defaultTahun)
                : ['areaKinerja' => [], 'kpiList' => [], 'prokerList' => [], 'leaderList' => [], 'prioritasList' => []],
        ]);
    }

    public function options(Request $request)
    {
        $isAdmin = (Auth::user()->user_type ?? '') === 'App\Models\Admin';
        $instansiId = $isAdmin
            ? (int) $request->input('instansi_id', 0)
            : (int) (Auth::user()->user?->instansi_id ?? 0);
        $tahun = (int) $request->input('tahun', date('Y'));

        if ($instansiId <= 0) {
            return $this->helpers->retunJson(200, 'Opsi kosong', [
                'areaKinerja' => [],
                'kpiList' => [],
                'prokerList' => [],
                'leaderList' => [],
                'prioritasList' => [],
            ]);
        }

        return $this->helpers->retunJson(
            200,
            'Opsi ditemukan',
            $this->service->getOptionsByInstansi($instansiId, $tahun)
        );
    }

    public function store(RencanaTerpaduRequest $request)
    {
        $isAdmin = (Auth::user()->user_type ?? '') === 'App\Models\Admin';
        $instansiId = $isAdmin
            ? (int) $request->input('instansiId')
            : (int) (Auth::user()->user?->instansi_id ?? 0);

        try {
            $result = $this->service->store(
                $request->validated(),
                $instansiId,
                (int) (Auth::id() ?? 1)
            );

            $msg = 'Rencana Terpadu berhasil disimpan'
                . ($result['pekerjaan_created'] > 0 ? ' (' . $result['pekerjaan_created'] . ' pekerjaan ditambahkan)' : '');

            return $this->helpers->retunJson(200, $msg, $result);
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Gagal menyimpan Rencana Terpadu: ' . $th->getMessage());
        }
    }
}
