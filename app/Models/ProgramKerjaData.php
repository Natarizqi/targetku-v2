<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;

use App\Models\Scopes\CheckAksesProker;
use App\Models\Scopes\CheckInstansi;
use App\Models\Scopes\CheckInstansiNullScope;

class ProgramKerjaData extends Model
{
    use HasFactory;

    protected $table = 'program_kerja_data';

    protected $fillable = [
        'instansi_id',
        'nama_program_kerja',
        'deskripsi',
        'batas_waktu',
        'mulai_program_kerja',
        'status_program_kerja',
        'status_pengerjaan',
        'leader_id',
        'kategori_id'
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope(new CheckInstansi);
        static::addGlobalScope(new CheckAksesProker);
        static::addGlobalScope(new CheckInstansiNullScope);
    }

    public function getMulaiProgramKerjaFormAttribute()
    {
        return Carbon::parse($this->mulai_program_kerja)->format('Y-m-d H:i');
    }

    public function getMulaiProgramKerjaHumanAttribute()
    {
        return Carbon::parse($this->mulai_program_kerja)->format('d-m-Y');
    }

    public function getBatasWaktuFormAttribute()
    {
        return Carbon::parse($this->batas_waktu)->format('Y-m-d H:i');
    }

    public function getBatasWaktuHumanAttribute()
    {
        return Carbon::parse($this->batas_waktu)->format('d-m-Y');
    }

    public function getWaktuPengerjaanAttribute()
    {
        $mulai = Carbon::parse($this->mulai_program_kerja);
        $selesai = Carbon::parse($this->batas_waktu);

        return (int) round($mulai->diffInDays($selesai)) . ' Hari';
    }

    public function getStatusTerlambatAttribute()
    {
        $now = date('Y-m-d');

        if ((strtotime($this->batas_waktu) < strtotime($now)) && $this->status_pengerjaan != 'selesai') {
            return '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-destructive">Terlambat</span>';
        }

        return null;
    }

    public function getStatusPengerjaanFormAttribute()
    {
        switch ($this->status_pengerjaan) {
            case 'berjalan':
                return '1';
                break;
            case 'pending':
                return '2';
                break;
            case 'selesai':
                return '3';
                break;
            default:
                return '1';
        }
    }

    public function getStatusPengerjaanHumanAttribute()
    {
        return match ($this->status_pengerjaan) {
            'berjalan' => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary">Berjalan</span>',
            'pending' => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-warning">Pending</span>',
            'selesai' => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success">Selesai</span>',
            default => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary">Berjalan</span>',
        };
    }

    public function dataHeaderProgramKerja($programKerjaId)
    {
        $dataProgramKerja = ProgramKerjaData::where('id', $programKerjaId)
            ->withCount('pekerjaan')
            ->with('totalBiaya', 'leader')
            ->first();

        return $dataProgramKerja;
    }

    public function pekerjaan()
    {
        return $this->hasMany(ProgramKerjaPekerjaan::class, 'program_kerja_id', 'id');
    }

    public function totalBiaya()
    {
        return $this->hasOne(ProgramKerjaBiaya::class, 'program_kerja_id', 'id');
    }

    public function instansi()
    {
        return $this->belongsTo(DataInstansi::class, 'instansi_id', 'id');
    }

    public function kategori()
    {
        return $this->belongsTo(MasterKategoriProgramKerja::class, 'kategori_id', 'id');
    }

    public function user()
    {
        return $this->belongsToMany(DataManajemen::class, 'program_kerja_user', 'program_kerja_id', 'manajemen_id')->using(ProgramKerjaUser::class);
    }

    public function leader()
    {
        return $this->belongsTo(DataManajemen::class, 'leader_id', 'id');
    }

    public function kpi()
    {
        return $this->belongsToMany(DataKpi::class, 'data_kpi_program_kerja', 'program_kerja_id', 'kpi_id')->using(DataKpiProgramKerja::class);
    }

    public function unitKerja()
    {
        return $this
            ->belongsToMany(MasterUnitKerja::class, 'program_kerja_unit_kerja', 'program_kerja_id', 'unit_kerja_id')
            ->withTimestamps()
            ->withPivot([
                'id',
            ])
            ->using(ProgramKerjaUnitKerja::class);
    }

