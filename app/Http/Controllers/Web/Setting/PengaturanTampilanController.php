<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\SistemParameter;
use Illuminate\Support\Facades\Storage;
use App\Helpers\Helpers;
use Illuminate\Support\Facades\DB;

class PengaturanTampilanController extends Controller
{
    public $helpers;

    public $pathSetting = 'public/setting/tampilan/';

    public function __construct()
    {
        $this->helpers = new Helpers;
    }

    public function index()
    {
        $tampilan = SistemParameter::where('kategori_parameter', 'tampilan')->get();
        $dataTampilan = [];
        foreach ($tampilan as $tampil) {
            $filebase64 = '';
            $dataTampilan[$tampil['nama_parameter']]['isi'] = $tampil['isi'];
            if (! empty($tampil['isi']) && Storage::exists($this->pathSetting . $tampil['isi'])) {
                $file = Storage::get($this->pathSetting . $tampil['isi']);
                $filebase64 = base64_encode($file);
            }
            $dataTampilan[$tampil['nama_parameter']]['base64_image'] = $filebase64;
        }

        $data = [
            'tampilan' => $dataTampilan
        ];

        return view('contents.setting.pengaturanTampilan.index', $data);
    }

    public function upload(Request $request, $parameter)
    {
        $allowed = ['logo_sidebar', 'logo_menu_manajemen', 'logo_login_page', 'logo_aplikasi', 'favicon'];
        if (! in_array($parameter, $allowed, true)) {
            return $this->helpers->retunJson(404, 'Parameter tampilan tidak valid');
        }

        $request->validate([
            $parameter => 'required|image|mimes:png,jpg,jpeg,webp,ico,svg|max:2048',
        ], [
            $parameter . '.required' => 'Pilih file gambar terlebih dahulu.',
            $parameter . '.image' => 'File harus berupa gambar yang valid.',
            $parameter . '.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $filename = Str::random(15) . '-' . $originalName;
        $request->file($parameter)->storeAs($this->pathSetting, $filename);

        $oldFile = DB::transaction(function () use ($parameter, $filename) {
            $sistemParameter = SistemParameter::firstOrCreate(
                ['nama_parameter' => $parameter],
                ['kategori_parameter' => 'tampilan', 'isi' => '']
            );
            $previous = $sistemParameter->isi;
            $sistemParameter->update(['isi' => $filename]);

            return $previous;
        });

        if (! empty($oldFile) && Storage::exists($this->pathSetting . $oldFile)) {
            Storage::delete($this->pathSetting . $oldFile);
        }

        $base64_image = Storage::exists($this->pathSetting . $filename)
            ? base64_encode(Storage::get($this->pathSetting . $filename))
            : '';

        return $this->helpers->retunJson(200, 'Logo / Gambar berhasil diupload', ['filename' => $filename, 'base64_image' => $base64_image]);
    }

    public function delete($parameter)
    {
        $sistemParameter = SistemParameter::where('nama_parameter', $parameter)->first();
        if (! $sistemParameter) {
            return $this->helpers->retunJson(404, 'Parameter tampilan tidak ditemukan');
        }

        $oldFile = $sistemParameter->isi;

        DB::transaction(fn () => $sistemParameter->update(['isi' => '']));

        if (! empty($oldFile) && Storage::exists($this->pathSetting . $oldFile)) {
            Storage::delete($this->pathSetting . $oldFile);
        }

        return $this->helpers->retunJson(200, 'Gambar berhasil dihapus');
    }
}
