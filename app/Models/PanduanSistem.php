<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Helpers\Helpers;
use App\Libraries\FileStorageLibrary;

class PanduanSistem extends Model
{
    use HasFactory;

    public string $pathFile = 'private/panduan-sistem/thumbnail/';

    public string $pathFileTemp = 'private/panduan-sistem/thumbnail/temp/';

    protected $table = 'panduan_sistem';

    protected $fillable = [
        'judul',
        'deskripsi',
        'nama_thumbnail',
        'type_thumbnail',
        'ukuran_thumbnail',
    ];

    public function lampiranFile()
    {
        return $this->hasMany(PanduanSistemFile::class, 'panduan_sistem_id', 'id');
    }

    public function getFileDownloadAttribute(): ?string
    {
        $dir = $this->pathFile . $this->id;

        return FileStorageLibrary::instance()->exists($dir, $this->nama_thumbnail)
            ? $dir . '/' . $this->nama_thumbnail
            : null;
    }

    public function getUkuranFileHumanAttribute(): string
    {
        return Helpers::instance()->formatBytes($this->ukuran_thumbnail);
    }

    public function getTanggalBonusAttribute(): string
    {
        if ($this->created_at === null) {
            return '-';
        }

        return Helpers::instance()->convertTanggal($this->created_at, 'd-m-Y');
    }

    public function getDeskripsiSingkatAttribute(): string
    {
        return substr((string) $this->deskripsi, 0, 75);
    }

    public function commitThumbnail(?string $tempFolder): bool
    {
        $committed = FileStorageLibrary::instance()->commitTempFolder(
            $this->pathFileTemp,
            $tempFolder,
            $this->pathFile . $this->id,
            true,
            $this->nama_thumbnail
        );

        if ($committed === []) {
            return false;
        }

        $latest = end($committed);

        return $this->update([
            'nama_thumbnail' => $latest['filename'],
            'type_thumbnail' => $latest['extension'] ?: null,
            'ukuran_thumbnail' => $latest['size'],
        ]);
    }

    public function deleteThumbnailFile(): bool
    {
        return FileStorageLibrary::instance()->deletePermanent($this->pathFile . $this->id, $this->nama_thumbnail);
    }
}
