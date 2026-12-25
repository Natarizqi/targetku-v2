<?php

namespace App\Http\Requests\Instansi;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

use Validator as Validator_extends;
use App\Helpers\Helpers;

class SettingProfilRequest extends FormRequest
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

        if (Auth::user()->user_type == 'App\Models\DataInstansi') {
            return [
                'namaInstansi' => 'required|string',
                'kodeInstansi' => 'required|string|without_spaces|unique:data_instansi,kode_instansi,'.Auth::user()->user_id,
                'alamat' => 'required|string',
                'telepon' => 'numeric',
                'email' => 'required|email',
            ];
        } else {
            return [
                'namaLengkap' => 'required|string',
                'noHp' => 'required|numeric',
                'jabatan' => 'string',
                'kelamin' => 'required|in:L,P',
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
        if (Auth::user()->user_type == 'App\Models\DataInstansi') {
            return [
                'namaInstansi.required' => 'Nama instansi tidak boleh kosong',
                'namaInstansi.unique' => 'Nama instansi sudah pernah dimasukkan',
                'namaInstansi.string' => 'Nama instansi harus berupa string',
                'kodeInstansi.required' => 'Kode Manajemen tidak boleh kosong',
                'kodeInstansi.string' => 'Kode Manajemen harus berupa string',
                'kodeInstansi.unique' => 'Kode Manajemen sudah digunakan, masukan Kode yang lain',
                'kodeInstansi.without_spaces' => 'Kode Manajemen tidak boleh menggunakan spasi. Gunakanya hanya huruf dan angka',
                'alamat.required' => 'Alamat instansi tidak boleh kosong',
                'alamat.string' => 'Alamat instansi harus berupa string',
                'telepon.required' => 'Telepon Tidak boleh kosong ',
                'telepon.numeric' => 'Format nomor HP Tidak benar, hanya diperbolehkan menggunakan angka',
                'email.email' => 'Format email tidak benar',
                'email.required' => 'Email instansi tidak boleh kosong',
            ];
        } else {
            return [
                'namaLengkap.required' => 'Nama Lengkap tidak boleh kosong',
                'namaLengkap.string' => 'Nama Lengkap harus berupa string',
                'noHp.required' => 'Nomor HP Tidak boleh kosong ',
                'noHp.numeric' => 'Format nomor HP Tidak benar, hanya diperbolehkan menggunakan angka',
                'jabatan.string' => 'Jabatan harus berupa string',
                'kelamin.required' => 'Jenis Kelamin tidak boleh kosong',
            ];
        }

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
