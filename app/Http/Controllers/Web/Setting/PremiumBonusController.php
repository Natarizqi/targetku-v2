<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Helpers\Helpers;
use App\Http\Requests\Setting\FileImageUpload;
use App\Http\Requests\Setting\PremiumBonusRequest;

use App\Models\PremiumBonus;
use App\Models\PremiumBonusFile;

class PremiumBonusController extends Controller
{
    public $pathFile = 'private/premium-bonus/thumbnail/';

    public $pathFileTemp = 'private/premium-bonus/thumbnail/temp/';

    public $helpers;

    public $premiumBonus;

    public $premiumBonusFile;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
        $this->premiumBonus = new PremiumBonus;
        $this->premiumBonusFile = new PremiumBonusFile;
    }

    public function index()
    {
        return view('contents.setting.premiumBonus.index');
    }

    public function store(PremiumBonusRequest $request)
    {
        $saveData = DB::transaction(function () use ($request) {
            $item = PremiumBonus::create([
                'judul' => $request->get('judulBonus'),
                'deskripsi' => $request->get('deskripsiBonus'),
                'unggulan' => $request->get('unggulanType'),
            ]);
            $this->premiumBonus->simpanFile($item->id, $request->get('folderFile'));
            $this->premiumBonusFile->simpanFileLampiran($item->id, $request->get('folderLampiran'));

            return $item;
        });

        return $saveData
            ? $this->helpers->retunJson(200, 'Data Premium Bonus Berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Data Premium Bonus Gagal ditambahkan');
    }

    public function edit($id)
    {
        $premiumBonus = PremiumBonus::where('id', $id)
            ->first();

        if ($premiumBonus == null) {
            return $this->helpers->retunJson(404, 'Data Premium Bonus tidak ditemukan');
        }

        $dataPremiumBonus = [
            'judulBonus' => $premiumBonus->judul,
            'deskripsiBonus' => $premiumBonus->deskripsi,
            'unggulanType' => $premiumBonus->unggulan,
        ];

        return $this->helpers->retunJson(200, 'Data Premium Bonus ditemukan', $dataPremiumBonus);
    }

    public function update(PremiumBonusRequest $request, $id)
    {
        $data = PremiumBonus::find($id);

        if (! $data) {
            return $this->helpers->retunJson(404, 'Data Premium Bonus tidak ditemukan');
        }

        $saveData = DB::transaction(function () use ($data, $request, $id) {
            $updated = $data->update([
                'judul' => $request->get('judulBonus'),
                'deskripsi' => $request->get('deskripsiBonus'),
                'unggulan' => $request->get('unggulanType'),
            ]);
            $this->premiumBonus->simpanFile($id, $request->get('folderFile'));
            $this->premiumBonusFile->simpanFileLampiran($id, $request->get('folderLampiran'));

            return $updated;
        });

        return $saveData
            ? $this->helpers->retunJson(200, 'Data Premium Bonus Berhasil diupdate')
            : $this->helpers->retunJson(400, 'Data Premium Bonus Gagal diupdate');
    }

    public function destroy($id)
    {
        $premiumBonus = PremiumBonus::with('lampiranFile')->find($id);

        if (! $premiumBonus) {
            return $this->helpers->retunJson(404, 'Data Premium Bonus tidak ditemukan');
        }

        $recordId = $premiumBonus->id;
        $thumb = $premiumBonus->nama_thumbnail;
        $hasLampiran = $premiumBonus->lampiranFile->isNotEmpty();

        DB::transaction(fn () => $premiumBonus->delete());

        if ($thumb !== null) {
            $this->premiumBonus->hapusFile($recordId, $thumb);
        }

        if ($hasLampiran) {
            $this->premiumBonusFile->hapusFileLampiranAll($recordId);
        }

        return $this->helpers->retunJson(200, 'Data Premium Bonus Berhasil dihapus');
    }

    public function uploadFile(FileImageUpload $request)
    {
        // Temp Folder
        $tempFolder = $request->get('folderFile');
        $originalName = $request->file('file-upload')->getClientOriginalName();

        $filename = Str::random(15) . '-' . $originalName;

        $request->file('file-upload')->storeAs($this->pathFileTemp . $tempFolder . '/', $filename);

        return $this->helpers->retunJson(200, 'File Thumbnail berhasil diupload', ['filename' => $filename]);
    }

    public function hapusFile(Request $request)
    {
        $urlFile = $request->get('filename');
        $folderFileTemp = $request->get('folderFile');

        $folderFileTemp = $this->pathFileTemp . $folderFileTemp . '/' . $urlFile;

        if (! (Storage::exists($folderFileTemp))) {
            return $this->helpers->retunJson(400, 'File Thumbnail gagal dihapus');
        }

        $hapusFolderTemp = Storage::delete($folderFileTemp);

        // Hapus Folder Jika Kosong
        $semuaFile = Storage::files($this->pathFileTemp . $folderFileTemp);

        if (count($semuaFile) == 0) {
            Storage::deleteDirectory($this->pathFileTemp . $folderFileTemp);
        }

        return $hapusFolderTemp
            ? $this->helpers->retunJson(200, 'File Thumbnail berhasil dihapus', ['filename' => $urlFile])
            : $this->helpers->retunJson(400, 'File Thumbnail gagal dihapus', ['filename' => $urlFile]);
    }

    public function hapusFileMain($premiumBonusId)
    {
        $itemModul = $premiumBonusId;

        // Cek DB
        $premiumBonus = PremiumBonus::find($itemModul);

        if ($premiumBonus == null) {
            return $this->helpers->retunJson(400, 'File Thumbnail gagal dihapus');
        }

        $thumb = $premiumBonus->nama_thumbnail;
        $recordId = $premiumBonus->id;

        DB::transaction(fn () => $premiumBonus->update([
            'nama_thumbnail' => null,
            'type_thumbnail' => null,
            'ukuran_thumbnail' => null,
        ]));

        if ($thumb) {
            $this->premiumBonus->hapusFile($recordId, $thumb);
        }

        return $this->helpers->retunJson(200, 'File Thumbnail berhasil dihapus');
    }

    public function showFileMain($filename)
    {
        // Cek DB
        $premiumBonus = PremiumBonus::where('nama_thumbnail', $filename)->first();

        if ($premiumBonus == null) {
            return null;
        }

        $path = $premiumBonus->fileDownload;

        if ($path) {
            $file = Storage::get($path);

            return response($file, 200)->header('Content-Type', 'image/jpeg');
        } else {
        }
    }
}
