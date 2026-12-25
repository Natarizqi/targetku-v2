<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Scopes\CheckInstansi;
use App\Models\Scopes\CheckInstansiNullScope;

class MasterKategoriProgramKerja extends Model
{
    use HasFactory;

    protected $table = 'master_kategori_program_kerja';

    protected $fillable = ['nama', 'warna', 'instansi_id'];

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

    public function instansi()
    {
        return $this->belongsTo(DataInstansi::class, 'instansi_id', 'id');
    }

    public function programKerja()
    {
        return $this->hasMany(ProgramKerjaData::class, 'kategori_id', 'id');
    }
}
