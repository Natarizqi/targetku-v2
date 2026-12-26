<?php

namespace App\Services\ProgramKerja;

use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;
use App\Services\Kpi\DataKpiService;

use App\Models\DataKpi;
use App\Models\DataManajemen;
use App\Models\Forum;
use App\Models\MasterAreaKinerjaUtama;
use App\Models\MasterPrioritasPekerjaan;
use App\Models\ProgramKerjaBiaya;
use App\Models\ProgramKerjaData;
use App\Models\ProgramKerjaPekerjaan;

class RencanaTerpaduService
{
    public function __construct(
        private readonly DataKpiService $kpiService,
        private readonly ProgramKerjaService $prokerService
    ) {}

    /**
     * Ambil seluruh opsi dinamis untuk 3 blok berdasarkan Instansi & Tahun.
     */
    public function getOptionsByInstansi(int $instansiId, int $tahun): array
    {
        $helpers = new Helpers;

        $areaKinerja = MasterAreaKinerjaUtama::query()
            ->where(function ($q) use ($instansiId) {
                $q->where('instansi_id', $instansiId)->orWhereNull('instansi_id');
            })
            ->orderBy('nama')
            ->get()
            ->map(fn ($ak) => [
                'id' => $ak->id,
                'label' => $ak->nama . ($ak->tahun ? ' (' . $ak->tahun . ')' : ''),
            ])
            ->values()
            ->all();

        $kpiList = DataKpi::query()
            ->with(['namaKpi', 'areaKinerjaUtama'])
            ->where('instansi_id', $instansiId)
            ->when($tahun > 0, fn ($q) => $q->where('tahun', $tahun))
            ->orderByDesc('id')
            ->get()
            ->map(function (DataKpi $k) {
                $nama = $k->namaKpi ? $k->namaKpi->nama : $k->nama;
                $targetStr = trim(($k->pembanding_kpi ?? '') . ' ' . $k->target . ' ' . ($k->pengukuran_kpi ?? ''));

                return [
                    'id' => $k->id,
                    'nama' => $nama,
                    'tahun' => (int) $k->tahun,
                    'target' => $targetStr,
                    'bobot' => (float) ($k->bobot ?? 0),
                    'area' => $k->areaKinerjaUtama?->nama ?? '-',
                    'label' => $nama . ' — Target ' . $targetStr . ' (Bobot ' . $k->bobot . '%)',
                ];
            })
            ->values()
            ->all();

        $prokerList = ProgramKerjaData::query()
            ->with(['totalBiaya', 'leader'])
            ->withSum('pekerjaan', 'anggaran')
            ->where('instansi_id', $instansiId)
            ->orderByDesc('id')
            ->get()
            ->map(function (ProgramKerjaData $p) use ($helpers) {
                $totalBiaya = (float) ($p->totalBiaya?->total_biaya ?? 0);
                $terpakai = (float) ($p->pekerjaan_sum_anggaran ?? 0);
                $sisa = max(0, $totalBiaya - $terpakai);

                return [
                    'id' => $p->id,
                    'nama' => $p->nama_program_kerja,
                    'leader_id' => $p->leader_id,
                    'leader' => $p->leader?->nama_lengkap ?? '-',
                    'mulai' => $p->mulai_program_kerja ? date('Y-m-d', strtotime($p->mulai_program_kerja)) : '',
                    'batas_waktu' => $p->batas_waktu ? date('Y-m-d', strtotime($p->batas_waktu)) : '',
                    'total_biaya' => $totalBiaya,
                    'total_biaya_human' => $helpers->formatRupiah($totalBiaya),
                    'terpakai' => $terpakai,
                    'sisa_anggaran' => $sisa,
                    'sisa_anggaran_human' => $helpers->formatRupiah($sisa),
                    'label' => $p->nama_program_kerja . ' (Sisa Pagu: ' . $helpers->formatRupiah($sisa) . ')',
                ];
            })
            ->values()
            ->all();

        $leaderList = DataManajemen::query()
            ->where('instansi_id', $instansiId)
            ->orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap'])
            ->map(fn ($m) => [
                'id' => $m->id,
                'nama' => $m->nama_lengkap,
            ])
            ->values()
            ->all();

        $prioritasRows = MasterPrioritasPekerjaan::query()
            ->where('instansi_id', $instansiId)
            ->orderBy('id')
            ->get(['id', 'nama']);

        if ($prioritasRows->isEmpty()) {
            $prioritasRows = MasterPrioritasPekerjaan::query()
                ->orderBy('id')
                ->get(['id', 'nama']);
        }

        $prioritasList = $prioritasRows
            ->map(fn ($pr) => [
                'id' => $pr->id,
                'nama' => $pr->nama,
            ])
            ->values()
            ->all();

        return [
            'areaKinerja' => $areaKinerja,
            'kpiList' => $kpiList,
            'prokerList' => $prokerList,
            'leaderList' => $leaderList,
            'prioritasList' => $prioritasList,
        ];
    }

