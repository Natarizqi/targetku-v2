<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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
        $now = date('Y-m-d');

        if ((strtotime($this->batas_waktu) < strtotime(date('Y-m-d'))) && $this->status_pekerjaan != 'done') {
            return '<span class="badge badge-danger">Terlambat</span>';
        } else {
            return null;
        }
    }

    public function getBiayaFormatHumanAttribute()
    {
        return "Rp " . number_format($this->biaya, 2, ',', '.');
    }

    public function getAnggaranFormatHumanAttribute()
    {
        return "Rp " . number_format($this->anggaran, 2, ',', '.');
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
        switch ($this->status_pekerjaan) {
            case 'list':
                return '<span class="badge badge-secondary badge-lg">Daftar Tunggu</span>';
                break;
            case 'open':
                return '<span class="badge badge-dark badge-lg">Pekerjaan Bisa Dimulai</span>';
                break;
            case 'on progress':
                return '<span class="badge badge-primary badge-lg">Sedang Dikerjakan</span>';
                break;
            case 'done':
                return '<span class="badge badge-success badge-lg">Selesai</span>';
                break;
            case 'hold':
                return '<span class="badge badge-warning badge-lg">Ditunda</span>';
                break;
            default:
                return '<span class="badge badge-secondary badge-lg">Daftar Tunggu</span>';
        }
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
