<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrupPermission extends Model
{
    use HasFactory;

    protected $table = 'grup_permission';

    protected $fillable = ['name'];

    public function permissions()
    {
        return $this->hasMany(Permission::class, 'grup_permission_id', 'id');
    }
}
