<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Concerns\BelongsToTenant;
use App\Models\Scopes\CheckInstansiNullScope;

class MasterJabatan extends Model
{
    use BelongsToTenant;
    use HasFactory;

    protected $table = 'master_jabatan_pegawai';

    protected $fillable = [
        'nama',
        'status',
        'instansi_id',
    ];

    protected static function booted()
    {
        static::addGlobalScope('cekStatus', function ($builder) {
            $builder->where($builder->qualifyColumn('status'), 'Y');
        });

        static::addGlobalScope(new CheckInstansiNullScope);
    }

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
}
