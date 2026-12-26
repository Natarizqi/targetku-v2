<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Helpers\Helpers;
use App\Libraries\FileStorageLibrary;

use Carbon\Carbon;

class PanduanSistemFile extends Model
{
    use HasFactory;

    public const PATH_LAMPIRAN = 'private/panduan-sistem/lampiran/';

    public const PATH_LAMPIRAN_TEMP = 'private/panduan-sistem/lampiran/temp/';

    public string $pathLampiran = self::PATH_LAMPIRAN;

    public string $pathLampiranTemp = self::PATH_LAMPIRAN_TEMP;

    protected $table = 'panduan_sistem_file';

    protected $fillable = [
        'panduan_sistem_id',
        'nama_dokumen',
        'type_dokumen',
        'ukuran_dokumen',
    ];

    public function panduanSistem()
    {
        return $this->belongsTo(PanduanSistem::class, 'panduan_sistem_id', 'id');
    }

    public function getLampiranDownloadAttribute(): ?string
    {
        $dir = self::PATH_LAMPIRAN . $this->panduan_sistem_id;

        return FileStorageLibrary::instance()->exists($dir, $this->nama_dokumen)
            ? $dir . '/' . $this->nama_dokumen
            : null;
    }

    public function getUkuranDokumenHumanAttribute(): string
    {
        return Helpers::instance()->formatBytes($this->ukuran_dokumen);
    }

    public function getCreatedAtHumanAttribute(): string
    {
        return Carbon::parse($this->created_at)->diffForHumans();
    }

    public static function commitFromTemp(int $panduanId, ?string $tempFolder): bool
    {
        $committed = FileStorageLibrary::instance()->commitTempFolder(
            self::PATH_LAMPIRAN_TEMP,
            $tempFolder,
            self::PATH_LAMPIRAN . $panduanId
        );

        if ($committed === []) {
            return true;
        }

        $now = now();
        $rows = array_map(fn (array $file) => [
            'panduan_sistem_id' => $panduanId,
            'nama_dokumen' => $file['filename'],
            'type_dokumen' => $file['extension'] ?: null,
            'ukuran_dokumen' => $file['size'],
            'created_at' => $now,
            'updated_at' => $now,
        ], $committed);

        return self::insert($rows);
    }

    public static function deleteAllFilesFor(int $panduanId): bool
    {
        return FileStorageLibrary::instance()->deleteDirectory(self::PATH_LAMPIRAN, $panduanId);
    }
}
