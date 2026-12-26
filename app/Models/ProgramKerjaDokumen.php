<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use App\Helpers\Helpers;

class ProgramKerjaDokumen extends Model
{
    public $pathDokumenPendukung = 'private/programKerja/dokumen/';

    use HasFactory;

    protected $table = 'program_kerja_pekerjaan_dokumen';

    protected $fillable = ['pekerjaan_id', 'nama_dokumen', 'type_dokumen', 'ukuran_dokumen'];

    public function pekerjaan()
    {
        return $this->belongsTo(ProgramKerjaPekerjaan::class, 'pekerjaan_id', 'id');
    }

    public function getDokumenPendukungDownloadAttribute()
    {
        $location = $this->pekerjaan_id;
        $filename = $this->nama_dokumen;

        $dokumenPendukungPath = $this->pathDokumenPendukung.$location.'/'.$filename;

        if (!(Storage::exists($dokumenPendukungPath))) {
            return null;
        }

        return $dokumenPendukungPath;
    }

    public function getUkuranDokumenHumanAttribute()
    {
        $helper = Helpers::instance();

        $ukuranFile = $helper->formatBytes($this->ukuran_dokumen);

        return $ukuranFile;
    }

    public function getCreatedAtHumanAttribute()
    {
        $createdAt = Carbon::parse($this->created_at)->diffForHumans();

        return $createdAt;
    }

    public function ringkasanDokumenPekerjaan($programKerjaId, $now, $userLogin)
    {
        // Dokumen Pendukung
        $data['dokumenPendukung'] = $this::whereHas('pekerjaan', function ($query) use ($programKerjaId) {
                                                            $query->where('program_kerja_id', $programKerjaId);
                                                        })
                                                        ->take(5)
                                                        ->get();

        $data['jumlahDokumen'] = $this::whereHas('pekerjaan', function ($query) use ($programKerjaId) {
                                                            $query->where('program_kerja_id', $programKerjaId);
                                                        })
                                                        ->count();

        return $data;
    }
}