    /**
     * Get all of the deployments for the ProgramKerja.
     */
    public function fileProgramKerja()
    {
        return $this->hasManyThrough(
            ProgramKerjaFile::class,
            ProgramKerjaPekerjaan::class,
            'program_kerja_id',
            'pekerjaan_id',
            'id',
            'id'
        );
    }

    public function scopeHitungPekerjaan($query, $now)
    {
        return $query->withCount([
            'pekerjaan as semuaPekerjaan' => function ($query) use ($now) {
                return $query;
            },
            'pekerjaan as dikerjakan' => function ($query) use ($now) {
                return $query->where('status_pekerjaan', 'on progress')
                    ->whereDate('batas_waktu', '>=', $now);
            },
            'pekerjaan as selesai' => function ($query) use ($now) {
                return $query->where('status_pekerjaan', 'done');
            },
            'pekerjaan as terlambat' => function ($query) use ($now) {
                return $query->where('status_pekerjaan', '!=', 'done')
                    ->whereDate('batas_waktu', '<', $now);
            },
            'pekerjaan as daftartunggu' => function ($query) use ($now) {
                return $query->whereIn('status_pekerjaan', ['list', 'open'])
                    ->whereDate('batas_waktu', '>=', $now);
            },
            'pekerjaan as ditunda' => function ($query) use ($now) {
                return $query->where('status_pekerjaan', 'hold')
                    ->whereDate('batas_waktu', '>=', $now);
            }
        ]);
    }

    public function ringkasanProgramKerja($programKerjaId, $now, $userLogin)
    {
        return $this::where('id', $programKerjaId)
            ->hitungPekerjaan($now)
            ->first();
    }

    public function kontribusiManajemen($programKerjaId, $now, $userLogin)
    {
        $result = $this::where('id', $programKerjaId)
            ->withCount(['user as totalManajemen'])
            ->with(['user' => function ($query) use ($now, $programKerjaId) {
                return $query
                    ->withCount([
                        'pekerjaanSaya as totalPekerjaan' => function ($query) use ($now, $programKerjaId) {
                            return $query->where('program_kerja_id', $programKerjaId);
                        },
                        'pekerjaanSaya as berjalan' => function ($query) use ($now, $programKerjaId) {
                            return $query->where('status_pekerjaan', '!=', 'done')
                                ->where('program_kerja_id', $programKerjaId)
                                ->whereDate('batas_waktu', '>=', $now);
                        },
                        'pekerjaanSaya as selesai' => function ($query) use ($now, $programKerjaId) {
                            return $query->where('status_pekerjaan', 'done')
                                ->where('program_kerja_id', $programKerjaId);
                        },
                        'pekerjaanSaya as terlambat' => function ($query) use ($now, $programKerjaId) {
                            return $query->where('status_pekerjaan', '!=', 'done')
                                ->where('program_kerja_id', $programKerjaId)
                                ->whereDate('batas_waktu', '<', $now);
                        },
                    ])
                    ->orderBy('totalPekerjaan', 'desc');
            }])
            ->first();

        if ($result && $result->relationLoaded('user')) {
            $result->setRelation('user', $result->user->take(3));
        }

        return $result;
    }

