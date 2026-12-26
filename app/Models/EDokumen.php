<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

use App\Helpers\Helpers;
use App\Models\Scopes\CheckInstansi;

class EDokumen extends Model
{
    public $pathLampiran = 'private/e-dokumen/lampiran';
    public $pathLampiranTemp = 'private/e-dokumen/lampiran/temp/';

    use HasFactory;

    protected $table = 'e_dokumen';

    protected $fillable = [
        'nama',
        'instansi_id',
        'nama_dokumen',
        'type_dokumen',
        'ukuran_dokumen'
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function staticMode()
    {
        return [
            'mode' => 'E_Dokumen'
        ];
    }

    protected static function booted()
    {
        static::addGlobalScope(new CheckInstansi);
        //static::addGlobalScope(new CheckInstansiNullScope);
    }

    /**
     * Relasi.
     *
     * @return \Illuminate\Http\Response
     */
    public function instansi()
    {
        return $this->belongsTo(DataInstansi::class, 'instansi_id', 'id');
    }

    /**
     * Daftar Query.
     *
     * @return \Illuminate\Http\Response
     */
    public function hapusLampiran($location, $filename)
    {
        $lampiranPath = $this->pathLampiran . '/' . $location . '/' . $filename;

        if (!(Storage::exists($lampiranPath))) {
            return [
                'code' => 200,
                'pesan' => 'Lampiran gagal dihapus'
            ];
        }

        $hapusLampiran = Storage::delete($lampiranPath);

        if ($hapusLampiran) {
            return [
                'code' => 200,
                'pesan' => 'Lampiran berhasil dihapus'
            ];
        } else {
            return [
                'code' => 400,
                'pesan' => 'Lampiran gagal dihapus'
            ];
        }
    }

    /**
     * Daftar Accessor.
     *
     * @return \Illuminate\Http\Response
     */
    public function getLampiranDownloadAttribute()
    {
        $location = $this->id;
        $filename = $this->nama_dokumen;

        $dokumenPath = $this->pathLampiran . '/' . $location . '/' . $filename;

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

    public function simpanFileLampiran($id, $folderFileTemp)
    {
        if (empty($folderFileTemp)) {
            return true;
        }

        $dataStrTemp = EDokumen::where('id', $id)->first();
        if (! $dataStrTemp) {
            return false;
        }

        $folderLampiranTemp = $this->pathLampiranTemp . $folderFileTemp;
        $folderLampiran = $this->pathLampiran . '/' . $id . '/';

        $allFiles = Storage::files($folderLampiranTemp);

        foreach ($allFiles as $item) {
            $filename = basename($item);
            $ext = strtolower((string) pathinfo($filename, PATHINFO_EXTENSION));

            if ($dataStrTemp->nama_dokumen && Storage::exists($folderLampiran . $dataStrTemp->nama_dokumen)) {
                Storage::delete($folderLampiran . $dataStrTemp->nama_dokumen);
            }

            Storage::copy($item, $folderLampiran . $filename);

            EDokumen::where('id', $id)->update([
                'nama_dokumen' => $filename,
                'type_dokumen' => $ext ?: null,
                'ukuran_dokumen' => Storage::size($item),
            ]);
        }

        if (Storage::exists($folderLampiranTemp)) {
            Storage::deleteDirectory($folderLampiranTemp);
        }

        return true;
    }
}
