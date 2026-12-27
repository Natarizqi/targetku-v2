<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Concerns\BelongsToTenant;

class DataInstansiSubscribeLog extends Model
{
    use BelongsToTenant;
    use HasFactory;

    protected $table = 'data_instansi_subscribe_logs';

    protected $fillable = [
        'instansi_id',
        'subscribe_id',
        'nama_paket',
        'lama_hari',
        'mode',
        'expired_sebelum',
        'expired_sesudah',
        'catatan',
        'created_by',
    ];

    protected $casts = [
        'expired_sebelum' => 'date',
        'expired_sesudah' => 'date',
    ];

    public function instansi()
    {
        return $this->belongsTo(DataInstansi::class, 'instansi_id', 'id')->withoutGlobalScope('statusAktif');
    }

    public function paket()
    {
        return $this->belongsTo(MasterSubscribe::class, 'subscribe_id', 'id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function getModeLabelAttribute(): string
    {
        return match ($this->mode) {
            'aktivasi' => 'Aktivasi Awal',
            'reset' => 'Mulai Baru',
            default => 'Perpanjangan',
        };
    }

    public function getModeBadgeAttribute(): string
    {
        return match ($this->mode) {
            'aktivasi' => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success">Aktivasi Awal</span>',
            'reset' => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-warning">Mulai Baru</span>',
            default => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary">Perpanjangan</span>',
        };
    }
}
