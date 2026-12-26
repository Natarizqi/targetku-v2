<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SistemParameter extends Model
{
    use HasFactory;

    public $pathSetting = 'public/setting/tampilan/';

    protected $table = 'sistem_parameter';

    protected $fillable = ['nama_parameter', 'isi', 'kategori_parameter'];

    public function settingDefault(): array
    {
        $sistemParameter = SistemParameter::where('kategori_parameter', 'tampilan')->get();
        $sistemParam = [];

        foreach ($sistemParameter as $param) {
            $sistemParam[$param->nama_parameter] = $param->isi;
        }

        $defaultParameter = [
            'defaultLogoMenuManajemen' => asset('assets/media/logos/long-logo.png'),
            'defaultLogoLoginPage' => asset('assets/media/logos/long-logo.png'),
            'defaultLogoSidebar' => asset('assets/media/logos/short-white-logo.png'),
            'defaultLogoMobile' => asset('assets/media/logos/logo-jaya-institute.png'),
            'defaultFavicon' => asset('assets/media/logos/favicon_io/favicon.png'),
        ];

        $logoMap = [
            'logo_menu_manajemen' => 'LogoMenuManajemen',
            'logo_login_page' => 'LogoLoginPage',
            'logo_sidebar' => 'LogoSidebar',
            'logo_aplikasi' => 'LogoMobile',
            'favicon' => 'Favicon',
        ];

        foreach ($logoMap as $paramKey => $outputKey) {
            $fileName = $sistemParam[$paramKey] ?? '';
            $filePath = 'public/setting/tampilan/' . $fileName;

            if ($fileName !== '' && Storage::exists($filePath)) {
                $defaultParameter[$outputKey] = base64_encode(Storage::get($filePath));
            }
        }

        return $defaultParameter;
    }

    public function getGambarBase64Attribute(): string
    {
        $file = Storage::get($this->pathSetting . $this->isi);

        return base64_encode($file);
    }
}
