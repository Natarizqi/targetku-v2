<?php

namespace App\Imports;

use App\Models\DataManajemen;
use App\Models\DataInstansi;
use App\Models\User;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\OnEachRow;

class DataManajemenImport implements OnEachRow
{
    private $rows = 0;
    // private $id_inserted = [];
    // private $id_create = [];
    public function onRow(Row $row)
    {
        if($row[2] == "Notokoding" || $row[2] == ""){
            return null;
        }

        $cariUser = User::where('email', $row[4])->count();
        if($cariUser>0)
        {
            return null;
        }

        $row[6] = strtoupper($row[6]);
        if($row[6] != 'L' && $row[6] != 'P'){
            return null;
        }

        ++$this->rows;
        $instansi_id = session('instansi_id_temp');
        $noregistrasi = $this->createNoRegistrasi($instansi_id);

        $DataManajemen =  new DataManajemen([
                    'noreg' => $noregistrasi,
                    'gelar_depan' => $row[1],
                    'nama_lengkap' => $row[2],
                    'gelar_belakang' => $row[3],
                    'email' => $row[4],
                    'jabatan' => $row[5],
                    'kelamin' => $row[6],
                    'no_hp' => $row[7],
                    'instansi_id' => session('instansi_id_temp')
                ]);

        // Simpan Jika Belum 50 Peserta
        $jumlahPeserta = DataManajemen::where('instansi_id', session('instansi_id_temp'))->count();

        if ($jumlahPeserta <= 49) {
            $DataManajemen->save();

            try{
                //Save User
                $saveData = $DataManajemen->user()->create([
                    'username' => $noregistrasi,
                    'name' => $row[2],
                    'email' => $row[4],
                    'password' => \Hash::make('12345678'),
                    'is_aktif' => 'aktif'
                ]);

                $user = User::where('id', $saveData->id)->first();
                if ($user) {
                    $simpan = $user->roles()->sync('3');
                }

                session(['new_user_'.$this->rows => $DataManajemen->id]);
            } catch (\Exception $e) {
                DataManajemen::where('id', $DataManajemen->id)->delete();
            }
            
            return true;
        }
    }

    public function getRowCount(): int
    {
        return $this->rows;
    }

    // public function getId()
    // {
    //     return $this->id_inserted;
    // }
    public function createNoRegistrasi($instansi_id)
    {
        $dataInstansi = DataInstansi::where('id', $instansi_id)->first();
        $kodeSdm = $dataInstansi->kode_instansi ?? 'JYI'.$dataInstansi->id.'-';
        $last_data = DataManajemen::where('instansi_id', $instansi_id)->orderBy('id', 'DESC')->first();

        if($last_data){
            $last_code = $last_data->noreg;
            $new_code = $last_data->noreg;
        }else{
            $last_code = $kodeSdm.'000000';
            $new_code = $kodeSdm.'000001';
        }


        if($new_code == $last_code){
            //Untuk Peserta Jaya Institute Beri Prefix Code JYI
            $last_number = substr($last_code, -6);
            $new_number = (integer)$last_number + 1;
            $new_number_format = str_pad($new_number, 6, '0', STR_PAD_LEFT);
            $new_code = $kodeSdm.$new_number_format;
        }

        return $new_code;
    }
}