    public function rangkumanSemuaProgramKerja($filterTanggal = null)
    {
        if ($filterTanggal === null) {
            $filterTanggal = (new Helpers)->filterTanggal('01-01-' . date('Y') . ' - 31-12-' . date('Y'));
        }
        $mulai = $filterTanggal['mulai'];
        $selesai = $filterTanggal['selesai'];

        $data =  $this::select(DB::raw('
                                SUM(CASE
                                    WHEN status_pengerjaan = "berjalan" AND status_program_kerja = "aktif" THEN 1
                                    ELSE 0
                                END) AS "berjalan",
                                SUM(CASE
                                    WHEN status_pengerjaan = "pending" AND status_program_kerja = "aktif" THEN 1
                                    ELSE 0
                                END) AS "pending",
                                SUM(CASE
                                    WHEN status_pengerjaan = "selesai" AND status_program_kerja = "aktif" THEN 1
                                    ELSE 0
                                END) AS "selesai",
                                SUM(CASE
                                    WHEN status_program_kerja = "tidak" THEN 1
                                    ELSE 0
                                END) AS "tidak_aktif"
                            '))
            ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                return $query->whereDate('mulai_program_kerja', $mulai)->orWhereDate('batas_waktu', $mulai);
            }, function ($query)  use ($mulai, $selesai) {
                return $query->whereDate('batas_waktu', '>=', $mulai)
                    ->whereDate('mulai_program_kerja', '<=', $selesai);
            })
            ->first();

        $totalPekerjaan = $data->berjalan + $data->pending + $data->selesai + $data->tidak_aktif;

        return collect([
            'totalProgramKerja' => $totalPekerjaan,
            'progress' => $totalPekerjaan == 0 ? 0 : round(($data->selesai / ($totalPekerjaan)) * 100, 1),
            'berjalan' => $data->berjalan != null ? $data->berjalan : 0,
            'pending' => $data->pending != null ? $data->pending : 0,
            'selesai' => $data->selesai != null ? $data->selesai : 0,
            'tidak_aktif' => $data->tidak_aktif != null ? $data->tidak_aktif : 0
        ]);
    }

    public function totalBiayaSemuaProgramKerja($filterTanggal = null)
    {
        if ($filterTanggal === null) {
            $filterTanggal = (new Helpers)->filterTanggal('01-01-' . date('Y') . ' - 31-12-' . date('Y'));
        }
        $mulai = $filterTanggal['mulai'];
        $selesai = $filterTanggal['selesai'];

        $data = $this::leftJoin('program_kerja_biaya', function ($join) {
            $join->on('program_kerja_data.id', '=', 'program_kerja_biaya.program_kerja_id');
        })
            ->select(DB::raw('
                                    SUM(program_kerja_biaya.total_biaya) AS "biayaTotal",
                                    AVG(program_kerja_biaya.total_biaya) AS "biayaRata",
                                    MIN(program_kerja_biaya.total_biaya) AS "biayaTerendah",
                                    MAX(program_kerja_biaya.total_biaya) AS "biayaTertinggi"
                                '))
            ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                return $query->whereDate('mulai_program_kerja', $mulai)->orWhereDate('batas_waktu', $mulai);
            }, function ($query)  use ($mulai, $selesai) {
                return $query->whereDate('batas_waktu', '>=', $mulai)
                    ->whereDate('mulai_program_kerja', '<=', $selesai);
            })
            ->first();
        $helper = new Helpers;

        return collect([
            'biayaTotal' => $helper->formatRupiah($data->biayaTotal),
            'biayaTotalRaw' => $data->biayaTotal,
            'biayaRata' => $helper->formatRupiah($data->biayaRata),
            'biayaTerendah' => $helper->formatRupiah($data->biayaTerendah),
            'biayaTertinggi' => $helper->formatRupiah($data->biayaTertinggi)
        ]);
    }

    public function totalWaktuSemuaProgramKerja($filterTanggal)
    {
        $mulai = $filterTanggal['mulai'];
        $selesai = $filterTanggal['selesai'];

        $data = $this::select(DB::raw('
                                    MAX(DATEDIFF(batas_waktu, mulai_program_kerja)) AS terlama,
                                    MIN(DATEDIFF(batas_waktu, mulai_program_kerja)) AS palingCepat,
                                    AVG(DATEDIFF(batas_waktu, mulai_program_kerja)) AS rataWaktu
                                '))
            ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                return $query->whereDate('mulai_program_kerja', $mulai)->orWhereDate('batas_waktu', $mulai);
            }, function ($query)  use ($mulai, $selesai) {
                return $query->whereDate('batas_waktu', '>=', $mulai)
                    ->whereDate('mulai_program_kerja', '<=', $selesai);
            })
            ->first();

        return collect([
            'terlama' => $data->terlama ?? 0,
            'palingCepat' => $data->palingCepat ?? 0,
            'rataWaktu' => round((float) ($data->rataWaktu ?? 0), 0),
        ]);
    }

