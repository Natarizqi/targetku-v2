<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

use App\Exports\PekerjaanProgramKerjaExport;
use App\Helpers\Helpers;
use App\Http\Requests\ProgramKerja\BiayaPekerjaanRequest;
use App\Http\Requests\ProgramKerja\ImportPekerjaanRequest;
use App\Http\Requests\ProgramKerja\PekerjaanRequest;
use App\Imports\ProgramKerjaPekerjaanImport;

use App\Models\Anggota;
use App\Models\DataInstansi;
use App\Models\DataKpi;
use App\Models\DataManajemen;
use App\Models\Forum;
use App\Models\MasterPrioritasPekerjaan;
use App\Models\ProgramKerjaBiaya;
use App\Models\ProgramKerjaData;
use App\Models\ProgramKerjaPekerjaan;
use App\Models\Scopes\CheckAksesProker;

use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\HeadingRowImport;

class PekerjaanController extends Controller
{
    public $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index($programKerjaId)
    {
        $programKerja = ProgramKerjaData::find($programKerjaId);

        if (! $programKerja) {
            abort(404);
        }

        $data['instansi'] = DataInstansi::select(['id', 'nama_instansi'])->orderBy('nama_instansi')->get();
        $data['programKerja'] = $programKerja;
        $data['canManageProker'] = $programKerja->canBeManagedByCurrentUser();
        $data['prioritas'] = MasterPrioritasPekerjaan::where('instansi_id', $programKerja->instansi_id)->get();
        $data['biayaTotal'] = ProgramKerjaBiaya::where('program_kerja_id', $programKerjaId)->select('total_biaya')->first()?->total_biaya ?? 0;
        $data['totalBiayaPekerjaan'] = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)->sum('biaya');
        $data['statusPekerjaan'] = $this->helpers->listStatusPekerjaan();
        $data['listKpi'] = DataKpi::query()
            ->with(['namaKpi'])
            ->whereHas('programKerja', function ($query) use ($programKerjaId) {
                $query->where('program_kerja_data.id', $programKerjaId);
            })
            ->where('instansi_id', $programKerja->instansi_id)
            ->where('tahun', $this->helpers->convertTanggal($programKerja->mulai_program_kerja, 'Y'))
            ->get();

