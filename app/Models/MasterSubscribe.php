<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterSubscribe extends Model
{
    use HasFactory;

    protected $table = 'master_subscribe';

    protected $fillable = ['nama_paket', 'lama_masa_subscribe'];

    public function instansi()
    {
        return $this->hasMany(DataInstansi::class, 'subscribe_id', 'id')->withoutGlobalScope('statusAktif');
    }
}
