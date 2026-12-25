<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ProgramKerjaBiaya extends Model
{
    use HasFactory;

    protected $table = 'program_kerja_biaya';

    protected $fillable = ['program_kerja_id', 'total_biaya', 'catatan'];
    
    public function getTotalBiayaFormatHumanAttribute()
    {
        return "Rp " . number_format($this->total_biaya,2,',','.');
    }
}