    public function rangkumanSemuaPekerjaan($filterTanggal)
    {
        $mulai = $filterTanggal['mulai'];
        $selesai = $filterTanggal['selesai'];

        $data = $this::leftJoin('program_kerja_pekerjaan', function ($join) {
            $join->on('program_kerja_data.id', '=', 'program_kerja_pekerjaan.program_kerja_id');
        })
            ->select(DB::raw('
                                    MIN(program_kerja_pekerjaan.biaya) AS "pekerjaanTermurah",
                                    MAX(program_kerja_pekerjaan.biaya) AS "pekerjaanTermahal",
                                    SUM(program_kerja_pekerjaan.biaya) AS "totalBiayaDigunakan",
                                    COUNT(program_kerja_pekerjaan.id) AS "totalPekerjaan",
                                    SUM(CASE
                                        WHEN program_kerja_pekerjaan.status_pekerjaan = "done" THEN 1
                                        ELSE 0
                                    END) AS "totalPekerjaanSelesai"
                                '))
            ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                return $query->whereDate('mulai_program_kerja', $mulai)->orWhereDate('program_kerja_data.batas_waktu', $mulai);
            }, function ($query)  use ($mulai, $selesai) {
                return $query->whereDate('program_kerja_data.batas_waktu', '>=', $mulai)
                    ->whereDate('mulai_program_kerja', '<=', $selesai);
            })
            ->first();

        $helper = new Helpers;

        return collect([
            'pekerjaanTermurah' => $helper->formatRupiah($data->pekerjaanTermurah),
            'pekerjaanTermahal' => $helper->formatRupiah($data->pekerjaanTermahal),
            'totalBiayaDigunakan' => $helper->formatRupiah($data->totalBiayaDigunakan),
            'totalBiayaDigunakanRaw' => $data->totalBiayaDigunakan,
            'totalPekerjaan' => $data->totalPekerjaan,
            'totalPekerjaanSelesai' => $data->totalPekerjaanSelesai
        ]);
    }

    public function dataProgramKerjaByMulaiPerBulan($filterTanggal)
    {
        $tahun = $filterTanggal['tahun'];

        return $this->select(DB::raw('
                                        SUM(CASE 
                                                WHEN MONTH(mulai_program_kerja) = 1 THEN 1
                                                ELSE 0
                                            END) AS Januari,
                                        SUM(CASE 
                                                WHEN MONTH(mulai_program_kerja) = 2 THEN 1
                                                ELSE 0
                                            END) AS Februari,
                                        SUM(CASE 
                                                WHEN MONTH(mulai_program_kerja) = 3 THEN 1
                                                ELSE 0
                                            END) AS Maret,
                                        SUM(CASE 
                                                WHEN MONTH(mulai_program_kerja) = 4 THEN 1
                                                ELSE 0
                                            END) AS April,
                                        SUM(CASE 
                                                WHEN MONTH(mulai_program_kerja) = 5 THEN 1
                                                ELSE 0
                                            END) AS Mei,
                                        SUM(CASE 
                                                WHEN MONTH(mulai_program_kerja) = 6 THEN 1
                                                ELSE 0
                                            END) AS Juni,
                                        SUM(CASE 
                                                WHEN MONTH(mulai_program_kerja) = 7 THEN 1
                                                ELSE 0
                                            END) AS Juli,
                                        SUM(CASE 
                                                WHEN MONTH(mulai_program_kerja) = 8 THEN 1
                                                ELSE 0
                                            END) AS Agustus,
                                        SUM(CASE 
                                                WHEN MONTH(mulai_program_kerja) = 9 THEN 1
                                                ELSE 0
                                            END) AS September,
                                        SUM(CASE 
                                                WHEN MONTH(mulai_program_kerja) = 10 THEN 1
                                                ELSE 0
                                            END) AS Oktober,
                                        SUM(CASE 
                                                WHEN MONTH(mulai_program_kerja) = 11 THEN 1
                                                ELSE 0
                                            END) AS November,
                                        SUM(CASE 
                                                WHEN MONTH(mulai_program_kerja) = 12 THEN 1
                                                ELSE 0
                                            END) AS Desember'))
            ->whereYear('mulai_program_kerja', $tahun)
            ->first();
    }
}
