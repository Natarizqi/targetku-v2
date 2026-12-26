<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Helpers\Helpers;
use App\Libraries\FileStorageLibrary;

use App\Models\Scopes\CheckInstansi;

class EDokumen extends Model
{
    use HasFactory;

    public const PATH_LAMPIRAN = 'private/e-dokumen/lampiran/';

    public const PATH_LAMPIRAN_TEMP = 'private/e-dokumen/lampiran/temp/';

    public string $pathLampiran = self::PATH_LAMPIRAN;

    public string $pathLampiranTemp = self::PATH_LAMPIRAN_TEMP;

    protected $table = 'e_dokumen';

    protected $fillable = [
        'nama',
        'instansi_id',
        'nama_dokumen',
        'type_dokumen',
        'ukuran_dokumen',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new CheckInstansi);
    }

    public function instansi()
    {
        return $this->belongsTo(DataInstansi::class, 'instansi_id', 'id');
    }

    public function getLampiranDownloadAttribute(): ?string
    {
        $dir = self::PATH_LAMPIRAN . $this->id;

        return FileStorageLibrary::instance()->exists($dir, $this->nama_dokumen)
            ? $dir . '/' . $this->nama_dokumen
            : null;
    }

    public function getUkuranDokumenHumanAttribute(): string
    {
        return Helpers::instance()->formatBytes($this->ukuran_dokumen);
    }

    public function getEkstensiAttribute(): string
    {
        if (! empty($this->type_dokumen)) {
            return strtoupper(ltrim((string) $this->type_dokumen, '.'));
        }

        if (! empty($this->nama_dokumen)) {
            $ext = pathinfo((string) $this->nama_dokumen, PATHINFO_EXTENSION);

            if ($ext !== '') {
                return strtoupper($ext);
            }
        }

        return 'FILE';
    }

    public function commitLampiran(?string $tempFolder): bool
    {
        $committed = FileStorageLibrary::instance()->commitTempFolder(
            self::PATH_LAMPIRAN_TEMP,
            $tempFolder,
            self::PATH_LAMPIRAN . $this->id,
            true,
            $this->nama_dokumen
        );

        if ($committed === []) {
            return false;
        }

        $latest = end($committed);

        return $this->update([
            'nama_dokumen' => $latest['filename'],
            'type_dokumen' => $latest['extension'] ?: null,
            'ukuran_dokumen' => $latest['size'],
        ]);
    }

    public function deleteLampiranFile(): bool
    {
        return FileStorageLibrary::instance()->deletePermanent(self::PATH_LAMPIRAN . $this->id, $this->nama_dokumen);
    }
}
