<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Concerns\BelongsToTenantViaParent;

class MasterNamaKpi extends Model
{
    use BelongsToTenantViaParent;
    use HasFactory;

    protected $table = 'master_nama_kpi';

    protected $fillable = [
        'nama',
        'area_kinerja_utama_id',
    ];

    public function tenantParentRelation(): string
    {
        return 'areaKinerjaUtama';
    }

    public function areaKinerjaUtama()
    {
        return $this->belongsTo(MasterAreaKinerjaUtama::class, 'area_kinerja_utama_id', 'id');
    }

    public function dataKpi()
    {
        return $this->hasMany(DataKpi::class, 'nama', 'id');
    }
}
