<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

use App\Helpers\Helpers;

class PremiumBonusFile extends Model
{
    public $pathLampiran = 'private/premium-bonus/lampiran/';
    public $pathLampiranTemp = 'private/premium-bonus/lampiran/temp/';


    use HasFactory;

    protected $table = 'premium_bonus_file';

    protected $fillable = [
        'premium_bonus_id',
        'nama_dokumen',
        'type_dokumen',
        'ukuran_dokumen'
    ];

    /**
     * Relasi.
     *
     * @return \Illuminate\Http\Response
     */
    public function premiumBonus()
    {
        return $this->belongsTo(PremiumBonus::class, 'premium_bonus_id', 'id');
    }

    /**
     * Daftar Accessor.
     *
     * @return \Illuminate\Http\Response
     */
    public function getLampiranDownloadAttribute()
    {
        $location = $this->premium_bonus_id;
        $filename = $this->nama_dokumen;

        $dokumenPath = $this->pathLampiran . $location . '/' . $filename;

        if (!(Storage::exists($dokumenPath))) {
            return null;
        }

        return $dokumenPath;
    }

    public function getUkuranDokumenHumanAttribute()
    {
        $helper = Helpers::instance();

        $ukuranFile = $helper->formatBytes($this->ukuran_dokumen);

        return $ukuranFile;
    }

    public function getCreatedAtHumanAttribute()
    {
        $createdAt = Carbon::parse($this->created_at)->diffForHumans();

        return $createdAt;
    }

    /**
     * Daftar Query.
     *
     * @return \Illuminate\Http\Response
     */
    public function hapusFileLampiranAll($location)
    {
        $filePath = $this->pathLampiran . '/' . $location;

        if (!(Storage::exists($filePath))) {
            return [
                'code' => 400,
                'pesan' => 'File gagal dihapus'
            ];
        }

        $hapusFile = Storage::deleteDirectory($filePath);

        if ($hapusFile) {
            return [
                'code' => 200,
                'pesan' => 'File berhasil dihapus'
            ];
        } else {
            return [
                'code' => 400,
                'pesan' => 'File gagal dihapus'
            ];
        }
    }

    public function simpanFileLampiran($id, $folderFileTemp)
    {
        $folderLampiranTemp = $this->pathLampiranTemp . $folderFileTemp;
        $folderLampiran = $this->pathLampiran . $id . '/';

        $allFiles = Storage::files($folderLampiranTemp);

        // File

        $fileInfo = [];

        foreach ($allFiles as $item) {
            $explodeFile = explode('/', $item);

            array_push($fileInfo, [
                'premium_bonus_id' => $id,
                'nama_dokumen' => $explodeFile[5],
                'type_dokumen' => null,
                'ukuran_dokumen' => Storage::size($item),
            ]);

            Storage::copy($item, $folderLampiran . $explodeFile[5]);
        }

        // Simpan Database
        $saveData = PremiumBonusFile::insert($fileInfo);

        return $saveData;
    }
}
