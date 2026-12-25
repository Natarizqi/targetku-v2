<?php

namespace App\Http\Requests\Instansi;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

use Validator as Validator_extends;
use App\Helpers\Helpers;

class RegistrasiRequest extends FormRequest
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

        return [
            'nama_instansi' => 'required|string',
             'telepon' => 'numeric',
             'email' => 'required|email',
             'filename' => 'required',
             'username_regis' => [
                 'required',
                 'string',
                 Rule::unique('users', 'username'),
                 'without_spaces'
             ],
             'password' => 'required|min:8|confirmed'
        ];

    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'nama_instansi.required' => 'Nama instansi tidak boleh kosong',
            'nama_instansi.unique' => 'Nama instansi sudah pernah dimasukkan',
            'nama_instansi.string' => 'Nama instansi harus berupa string',
            'telepon.required' => 'Nomor telepon tidak boleh kosong ',
            'telepon.numeric' => 'Format nomor telepon tidak benar, hanya diperbolehkan menggunakan angka',
            'email.email' => 'Format email tidak benar',
            'email.required' => 'Email instansi tidak boleh kosong',
            'username_regis.required' => 'Username peserta tidak boleh kosong',
            'username_regis.unique' => 'Username sudah dipakai, Gunakan yang lain',
            'username_regis.without_spaces' => 'Username tidak boleh menggunakan spasi. Gunakanya hanya huruf, angka, dan simbol',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password minimal 8 karakter ',
            'password.confirmed' => 'Password dan Konfirmasi Password Tidak Sama ',
            'filename.required' => 'Upload Surat Pernyataan ',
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
