<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Scopes\CheckInstansi;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota';

    protected $fillable = [
        'nama_anggota',
        'instansi_id',
        'jabatan_id',
        'unit_kerja_id',
        'no_hp',
        'status',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new CheckInstansi);
    }

    public function instansi()
    {
        return $this->belongsTo(DataInstansi::class, 'instansi_id', 'id')->withoutGlobalScope('statusAktif');
    }

    public function jabatan()
    {
        return $this->belongsTo(MasterJabatan::class, 'jabatan_id', 'id')->withoutGlobalScope('cekStatus');
    }

    public function unitKerja()
    {
        return $this->belongsTo(MasterUnitKerja::class, 'unit_kerja_id', 'id')->withoutGlobalScope('cekStatus');
    }

    public function pekerjaan()
    {
        return $this->belongsToMany(ProgramKerjaPekerjaan::class, 'program_kerja_pekerjaan_anggota', 'anggota_id', 'pekerjaan_id')
            ->using(ProgramKerjaPekerjaanAnggota::class);
    }

    public function scopeKontribusiAnggota($query, $programKerjaId, $now)
    {
        return $query->withCount([
            'pekerjaan as totalPekerjaan' => function ($query) use ($programKerjaId) {
                return $query->where('program_kerja_id', $programKerjaId);
            },
            'pekerjaan as berjalan' => function ($query) use ($now, $programKerjaId) {
                return $query->where('status_pekerjaan', '!=', 'done')
                    ->where('program_kerja_id', $programKerjaId)
                    ->whereDate('batas_waktu', '>=', $now);
            },
            'pekerjaan as selesai' => function ($query) use ($programKerjaId) {
                return $query->where('status_pekerjaan', 'done')
                    ->where('program_kerja_id', $programKerjaId);
            },
            'pekerjaan as terlambat' => function ($query) use ($now, $programKerjaId) {
                return $query->where('status_pekerjaan', '!=', 'done')
                    ->where('program_kerja_id', $programKerjaId)
                    ->whereDate('batas_waktu', '<', $now);
            },
        ]);
    }

    public function scopeKontribusiSemua($query, string $now)
    {
        return $query->withCount([
            'pekerjaan as totalPekerjaan',
            'pekerjaan as berjalan' => fn ($q) => $q->where('status_pekerjaan', '!=', 'done')->whereDate('batas_waktu', '>=', $now),
            'pekerjaan as selesai' => fn ($q) => $q->where('status_pekerjaan', 'done'),
            'pekerjaan as terlambat' => fn ($q) => $q->where('status_pekerjaan', '!=', 'done')->whereDate('batas_waktu', '<', $now),
        ]);
    }
}
