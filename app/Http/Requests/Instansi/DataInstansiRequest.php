<?php

namespace App\Http\Requests\Instansi;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

use Validator as Validator_extends;
use App\Helpers\Helpers;

class DataInstansiRequest extends FormRequest
{
    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        Validator_extends::extend('without_spaces', function($attr, $value){
            return preg_match('/^\S*$/u', $value);
        });

        if($this->id != '')
        {
            if($this->statusReg){
                return [];
            }elseif($this->mulaiMasaSubscribe){
                return [];
            }elseif($this->selectUpdateSubscribe){
                return [];
            }else{
                return [
                    'namaInstansi' => 'required|string',
                    'kodeInstansi' => 'string|without_spaces|unique:data_instansi,kode_instansi,'.$this->id,
                    'alamat' => 'string',
                    'email' => 'email|required',
                    'telepon' => 'numeric',
                    'status' => 'required|in:Y,N'
                ];
            }


        }else{
            return [
                'namaInstansi' => 'required|unique:data_instansi,nama_instansi|string' ,
                'kodeInstansi' => 'required|string|without_spaces|unique:data_instansi,kode_instansi',
                'alamat' => 'string',
                'email' => 'email|required',
                'telepon' => 'numeric',
                'status' => 'required|in:Y,N',
                'statusReg' => 'required|in:Setuju,Ditolak,Menunggu',
                'username' => 'required|string|without_spaces|unique:users,username',
                'password' => 'required|min:8|confirmed'
            ];
        }

    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'namaInstansi.required' => 'Nama instansi tidak boleh kosong',
            'namaInstansi.unique' => 'Nama instansi sudah pernah dimasukkan',
            'namaInstansi.string' => 'Nama instansi harus berupa string',
            'alamat.required' => 'Alamat instansi tidak boleh kosong',
            'alamat.string' => 'Alamat instansi harus berupa string',
            'kodeInstansi.required' => 'Kode Instansi tidak boleh kosong',
            'kodeInstansi.string' => 'Kode Instansi harus berupa string',
            'kodeInstansi.unique' => 'Kode Instansi sudah digunakan, masukan Kode yang lain',
            'kodeInstansi.without_spaces' => 'Kode Instansi tidak boleh menggunakan spasi. Gunakan hanya huruf dan angka',
            'telepon.required' => 'Nomor telepon tidak boleh kosong ',
            'telepon.numeric' => 'Format nomor telepon tidak benar, hanya diperbolehkan menggunakan angka',
            'email.email' => 'Format email tidak benar',
            'email.required' => 'Email instansi tidak boleh kosong',
            'status.required' => 'Status instansi tidak boleh kosong',
            'status.in' => 'Status instansi tidak sesuai',
            'statusReg.required' => 'Status Registrasi instansi tidak boleh kosong',
            'statusReg.in' => 'Status Registrasi instansi tidak sesuai',
            'username.required' => 'Username tidak boleh kosong',
            'username.string' => 'Username harus berupa string',
            'username.unique' => 'Username sudah digunakan, masukan username yang lain',
            'username.without_spaces' => 'Username tidak boleh menggunakan spasi. Gunakan hanya huruf, angka, dan simbol',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Password dan Konfirmasi Password Tidak Sama',
        ];

    }

    /**
     * Get the error messages for the defined validation rules.*
     * @return array
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->helpers->retunJson(422, 'Inputan Error. Mohon Cek Ulang', $validator->errors()));
    }
}
