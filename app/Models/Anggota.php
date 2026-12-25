<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota';

    protected $fillable = ['nama_anggota', 'instansi_id'];

    public function pekerjaan()
    {
        return $this->belongsToMany(ProgramKerjaPekerjaan::class, 'program_kerja_pekerjaan_anggota', 'anggota_id', 'pekerjaan_id')->using(ProgramKerjaPekerjaanAnggota::class);
    }

    public function scopeKontribusiAnggota($query, $programKerjaId, $now)
    {
        return $query->withCount([
            'pekerjaan as totalPekerjaan' => function ($query) use ($now, $programKerjaId) {
                return $query->where('program_kerja_id', $programKerjaId);
            },
            'pekerjaan as berjalan' => function ($query) use ($now, $programKerjaId) {
                return $query->where('status_pekerjaan', '!=', 'done')
                    ->where('program_kerja_id', $programKerjaId)
                    ->whereDate('batas_waktu', '>=', $now);
            },
            'pekerjaan as selesai' => function ($query) use ($now, $programKerjaId) {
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
}
