<?php

namespace App\Models;

use App\Models\Scopes\CheckInstansi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class MasterAreaKinerjaUtama extends Model
{
    use HasFactory;

    protected $table = 'master_area_kinerja_utama';

    protected $fillable = [
        'nama',
        'instansi_id',
        'jenis_data',
        'tahun'
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope(new CheckInstansi);
    }

    public function instansi()
    {
        return $this->belongsTo(DataInstansi::class, 'instansi_id', 'id');
    }

    public function listNamaKpi()
    {
        return $this->hasMany(MasterNamaKpi::class, 'area_kinerja_utama_id', 'id');
    }

    public function dataKpi()
    {
        return $this->belongsTo(DataKpi::class, 'area_kinerja', 'id');
    }
}
