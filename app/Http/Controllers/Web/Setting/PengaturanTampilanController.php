<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\SistemParameter;
use Illuminate\Support\Facades\Storage;
use App\Helpers\Helpers;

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
        $sistemParameter = SistemParameter::where('nama_parameter', $parameter)->first();

        if ($sistemParameter->isi != '') {
            if (Storage::exists($this->pathSetting . $sistemParameter->isi)) {
                $hapusFileMateri = Storage::delete($this->pathSetting . $sistemParameter->isi);
            }
        }

        $originalName = $request->file($sistemParameter['nama_parameter'])->getClientOriginalName();
        $filename = Str::random(15) . '-' . $originalName;
        $path = $request->file($sistemParameter['nama_parameter'])->storeAs($this->pathSetting, $filename);

        $saveData = SistemParameter::where('nama_parameter', $parameter)
            ->update([
                'isi' => $filename,
            ]);

        if (Storage::exists($this->pathSetting . $filename)) {
            $file = Storage::get($this->pathSetting . $filename);
            $filebase64 = base64_encode($file);
        }

        $base64_image = $filebase64 ?? '';

        return $this->helpers->retunJson(200, 'Logo / Gambar berhasil diupload', ['filename' => $filename, 'base64_image' => $base64_image]);
    }

    public function delete($parameter)
    {
        $sistemParameter = SistemParameter::where('nama_parameter', $parameter)->first();

        if ($sistemParameter->isi != '') {
            if (Storage::exists($this->pathSetting . $sistemParameter->isi)) {
                $hapusFileMateri = Storage::delete($this->pathSetting . $sistemParameter->isi);
            }
        }

        $saveData = SistemParameter::where('nama_parameter', $parameter)
            ->update([
                'isi' => '',
            ]);

        return $this->helpers->retunJson(200, 'Gambar Berhasil di hapus');
    }
}
