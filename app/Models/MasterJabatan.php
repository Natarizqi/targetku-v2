<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Scopes\CheckInstansi;
use App\Models\Scopes\CheckInstansiNullScope;

class MasterJabatan extends Model
{
    use HasFactory;

    protected $table = 'master_jabatan_pegawai';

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

    public function dataPegawai()
    {
        return $this->hasMany(DataManajemen::class, 'jabatan', 'id');
    }

    public function manajemen()
    {
        return $this->hasMany(DataManajemen::class, 'jabatan', 'id');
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
