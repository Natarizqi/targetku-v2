<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Concerns\BelongsToTenantViaParent;

class ProgramKerjaBiaya extends Model
{
    use BelongsToTenantViaParent;
    use HasFactory;

    protected $table = 'program_kerja_biaya';

    protected $fillable = ['program_kerja_id', 'total_biaya', 'catatan'];

    public function tenantParentRelation(): string
    {
        return 'programKerja';
    }

    public function programKerja()
    {
        return $this->belongsTo(ProgramKerjaData::class, 'program_kerja_id', 'id');
    }

    public function getTotalBiayaFormatHumanAttribute()
    {
        return 'Rp ' . number_format($this->total_biaya, 2, ',', '.');
    }
}
