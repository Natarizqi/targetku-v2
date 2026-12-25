<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\CheckAksesPekerjaan;
use Carbon\Carbon;

class ProgramKerjaPekerjaan extends Model
{
    use HasFactory;

    protected $table = 'program_kerja_pekerjaan';

    protected $fillable = [
        'program_kerja_id',
        'judul',
        'batas_waktu',
        'catatan',
        'prioritas_id',
        'jenis_pekerjaan_id',
        'biaya',
        'anggaran',
        'status_pekerjaan',
        'leader_id',
        'status_validasi',
        'validator_id',
        'waktu_validasi',
        'forum_id',
        'kpi_id'
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope(new CheckAksesPekerjaan);
    }

    public function getBatasWaktuFormAttribute()
    {
        return Carbon::parse($this->batas_waktu)->format('Y-m-d H:i');
    }

    public function getBatasWaktuHumanAttribute()
    {
        return Carbon::parse($this->batas_waktu)->format('d-m-Y');
    }

    public function getCheckPekerjaanTerlambatAttribute()
    {
        if ((strtotime($this->batas_waktu) < strtotime(date('Y-m-d'))) && $this->status_pekerjaan != 'done') {
            return '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-destructive">Terlambat</span>';
        }

        return null;
    }

    public function getBiayaFormatHumanAttribute()
    {
        return 'Rp ' . number_format((float) ($this->biaya ?? 0), 2, ',', '.');
    }

    public function getAnggaranFormatHumanAttribute()
    {
        return 'Rp ' . number_format((float) ($this->anggaran ?? 0), 2, ',', '.');
    }

    public function getStatusPekerjaanFormAttribute()
    {
        switch ($this->status_pekerjaan) {
            case 'list':
                return '1';
                break;
            case 'open':
                return '2';
                break;
            case 'on progress':
                return '3';
                break;
            case 'done':
                return '4';
                break;
            case 'hold':
                return '5';
                break;
            default:
                return '1';
        }
    }
    public function getStatusPekerjaanHumanAttribute()
    {
        return match ($this->status_pekerjaan) {
            'list' => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-secondary">Daftar Tunggu</span>',
            'open' => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-mono">Pekerjaan Bisa Dimulai</span>',
            'on progress' => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary">Sedang Dikerjakan</span>',
            'done' => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success">Selesai</span>',
            'hold' => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-warning">Ditunda</span>',
            default => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-secondary">Daftar Tunggu</span>',
        };
    }

    public function getTotalBiayaPekerjaan($programKerjaId)
    {
        $total = $this->where('program_kerja_id', $programKerjaId)->sum('biaya');

        return [
            'nonFormat' => $total,
            'format' => "Rp " . number_format($total, 2, ',', '.')
        ];
    }

    public function getTotalAnggaranPekerjaan($programKerjaId)
    {
        $total = $this->where('program_kerja_id', $programKerjaId)->sum('anggaran');

        return [
            'nonFormat' => $total,
            'format' => "Rp " . number_format($total, 2, ',', '.')
        ];
    }

    public function prioritas()
    {
        return $this->belongsTo(MasterPrioritasPekerjaan::class, 'prioritas_id', 'id');
    }

    public function leader()
    {
        return $this->belongsTo(DataManajemen::class, 'leader_id', 'id');
    }

    public function jenisPekerjaan()
    {
        return $this->belongsTo(MasterJenisPekerjaan::class, 'jenis_pekerjaan_id', 'id');
    }

    public function kpiPekerjaan()
    {
        return $this->belongsTo(DataKpi::class, 'kpi_id', 'id');
    }

    public function filePendukung()
    {
        return $this->hasMany(ProgramKerjaDokumen::class, 'pekerjaan_id', 'id');
    }

    public function forum()
    {
        return $this->belongsTo(Forum::class, 'forum_id', 'id');
    }

    public function pekerjaanSaya($programKerjaId, $now, $userLogin)
    {
        return $this::where('program_kerja_id', $programKerjaId)
            ->with('leader')
            ->take(4)
            ->get();
    }

    public function programKerja()
    {
        return $this->belongsTo(ProgramKerjaData::class, 'program_kerja_id', 'id');
    }

    public function anggota()
    {
        return $this->belongsToMany(Anggota::class, 'program_kerja_pekerjaan_anggota', 'pekerjaan_id', 'anggota_id')->using(ProgramKerjaPekerjaanAnggota::class);
    }
}
