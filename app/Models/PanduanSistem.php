<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

use App\Helpers\Helpers;

class PanduanSistem extends Model
{
    public $pathFile = 'private/panduan-sistem/thumbnail/';
    public $pathFileTemp = 'private/panduan-sistem/thumbnail/temp/';

    use HasFactory;

    protected $table = 'panduan_sistem';

    protected $fillable = [
        'judul',
        'deskripsi',
        'nama_thumbnail',
        'type_thumbnail',
        'ukuran_thumbnail',
    ];

    /**
     * Relasi.
     *
     * @return \Illuminate\Http\Response
     */
    public function lampiranFile()
    {
        return $this->hasMany(PanduanSistemFile::class, 'panduan_sistem_id', 'id');
    }

    /**
     * Daftar Accessor.
     *
     * @return \Illuminate\Http\Response
     */
    public function getFileDownloadAttribute()
    {
        $location = $this->id;
        $filename = $this->nama_thumbnail;

        $filePath = $this->pathFile . '/' . $location . '/' . $filename;

        if (!(Storage::exists($filePath))) {
            return null;
        }

        return $filePath;
    }

    public function getUkuranFileHumanAttribute()
    {
        $helper = Helpers::instance();

        $ukuranFile = $helper->formatBytes($this->ukuran_thumbnail);

        return $ukuranFile;
    }

    public function getTanggalBonusAttribute()
    {
        $helper = Helpers::instance();

        if ($this->created_at == NULL) {
            return '-';
        } else {
            return $helper->convertTanggal($this->created_at, 'd-m-Y');
        }
    }

    public function getDeskripsiSingkatAttribute()
    {
        return substr($this->deskripsi, 0, 75);
    }

    /**
     * Daftar Query.
     *
     * @return \Illuminate\Http\Response
     */
    public function hapusFile($location, $filename)
    {
        $filePath = $this->pathFile . '/' . $location . '/' . $filename;

        if (!(Storage::exists($filePath))) {
            return [
                'code' => 400,
                'pesan' => 'File gagal dihapus'
            ];
        }

        $hapusFile = Storage::delete($filePath);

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

    public function simpanFile($id, $folderFileTemp)
    {
        $data = PanduanSistem::where('id', $id)->first();
        $dataTemp = $data;

        $folderFileTemp = $this->pathFileTemp . $folderFileTemp;
        $folderFile = $this->pathFile . '/' . $id . '/';

        $allFiles = Storage::files($folderFileTemp);

        // File
        $fileInfo = [];

        foreach ($allFiles as $item) {
            $explodeFile = explode('/', $item);

            PanduanSistem::where('id', $id)->update([
                'nama_thumbnail' => $explodeFile[5],
                'type_thumbnail' => null,
                'ukuran_thumbnail' => Storage::size($item),
            ]);

            if ($dataTemp->nama_thumbnail) {
                Storage::delete($folderFile . $dataTemp->nama_thumbnail);
                Storage::copy($item, $folderFile . $explodeFile[5]);
            } else {
                Storage::copy($item, $folderFile . $explodeFile[5]);
            }
        }

        return true;
    }
}
