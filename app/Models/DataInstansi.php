<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

use App\Models\Scopes\CheckInstansi;

class DataInstansi extends Model
{
    use HasFactory;

    public string $pathLogo = 'public/instansi/logo/';

    protected $table = 'data_instansi';

    protected $fillable = [
        'nama_instansi',
        'kode_instansi',
        'alamat',
        'email',
        'telepon',
        'status',
        'status_reg',
        'expired_date',
        'subscribe_id',
        'surat_pernyataan',
        'logo_instansi',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('statusAktif', function ($builder) {
            $builder->where($builder->qualifyColumn('status'), 'Y');
        });

        static::addGlobalScope(new CheckInstansi);
    }

    public function tenantColumn(): string
    {
        return 'id';
    }

    // -------------------------------------------------------------------------
    // Relasi
    // -------------------------------------------------------------------------

    public function user()
    {
        return $this->morphOne(User::class, 'user');
    }

    public function manajemen()
    {
        return $this->hasMany(DataManajemen::class, 'instansi_id', 'id');
    }

    public function programKerja()
    {
        return $this->hasMany(ProgramKerjaData::class, 'instansi_id', 'id');
    }

    public function paketSubscribe()
    {
        return $this->belongsTo(MasterSubscribe::class, 'subscribe_id', 'id');
    }

    public function subscribeLogs()
    {
        return $this->hasMany(DataInstansiSubscribeLog::class, 'instansi_id', 'id')->latest('id');
    }

    // -------------------------------------------------------------------------
    // Accessors
    // -------------------------------------------------------------------------

    public function getGambarBase64AvaAttribute(): ?string
    {
        if (! $this->logo_instansi || ! Storage::exists($this->pathLogo . $this->logo_instansi)) {
            return null;
        }

        $file = Storage::get($this->pathLogo . $this->logo_instansi);

        return $file ? base64_encode($file) : null;
    }

    // -------------------------------------------------------------------------
    // Query Helpers
    // -------------------------------------------------------------------------

    public function semuaInstansi()
    {
        return collect([
            'daftarInstansi' => $this->take(6)->pluck('nama_instansi'),
            'jumlahInstansi' => $this->count(),
        ]);
    }
}
