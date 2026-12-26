<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\Setting\FileImageUpload;
use App\Http\Requests\Setting\PremiumBonusRequest;
use App\Libraries\FileStorageLibrary;

use App\Models\PremiumBonus;
use App\Models\PremiumBonusFile;

class PremiumBonusController extends Controller
{
    private const PATH_THUMBNAIL = 'private/premium-bonus/thumbnail/';

    private const PATH_THUMBNAIL_TEMP = 'private/premium-bonus/thumbnail/temp/';

    public function __construct(private readonly FileStorageLibrary $files) {}

    public function index()
    {
        return view('contents.setting.premiumBonus.index');
    }

    public function store(PremiumBonusRequest $request)
    {
        $item = DB::transaction(function () use ($request) {
            $bonus = PremiumBonus::create([
                'judul' => $request->get('judulBonus'),
                'deskripsi' => $request->get('deskripsiBonus'),
                'unggulan' => $request->get('unggulanType'),
            ]);
            $bonus->commitThumbnail($request->get('folderFile'));
            PremiumBonusFile::commitFromTemp($bonus->id, $request->get('folderLampiran'));

            return $bonus;
        });

        return $item
            ? $this->jsonSuccess('Data Premium Bonus berhasil ditambahkan')
            : $this->jsonError('Data Premium Bonus gagal ditambahkan');
    }

    public function edit($id)
    {
        $premiumBonus = PremiumBonus::find($id);

        if (! $premiumBonus) {
            return $this->jsonError('Data Premium Bonus tidak ditemukan', 404);
        }

        return $this->jsonSuccess('Data Premium Bonus ditemukan', [
            'judulBonus' => $premiumBonus->judul,
            'deskripsiBonus' => $premiumBonus->deskripsi,
            'unggulanType' => $premiumBonus->unggulan,
        ]);
    }

    public function update(PremiumBonusRequest $request, $id)
    {
        $bonus = PremiumBonus::find($id);

        if (! $bonus) {
            return $this->jsonError('Data Premium Bonus tidak ditemukan', 404);
        }

        $saved = DB::transaction(function () use ($bonus, $request) {
            $updated = $bonus->update([
                'judul' => $request->get('judulBonus'),
                'deskripsi' => $request->get('deskripsiBonus'),
                'unggulan' => $request->get('unggulanType'),
            ]);
            $bonus->commitThumbnail($request->get('folderFile'));
            PremiumBonusFile::commitFromTemp($bonus->id, $request->get('folderLampiran'));

            return $updated;
        });

        return $saved
            ? $this->jsonSuccess('Data Premium Bonus berhasil diupdate')
            : $this->jsonError('Data Premium Bonus gagal diupdate');
    }

    public function destroy($id)
    {
        $bonus = PremiumBonus::find($id);

        if (! $bonus) {
            return $this->jsonError('Data Premium Bonus tidak ditemukan', 404);
        }

        $recordId = $bonus->id;

        DB::transaction(fn () => $bonus->delete());

        $this->files->deleteDirectory(self::PATH_THUMBNAIL, $recordId);
        PremiumBonusFile::deleteAllFilesFor($recordId);

        return $this->jsonSuccess('Data Premium Bonus berhasil dihapus');
    }

    public function uploadFile(FileImageUpload $request)
    {
        $uploaded = $this->files->uploadTemp(
            $request->file('file-upload'),
            self::PATH_THUMBNAIL_TEMP,
            $request->get('folderFile')
        );

        return $this->jsonSuccess('File thumbnail berhasil diupload', ['filename' => $uploaded['filename']]);
    }

    public function hapusFile(Request $request)
    {
        $filename = (string) $request->get('filename');
        $deleted = $this->files->deleteTemp(self::PATH_THUMBNAIL_TEMP, $filename, $request->get('folderFile'));

        return $deleted
            ? $this->jsonSuccess('File thumbnail berhasil dihapus', ['filename' => $filename])
            : $this->jsonError('File thumbnail gagal dihapus', 400, ['filename' => $filename]);
    }

    public function hapusFileMain($premiumBonusId)
    {
        $bonus = PremiumBonus::find($premiumBonusId);

        if (! $bonus) {
            return $this->jsonError('File thumbnail tidak ditemukan', 404);
        }

        $thumb = $bonus->nama_thumbnail;
        $recordId = $bonus->id;

        DB::transaction(fn () => $bonus->update([
            'nama_thumbnail' => null,
            'type_thumbnail' => null,
            'ukuran_thumbnail' => null,
        ]));

        if ($thumb) {
            $this->files->deletePermanent(self::PATH_THUMBNAIL . $recordId, $thumb);
        }

        return $this->jsonSuccess('File thumbnail berhasil dihapus');
    }

    public function showFileMain($filename)
    {
        $bonus = PremiumBonus::where('nama_thumbnail', $filename)->first();

        if (! $bonus) {
            abort(404);
        }

        return $this->files->inlineImage(self::PATH_THUMBNAIL . $bonus->id, $bonus->nama_thumbnail);
    }
}
