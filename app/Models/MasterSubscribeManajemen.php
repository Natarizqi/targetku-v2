<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterSubscribeManajemen extends Model
{
    use HasFactory;

    protected $table = 'master_subscribe_manajemen';

    protected $fillable = ['nama_paket', 'lama_masa_subscribe'];
}
