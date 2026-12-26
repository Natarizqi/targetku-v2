<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Scopes\CheckInstansi;
use App\Models\Scopes\CheckInstansiNullScope;

class MasterUnitKerja extends Model
{
    use HasFactory;

    protected $table = 'master_unit_kerja';

    protected $fillable = [
        'nama',
        'status',
        'instansi_id'
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope('cekStatus', function ($builder) {
            $builder->where('status', 'Y');
        });

        static::addGlobalScope(new CheckInstansi);
        static::addGlobalScope(new CheckInstansiNullScope);
    }

    /**
     * Relasi.
     *
     * @return \Illuminate\Http\Response
     */
    public function instansi()
    {
        return $this->belongsTo(DataInstansi::class, 'instansi_id', 'id');
    }

    public function manajemen()
    {
        return $this->hasMany(DataManajemen::class, 'unit_kerja_id', 'id');
    }

    public function programKerja()
    {
        return $this
            ->belongsToMany(ProgramKerjaData::class, 'program_kerja_unit_kerja', 'unit_kerja_id', 'program_kerja_id')
            ->withTimestamps()
            ->withPivot([
                'id',
            ])
            ->using(ProgramKerjaUnitKerja::class);
    }

    /**
     * Daftar Query.
     *
     * @return \Illuminate\Http\Response
     */

    /**
     * Daftar Accessor.
     *
     * @return \Illuminate\Http\Response
     */
}
