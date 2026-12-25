<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterJenisPekerjaan extends Model
{
    use HasFactory;

    protected $table = 'master_jenis_pekerjaan';

    protected $fillable = ['nama'];

    public function pekerjaanProker()
    {
        return $this->hasMany(ProgramKerjaPekerjaan::class, 'jenis_pekerjaan_id', 'id');
    }
}
