<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Helpers\Helpers;
use App\Libraries\FileStorageLibrary;

use Carbon\Carbon;

class PremiumBonusFile extends Model
{
    use HasFactory;

    public const PATH_LAMPIRAN = 'private/premium-bonus/lampiran/';

    public const PATH_LAMPIRAN_TEMP = 'private/premium-bonus/lampiran/temp/';

    public string $pathLampiran = self::PATH_LAMPIRAN;

    public string $pathLampiranTemp = self::PATH_LAMPIRAN_TEMP;

    protected $table = 'premium_bonus_file';

    protected $fillable = [
        'premium_bonus_id',
        'nama_dokumen',
        'type_dokumen',
        'ukuran_dokumen',
    ];

    public function premiumBonus()
    {
        return $this->belongsTo(PremiumBonus::class, 'premium_bonus_id', 'id');
    }

    public function getLampiranDownloadAttribute(): ?string
    {
        $dir = self::PATH_LAMPIRAN . $this->premium_bonus_id;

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

    public static function commitFromTemp(int $bonusId, ?string $tempFolder): bool
    {
        $committed = FileStorageLibrary::instance()->commitTempFolder(
            self::PATH_LAMPIRAN_TEMP,
            $tempFolder,
            self::PATH_LAMPIRAN . $bonusId
        );

        if ($committed === []) {
            return true;
        }

        $now = now();
        $rows = array_map(fn (array $file) => [
            'premium_bonus_id' => $bonusId,
            'nama_dokumen' => $file['filename'],
            'type_dokumen' => $file['extension'] ?: null,
            'ukuran_dokumen' => $file['size'],
            'created_at' => $now,
            'updated_at' => $now,
        ], $committed);

        return self::insert($rows);
    }

    public static function deleteAllFilesFor(int $bonusId): bool
    {
        return FileStorageLibrary::instance()->deleteDirectory(self::PATH_LAMPIRAN, $bonusId);
    }
}