    /**
     * Simpan KPI + Program Kerja + Relasi + Anggaran + Batch Pekerjaan dalam 1 transaksi atomic.
     */
    public function store(array $data, int $instansiId, int $actorUserId): array
    {
        return DB::transaction(function () use ($data, $instansiId, $actorUserId) {
            $modeKpi = $data['modeKpi'] ?? 'new';
            $modeProker = $data['modeProker'] ?? 'new';
            $tahun = (int) ($data['tahun'] ?? date('Y'));
            $pekerjaanItems = array_values(array_filter(
                $data['pekerjaan'] ?? [],
                fn ($row) => is_array($row) && trim((string) ($row['judul'] ?? '')) !== ''
            ));

            // 1. Resolve / Create KPI
            $kpi = null;

            if ($modeKpi === 'new') {
                $kpi = $this->kpiService->createKpi([
                    'instansiId' => $instansiId,
                    'areaKinerja' => $data['areaKinerja'] ?? null,
                    'namaKpi' => $data['namaKpi'],
                    'targetKpi' => $data['targetKpi'],
                    'tahunKpi' => $tahun,
                    'bobotKpi' => $data['bobotKpi'],
                    'pembandingKpi' => $data['pembandingKpi'],
                    'unitPengukuran' => $data['unitPengukuran'],
                ]);
            } elseif ($modeKpi === 'existing' && ! empty($data['existingKpiId'])) {
                $kpi = DataKpi::findOrFail((int) $data['existingKpiId']);
            }

            // 2. Resolve / Create Program Kerja & Total Anggaran
            $totalAnggaranPekerjaan = array_reduce(
                $pekerjaanItems,
                fn (float $carry, array $item) => $carry + (float) ($item['anggaran'] ?? 0),
                0.0
            );

            if ($modeProker === 'new') {
                $autoAnggaran = filter_var($data['autoAnggaranProker'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $biayaProker = $autoAnggaran
                    ? $totalAnggaranPekerjaan
                    : (float) ($data['biayaProgramKerja'] ?? 0);

                $proker = $this->prokerService->create([
                    'instansiId' => $instansiId,
                    'namaProgramKerja' => $data['namaProgramKerja'],
                    'deskripsi' => $data['deskripsi'] ?? null,
                    'mulaiProgramKerja' => $data['mulaiProgramKerja'],
                    'batasWaktu' => $data['batasWaktu'],
                    'statusProgramKerja' => $data['statusProgramKerja'] ?? 'aktif',
                    'statusPengerjaan' => $data['statusPengerjaan'] ?? 'berjalan',
                    'leaderProgramKerja' => (int) $data['leaderProgramKerja'],
                    'biayaProgramKerja' => $biayaProker,
                ]);
            } else {
                $proker = ProgramKerjaData::with('totalBiaya')->findOrFail((int) $data['existingProkerId']);

                // Pastikan record program_kerja_biaya selalu ada
                if (! $proker->totalBiaya) {
                    ProgramKerjaBiaya::create([
                        'program_kerja_id' => $proker->id,
                        'total_biaya' => $totalAnggaranPekerjaan,
                    ]);
                }
            }

            // 3. Hubungkan KPI <-> Program Kerja
            if ($kpi) {
                $proker->kpi()->syncWithoutDetaching([$kpi->id]);
            }

            // 4. Batch Create Pekerjaan (+ Forum per pekerjaan)
            $leaderIds = collect($pekerjaanItems)->pluck('leader_id')->filter()->unique()->all();
            $leadersMap = DataManajemen::whereIn('id', $leaderIds)->with('user')->get()->keyBy('id');
            $defaultJenisId = (int) (DB::table('master_jenis_pekerjaan')->orderBy('id')->value('id') ?? 1);

            $createdPekerjaanCount = 0;

            foreach ($pekerjaanItems as $row) {
                $leaderId = (int) $row['leader_id'];
                $leader = $leadersMap->get($leaderId);
                $judul = trim((string) $row['judul']);
                $catatan = trim((string) ($row['catatan'] ?? ''));

                $forumId = null;

                if ($leader) {
                    $forum = Forum::create([
                        'judul' => $judul,
                        'isi' => $catatan,
                        'instansi_id' => $leader->instansi_id ?? $instansiId,
                        'user_id' => $leader->user?->id ?? $actorUserId,
                    ]);
                    $forumId = $forum->id;
                }

                ProgramKerjaPekerjaan::create([
                    'program_kerja_id' => $proker->id,
                    'kpi_id' => $kpi?->id ?? 0,
                    'judul' => $judul,
                    'catatan' => $catatan,
                    'prioritas_id' => (int) $row['prioritas_id'],
                    'jenis_pekerjaan_id' => (int) ($row['jenis_pekerjaan_id'] ?? $defaultJenisId),
                    'anggaran' => (float) ($row['anggaran'] ?? 0),
                    'batas_waktu' => $row['batas_waktu'],
                    'status_pekerjaan' => $row['status'] ?? 'todo',
                    'leader_id' => $leaderId,
                    'forum_id' => $forumId,
                ]);

                $createdPekerjaanCount++;
            }

            return [
                'kpi_id' => $kpi?->id,
                'program_kerja_id' => $proker->id,
                'pekerjaan_created' => $createdPekerjaanCount,
                'redirect_url' => route('program-kerja.pekerjaan.index', $proker->id),
            ];
        });
    }
}