        return view('contents.programKerja.pekerjaan.index', $data);
    }

    public function store(PekerjaanRequest $request, $programKerjaId)
    {
        $programKerja = ProgramKerjaData::withoutGlobalScope(CheckAksesProker::class)->find($programKerjaId);

        if (! $programKerja) {
            return $this->helpers->retunJson(404, 'Program Kerja tidak ditemukan');
        }

        if (! $programKerja->canBeManagedByCurrentUser()) {
            return $this->helpers->retunJson(403, 'Hanya Leader Program Kerja yang dapat menambahkan pekerjaan baru.');
        }

        // Jika Biaya Belum disetting
        $biayaProgramKerja = ProgramKerjaBiaya::where('program_kerja_id', $programKerjaId)->first();

        if ($biayaProgramKerja == null) {
            return $this->helpers->retunJson(400, 'Pekerjaan Baru Gagal ditambahkan. Karena Anggaran Total Program Kerja Belum diinput');
        }

        // Hitung Sisa Biaya
        $biayaTotal = ProgramKerjaBiaya::where('program_kerja_id', $programKerjaId)->select('total_biaya')->first()->total_biaya;
        $totalBiayaPekerjaan = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)->sum('anggaran');

        $sisaBiaya = $biayaTotal - $totalBiayaPekerjaan;

        if ($request->get('anggaranBiayaPekerjaan') > $sisaBiaya) {
            return $this->helpers->retunJson(400, 'Total Biaya Pekerjaan melebihi sisa biaya Program Kerja sesuai anggaran. Sisa Biaya Program Kerja Dikurangi Anggaran Saat ini adalah ' . $sisaBiaya);
        }

        try {
            DB::beginTransaction();

            // Data User Leader
            $leader = DataManajemen::where('id', $request->get('leaderPekerjaan'))
                ->with('user')
                ->first();

            $forumId = null;

            if ($leader) {
                $forum = Forum::create([
                    'judul' => $request->get('namaPekerjaan'),
                    'isi' => $request->get('catatan') ?? '',
                    'instansi_id' => $leader->instansi_id,
                    'user_id' => $leader->user?->id ?? Auth::id(),
                ]);
                $forumId = $forum->id;
            }

            // Save Data
            $defaultJenisId = (int) (DB::table('master_jenis_pekerjaan')->orderBy('id')->value('id') ?? 1);
            ProgramKerjaPekerjaan::create([
                'program_kerja_id' => $programKerjaId,
                'kpi_id' => $request->filled('kpiPekerjaan') ? (int) $request->input('kpiPekerjaan') : 0,
                'judul' => $request->get('namaPekerjaan'),
                'catatan' => $request->get('catatan') ?? '',
                'prioritas_id' => $request->get('prioritasPekerjaan'),
                'jenis_pekerjaan_id' => (int) ($request->input('jenisPekerjaan') ?: $defaultJenisId),
                'anggaran' => (float) $request->get('anggaranBiayaPekerjaan', 0),
                'batas_waktu' => $request->get('batasWaktu'),
                'status_pekerjaan' => $request->get('statusPekerjaan') ?: 'todo',
                'leader_id' => $request->get('leaderPekerjaan'),
                'forum_id' => $forumId,
            ]);

            DB::commit();

            return $this->helpers->retunJson(200, 'Pekerjaan Baru Berhasil ditambahkan');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Pekerjaan Baru Gagal ditambahkan');
        }
    }

    public function show($programKerjaId, $id)
    {
        $pekerjaan = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)
            ->where('id', $id)
            ->with(['prioritas', 'jenisPekerjaan', 'leader', 'kpiPekerjaan.namaKpi', 'anggota', 'filePendukung'])
            ->first();

        if ($pekerjaan == null) {
            return $this->helpers->retunJson(404, 'Pekerjaan tidak ditemukan');
        }

        $now = date('Y-m-d');
        $status = $pekerjaan->status_pekerjaan ?: 'todo';
        $statusLabels = [
            'todo' => 'Daftar Tunggu',
            'doing' => 'Sedang Dikerjakan',
            'done' => 'Selesai',
            'pending' => 'Ditunda',
        ];
        $isLate = $status !== 'done' && $pekerjaan->batas_waktu && $pekerjaan->batas_waktu < $now;

        $anggaran = (float) ($pekerjaan->anggaran ?? 0);
        $biaya = (float) ($pekerjaan->biaya ?? 0);
        $biayaPct = $anggaran > 0 ? min(100, round(($biaya / $anggaran) * 100)) : 0;

        $kpi = null;

        if ($pekerjaan->kpiPekerjaan) {
            $kpiModel = $pekerjaan->kpiPekerjaan;
            $kpi = [
                'id' => $kpiModel->id,
                'nama' => $kpiModel->namaKpi ? $kpiModel->namaKpi->nama : $kpiModel->nama,
                'tahun' => $kpiModel->tahun,
                'detail_url' => route('data-kpi.detail.index', $kpiModel->id),
            ];
        }

        $dokumen = $pekerjaan->filePendukung->map(fn ($doc) => [
            'id' => $doc->id,
            'nama' => $doc->nama_dokumen,
            'type' => strtoupper((string) ($doc->type_dokumen ?? 'FILE')),
            'ukuran' => $doc->ukuran_dokumen_human,
            'created_at' => $doc->created_at_human,
            'download_url' => route('program-kerja.dokumen.show', [$programKerjaId, $doc->id]),
        ])->values()->all();

        $anggotaIds = $pekerjaan->anggota->pluck('id')->all();
        $anggotaDetail = empty($anggotaIds)
            ? []
            : Anggota::whereIn('id', $anggotaIds)
                ->kontribusiAnggota($programKerjaId, $now)
                ->orderBy('nama_anggota')
                ->get()
                ->map(fn ($a) => [
                    'id' => $a->id,
                    'nama' => $a->nama_anggota,
                    'total_pekerjaan' => (int) ($a->totalPekerjaan ?? 0),
                    'selesai' => (int) ($a->selesai ?? 0),
                    'berjalan' => (int) ($a->berjalan ?? 0),
                    'terlambat' => (int) ($a->terlambat ?? 0),
                ])
                ->values()
                ->all();

        $pekerjaanData = [
            'id' => $pekerjaan->id,
            'judul' => $pekerjaan->judul,
            'catatan' => $pekerjaan->catatan,
            'batas_waktu_human' => $pekerjaan->batas_waktu ? date('d M Y', strtotime($pekerjaan->batas_waktu)) : '-',
            'is_late' => $isLate,
            'prioritas' => $pekerjaan->prioritas?->nama ?? '-',
            'jenis_pekerjaan' => $pekerjaan->jenisPekerjaan?->nama ?? '-',
            'anggaran' => $anggaran,
            'anggaran_human' => $this->helpers->formatRupiah($anggaran),
            'biaya' => $biaya,
            'biaya_human' => $this->helpers->formatRupiah($biaya),
            'biaya_pct' => $biayaPct,
            'status' => $status,
            'status_label' => $statusLabels[$status] ?? 'Daftar Tunggu',
            'status_validasi' => $pekerjaan->status_validasi ?? 'N',
            'waktu_validasi' => $pekerjaan->waktu_validasi ? date('d M Y H:i', strtotime($pekerjaan->waktu_validasi)) : null,
            'leader_id' => $pekerjaan->leader_id,
            'leader' => $pekerjaan->leader?->nama_lengkap ?? '-',
            'anggota' => $pekerjaan->anggota->pluck('nama_anggota')->values()->all(),
            'anggota_detail' => $anggotaDetail,
            'kpi' => $kpi,
            'dokumen' => $dokumen,
            'forum_url' => ($pekerjaan->forum_id && Route::has('forum-interaksi.join-forum'))
                ? route('forum-interaksi.join-forum', $pekerjaan->forum_id)
                : null,
        ];

        return $this->helpers->retunJson(200, 'Pekerjaan ditemukan', $pekerjaanData);
    }

    public function edit($programKerjaId, $id)
    {
        $pekerjaan = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)
            ->where('id', $id)
            ->with('leader')
            ->first();

        if ($pekerjaan == null) {
            return $this->helpers->retunJson(404, 'Pekerjaan tidak ditemukan');
        }

        if ($pekerjaan->status_validasi === 'Y') {
            return $this->helpers->retunJson(400, 'Pekerjaan sudah divalidasi. Batalkan validasi terlebih dahulu untuk mengubah data.');
        }

        $pekerjaanData = [
            'id' => $pekerjaan->id,
            'judul' => $pekerjaan->judul,
            'namaPekerjaan' => $pekerjaan->judul,
            'catatan' => $pekerjaan->catatan ?? '',
            'batasWaktu' => $pekerjaan->batas_waktu ? date('Y-m-d', strtotime($pekerjaan->batas_waktu)) : '',
            'prioritas' => $pekerjaan->prioritas_id,
            'prioritasId' => $pekerjaan->prioritas_id,
            'anggaran' => (float) ($pekerjaan->anggaran ?? 0),
            'biaya' => (float) ($pekerjaan->biaya ?? 0),
            'statusPekerjaan' => $pekerjaan->status_pekerjaan ?: 'todo',
            'statusValidasi' => $pekerjaan->status_validasi ?? 'N',
            'leaderId' => $pekerjaan->leader_id,
            'kpiPekerjaan' => $pekerjaan->kpi_id,
            'kpiId' => $pekerjaan->kpi_id,
            'leader' => $pekerjaan->leader?->nama_lengkap ?? 'Pimpinan Pekerjaan',
        ];

        return $this->helpers->retunJson(200, 'Pekerjaan ditemukan', $pekerjaanData);
    }

    public function update(PekerjaanRequest $request, $programKerjaId, $id)
    {
        // Jika Biaya Belum disetting
        $biayaProgramKerja = ProgramKerjaBiaya::where('program_kerja_id', $programKerjaId)->first();

        if ($biayaProgramKerja == null) {
            return $this->helpers->retunJson(400, 'Pekerjaan gagal diperbarui karena Anggaran Total Program Kerja belum diinput.');
        }

        $pekerjaan = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)
            ->where('id', $id)
            ->first();

        if (! $pekerjaan) {
            return $this->helpers->retunJson(404, 'Pekerjaan tidak ditemukan');
        }

        if ($pekerjaan->status_validasi === 'Y') {
            return $this->helpers->retunJson(400, 'Pekerjaan tidak dapat diupdate karena sudah divalidasi.');
        }

        // Hitung Sisa Anggaran Program Kerja (kembalikan pagu lama pekerjaan ini terlebih dahulu)
        $biayaTotal = (float) $biayaProgramKerja->total_biaya;
        $totalAnggaranLain = (float) ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)
            ->where('id', '!=', $pekerjaan->id)
            ->sum('anggaran');
        $batasMaksAnggaran = max(0, $biayaTotal - $totalAnggaranLain);
        $anggaranBaru = (float) $request->input('anggaranBiayaPekerjaan', 0);

        if ($anggaranBaru > $batasMaksAnggaran) {
            return $this->helpers->retunJson(
                400,
                'Anggaran pekerjaan melebihi sisa anggaran Program Kerja (' . $this->helpers->formatRupiah($batasMaksAnggaran) . ').'
            );
        }

        try {
            DB::beginTransaction();

            $programKerja = $pekerjaan->programKerja()->withoutGlobalScope(CheckAksesProker::class)->first();
            $canManageProker = $programKerja?->canBeManagedByCurrentUser() ?? false;
            $targetLeaderId = $canManageProker ? $request->get('leaderPekerjaan') : $pekerjaan->leader_id;

            $leader = DataManajemen::where('id', $targetLeaderId)
                ->with('user')
                ->first();

            if ($pekerjaan->forum_id && $leader) {
                Forum::where('id', $pekerjaan->forum_id)->update([
                    'judul' => $request->get('namaPekerjaan'),
                    'isi' => $request->get('catatan') ?? '',
                    'instansi_id' => $leader->instansi_id,
                    'user_id' => $leader->user?->id ?? Auth::id(),
                ]);
            }

            $pekerjaan->update([
                'program_kerja_id' => $programKerjaId,
                'judul' => $request->get('namaPekerjaan'),
                'kpi_id' => $request->filled('kpiPekerjaan') ? (int) $request->input('kpiPekerjaan') : 0,
                'catatan' => $request->get('catatan') ?? '',
                'prioritas_id' => $request->get('prioritasPekerjaan'),
                'anggaran' => $anggaranBaru,
                'batas_waktu' => $request->get('batasWaktu'),
                'status_pekerjaan' => $request->get('statusPekerjaan') ?: 'todo',
                'leader_id' => $targetLeaderId,
            ]);

            DB::commit();

            return $this->helpers->retunJson(200, 'Pekerjaan berhasil diperbarui');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Pekerjaan gagal diperbarui');
        }
    }

    public function destroy($programKerjaId, $id)
    {
        $pekerjaan = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)
            ->where('id', $id)
            ->first();

        if (! $pekerjaan) {
            return $this->helpers->retunJson(404, 'Pekerjaan tidak ditemukan');
        }

        $programKerja = $pekerjaan->programKerja()->withoutGlobalScope(CheckAksesProker::class)->first();

        if (! $programKerja || ! $programKerja->canBeManagedByCurrentUser()) {
            return $this->helpers->retunJson(403, 'Hanya Leader Program Kerja yang dapat menghapus pekerjaan.');
        }

        if ($pekerjaan->status_validasi === 'Y') {
            return $this->helpers->retunJson(400, 'Pekerjaan sudah divalidasi. Batalkan validasi terlebih dahulu sebelum menghapus.');
        }

        try {
            DB::beginTransaction();

            $pekerjaan->anggota()->detach();
            $pekerjaan->filePendukung()->delete();

            if ($pekerjaan->forum_id) {
                $pekerjaan->forum()->delete();
            }
            $pekerjaan->delete();

            DB::commit();

            return $this->helpers->retunJson(200, 'Pekerjaan berhasil dihapus');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Pekerjaan gagal dihapus');
        }
    }

    public function pilihLeader(Request $request, $programKerjaId)
    {
        $programKerjaData = ProgramKerjaData::find($programKerjaId);

        if (! $programKerjaData) {
            return $this->helpers->retunJson(404, 'Program Kerja tidak ditemukan');
        }

        $usersProgramKerja = DataManajemen::query()
            ->where(function ($query) use ($programKerjaId, $programKerjaData) {
                $query->where('instansi_id', $programKerjaData->instansi_id)
                    ->orWhereHas('programKerja', function ($sub) use ($programKerjaId) {
                        $sub->where('program_kerja_data.id', $programKerjaId);
                    });
            })
            ->when($request->search, function ($query) use ($request) {
                $query->where('nama_lengkap', 'like', '%' . $request->search . '%');
            })
            ->orderBy('nama_lengkap')
            ->select('data_manajemen.id as id', 'data_manajemen.nama_lengkap as text')
            ->distinct()
            ->get();

        return $this->helpers->retunJson(200, 'User Manajemen ditemukan', $usersProgramKerja);
    }

    public function validasi(Request $request, $programKerjaId)
    {
        $userId = Auth::user()->user_id ?? 1;
        $id = $request->input('id') ?? $request->input('pekerjaanId');
        $pekerjaan = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)
            ->where('id', $id)
            ->first();

        if (! $pekerjaan) {
            return $this->helpers->retunJson(404, 'Pekerjaan tidak ditemukan');
        }

        $programKerja = $pekerjaan->programKerja()->withoutGlobalScope(CheckAksesProker::class)->first();

        if (! $programKerja || ! $programKerja->canBeManagedByCurrentUser()) {
            return $this->helpers->retunJson(403, 'Hanya Leader Program Kerja yang dapat memvalidasi pekerjaan.');
        }

        $nextStatus = $pekerjaan->status_validasi === 'Y' ? 'N' : 'Y';

        if ($nextStatus === 'Y') {
            if ($pekerjaan->biaya === null || $pekerjaan->biaya === '') {
                return $this->helpers->retunJson(400, 'Realisasi biaya belum diisi. Silakan input biaya terlebih dahulu sebelum validasi.');
            }

            if ($pekerjaan->status_pekerjaan !== 'done') {
                return $this->helpers->retunJson(400, 'Pekerjaan belum berstatus Selesai, validasi belum dapat dilakukan.');
            }
        }

        $save = DB::transaction(fn () => ProgramKerjaPekerjaan::where('id', $id)->update([
            'status_validasi' => $nextStatus,
            'validator_id' => $nextStatus === 'Y' ? $userId : null,
            'waktu_validasi' => $nextStatus === 'Y' ? date('Y-m-d H:i:s') : null,
        ]));

        return $save
            ? $this->helpers->retunJson(200, $nextStatus === 'Y' ? 'Pekerjaan berhasil divalidasi' : 'Validasi pekerjaan dibatalkan', $save)
            : $this->helpers->retunJson(400, 'Gagal memperbarui validasi pekerjaan');
    }

    public function updateStatus(Request $request, $programKerjaId, $id)
    {
        $status = (string) $request->input('statusPekerjaan', '');
        $allowed = [
            'todo' => 'Daftar Tunggu',
            'doing' => 'Sedang Dikerjakan',
            'done' => 'Selesai',
            'pending' => 'Ditunda',
        ];

        if (! array_key_exists($status, $allowed)) {
            return $this->helpers->retunJson(422, 'Status pekerjaan tidak valid');
        }

        $pekerjaan = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)
            ->where('id', $id)
            ->first();

        if (! $pekerjaan) {
            return $this->helpers->retunJson(404, 'Pekerjaan tidak ditemukan');
        }

        if ($pekerjaan->status_validasi === 'Y') {
            return $this->helpers->retunJson(400, 'Pekerjaan sudah divalidasi sehingga status tidak dapat diubah');
        }

        DB::transaction(fn () => $pekerjaan->update(['status_pekerjaan' => $status]));

        return $this->helpers->retunJson(200, 'Status pekerjaan diubah menjadi ' . $allowed[$status], [
            'id' => $pekerjaan->id,
            'status_pekerjaan' => $status,
        ]);
    }

    public function kanbanData(Request $request, $programKerjaId)
    {
        $now = date('Y-m-d');
        $items = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)
            ->with(['prioritas', 'leader', 'kpiPekerjaan.namaKpi', 'anggota'])
            ->withCount('filePendukung')
            ->when($request->filled('prioritasId'), fn ($q) => $q->where('prioritas_id', $request->input('prioritasId')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = trim((string) $request->input('search'));
                $q->where(function ($sub) use ($term) {
                    $sub->where('judul', 'like', '%' . $term . '%')
                        ->orWhere('catatan', 'like', '%' . $term . '%');
                });
            })
            ->orderBy('batas_waktu')
            ->get()
            ->map(function (ProgramKerjaPekerjaan $p) use ($now) {
                $isLate = $p->status_pekerjaan !== 'done' && $p->batas_waktu && $p->batas_waktu < $now;
                $kpiName = $p->kpiPekerjaan
                    ? ($p->kpiPekerjaan->namaKpi ? $p->kpiPekerjaan->namaKpi->nama : $p->kpiPekerjaan->nama)
                    : null;

                return [
                    'id' => $p->id,
                    'judul' => $p->judul,
                    'catatan' => $p->catatan,
                    'status' => $p->status_pekerjaan ?: 'todo',
                    'status_validasi' => $p->status_validasi,
                    'batas_waktu' => $p->batas_waktu ? date('d M Y', strtotime($p->batas_waktu)) : '-',
                    'is_late' => $isLate,
                    'leader' => $p->leader?->nama_lengkap ?? '-',
                    'anggota' => $p->anggota->pluck('nama_anggota')->values()->all(),
                    'prioritas' => $p->prioritas?->nama ?? '-',
                    'kpi' => $kpiName,
                    'kpi_url' => $p->kpiPekerjaan ? route('data-kpi.detail.index', $p->kpiPekerjaan->id) : null,
                    'anggaran' => (float) ($p->anggaran ?? 0),
                    'biaya' => $p->biaya !== null ? (float) $p->biaya : null,
                    'biaya_human' => $this->helpers->formatRupiah($p->biaya ?? 0),
                    'anggaran_human' => $this->helpers->formatRupiah($p->anggaran ?? 0),
                    'dokumen_count' => (int) ($p->file_pendukung_count ?? 0),
                ];
            })
            ->values();

        return $this->helpers->retunJson(200, 'Data kanban ditemukan', $items);
    }

    /**
     * Import Data Pekerjaan.
     *
     * @return Renderable
     */
    public function importPekerjaan(ImportPekerjaanRequest $request, $programKerjaId)
    {
        $programKerja = ProgramKerjaData::withoutGlobalScope(CheckAksesProker::class)->find($programKerjaId);

        if (! $programKerja) {
            return $this->helpers->retunJson(404, 'Program Kerja tidak ditemukan');
        }

        if (! $programKerja->canBeManagedByCurrentUser()) {
            return $this->helpers->retunJson(403, 'Hanya Leader Program Kerja yang dapat mengimpor pekerjaan.');
        }

        $file = $request->file('filePekerjaan');
        $headings = (new HeadingRowImport)->toArray($file);

        // Check File Excel
        $headingExcel = $headings[0][0];

        if (
            $headingExcel[0] != 'no' ||
            $headingExcel[1] != 'nama_pekerjaan' ||
            $headingExcel[2] != 'leader' ||
            $headingExcel[3] != 'batas_waktu' ||
            $headingExcel[4] != 'prioritas' ||
            $headingExcel[5] != 'catatan' ||
            $headingExcel[6] != 'biaya'
        ) {
            return $this->helpers->retunJson(400, 'File Excel Import Pekerjaan tidak sesuai format');
        }

        $import = new ProgramKerjaPekerjaanImport($request->get('modeImport'), $headingExcel, $programKerjaId);

        try {
            Excel::queueImport($import, $file);
        } catch (ValidationException $e) {
            $failures = $e->failures();

            foreach ($failures as $failure) {
                return $this->helpers->retunJson(400, 'Import Pekerjaan Gagal');
            }
        }

        return $this->helpers->retunJson(200, 'Import Pekerjaan Berhasil');
    }

    public function updateBiaya(BiayaPekerjaanRequest $request, $programKerjaId, $id)
    {
        // Jika Biaya Belum disetting
        $biayaProgramKerja = ProgramKerjaBiaya::where('program_kerja_id', $programKerjaId)->first();

        if ($biayaProgramKerja == null) {
            return $this->helpers->retunJson(400, 'Biaya Digunakan Gagal di Simpan, Anggaran Biaya Program Kerja Belum Di Input');
        }

        $pekerjaan = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)->find($id);

        if (! $pekerjaan) {
            return $this->helpers->retunJson(404, 'Pekerjaan tidak ditemukan');
        }

        // Bisa jadi realisasi biaya pekerjaan lebih dari sisa anggaran
        // Hitung Sisa Biaya
        $biayaTotal = ProgramKerjaBiaya::where('program_kerja_id', $programKerjaId)->select('total_biaya')->first()->total_biaya;
        $totalBiayaPekerjaan = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)->sum('biaya');

        $sisaBiaya = $biayaTotal - $totalBiayaPekerjaan;
        $sisaBiayaTotal = ($biayaTotal - $totalBiayaPekerjaan) + $pekerjaan->biaya;

        if ($request->get('biayaPekerjaan') > $sisaBiayaTotal) {
            return $this->helpers->retunJson(400, 'Total Biaya Pekerjaan melebihi sisa biaya Program Kerja ' . $sisaBiaya);
        }

        $saveData = DB::transaction(fn () => ProgramKerjaPekerjaan::where('id', $id)->update([
            'biaya' => $request->get('biayaPekerjaan'),
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Biaya Digunakan Berhasil diupdate')
            : $this->helpers->retunJson(400, 'Biaya Digunakan Gagal diupdate');
    }

    /**
     * Export Excel
     */
    public function exportExcel(Request $request, $programKerjaId)
    {
        return Excel::download(new PekerjaanProgramKerjaExport($programKerjaId), 'pekerjaan_program_kerja_' . date('Y-m-d_H-i-s') . '.xlsx');
    }

    /**
     * Export PDF
     */
    public function exportPdf(Request $request, $programKerjaId)
    {
        $export = new PekerjaanProgramKerjaExport($programKerjaId);
        $view = $export->view();

        $pdf = Pdf::loadView($view->name(), $view->getData())->setPaper('a4', 'landscape');

        return $pdf->download('pekerjaan_program_kerja_' . date('Y-m-d_H-i-s') . '.pdf');
    }
}
