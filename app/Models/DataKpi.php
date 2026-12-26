<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Helpers\Helpers;
use App\Models\Scopes\CheckInstansi;
use App\Models\Scopes\CheckInstansiNullScope;

class DataKpi extends Model
{
    use HasFactory;

    protected $table = "data_kpi";

    protected $fillable = [
        'instansi_id',
        'area_kinerja',
        'nama',
        'target',
        'tahun',
        'bobot',
        'pembanding_id',
        'unit_pengukuran_id',
        'realisasi',
        'skor_akhir'
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope(new CheckInstansi);
        static::addGlobalScope(new CheckInstansiNullScope);
    }

    public function getTargetHumanAttribute()
    {
        return $this->target . '%';
    }

    public function getPembandingKpiAttribute()
    {
        $help = Helpers::instance();
        $pembanding = $help->mappingPembandingKpi();

        return $pembanding->where('id', $this->pembanding_id)->first()['code'];
    }

    public function getPengukuranKpiAttribute()
    {
        $help = Helpers::instance();
        $pengukuran = $help->mappingUnitPengukuranKpi();

        return $pengukuran->where('id', $this->unit_pengukuran_id)->first()['code'];
    }

    public function scopeHitungProgramKerjaKpi($query, $now)
    {
        return $query->withCount([
            'programKerja as totalProgramKerja',
            'programKerja as programKerjaSelesai' => function ($query) use ($now) {
                return $query->where('status_pengerjaan', 'selesai')
                    ->where('status_program_kerja', 'aktif');
            },
            'programKerja as programKerjaBerjalan' => function ($query) use ($now) {
                return $query->where('status_pengerjaan', 'berjalan')
                    ->where('status_program_kerja', 'aktif')
                    ->whereDate('batas_waktu', '>=', $now);
            },
            'programKerja as programKerjaPending' => function ($query) use ($now) {
                return $query->where('status_pengerjaan', 'pending')
                    ->where('status_program_kerja', 'aktif')
                    ->whereDate('batas_waktu', '>=', $now);
            },
            'programKerja as programKerjaTerlambat' => function ($query) use ($now) {
                return $query->where('status_pengerjaan', '!=', 'selesai')
                    ->where('status_program_kerja', 'aktif')
                    ->whereDate('batas_waktu', '<', $now);
            },
            'programKerja as programKerjaTidakAktif' => function ($query) use ($now) {
                return $query->where('status_program_kerja', 'tidak');
            },
        ]);
    }

    public function scopeHitungTotalBiayaKpi($query)
    {
        return $query->with(['programKerja' => function ($query) {
            return $query->withSum('pekerjaan as total_biaya_pekerjaan', 'biaya')
                ->with('totalBiaya');
        }]);
    }

    public function instansi()
    {
        return $this->belongsTo(DataInstansi::class, 'instansi_id', 'id');
    }

    public function programKerja()
    {
        return $this->belongsToMany(ProgramKerjaData::class, 'data_kpi_program_kerja', 'kpi_id', 'program_kerja_id')->using(DataKpiProgramKerja::class);
    }

    public function kpiPekerjaan()
    {
        return $this->hasMany(ProgramKerjaPekerjaan::class, 'kpi_id', 'id');
    }

    public function areaKinerjaUtama()
    {
        return $this->belongsTo(MasterAreaKinerjaUtama::class, 'area_kinerja', 'id');
    }

    public function namaKpi()
    {
        return $this->belongsTo(MasterNamaKpi::class, 'nama', 'id');
    }

    public function progressKpi($totalProgramKerja, $programKerjaSelesai)
    {
        if ($totalProgramKerja != 0) {
            $dataProgress = round(($programKerjaSelesai / $totalProgramKerja) * 100, 1);
        } else {
            $dataProgress = 0;
        }

        return $dataProgress;
    }

    public function totalBiayaKpi($dataProgramKerja)
    {
        $help = Helpers::instance();

        $digunakan = $dataProgramKerja->sum('total_biaya_pekerjaan');

        $biayaTotal = $dataProgramKerja->sum(function ($biaya) {
            return $biaya->totalBiaya?->total_biaya ?? 0;
        });

        if ($biayaTotal != 0) {
            $biayaDigunakan = round(($digunakan / $biayaTotal) * 100, 1);
        } else {
            $biayaDigunakan = 0;
        }

        return [
            'biayaDigunakan' => $biayaDigunakan,
            'biayaPekerjaan' => $help->formatRupiah($digunakan),
            'totalBiaya' => $help->formatRupiah($biayaTotal)
        ];
    }

    public function hitungSkorAkhir($bobot, $skor)
    {
        return round(($bobot * $skor) / 100, 0);
    }
}
