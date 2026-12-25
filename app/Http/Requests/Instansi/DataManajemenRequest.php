<?php

namespace App\Http\Requests\Instansi;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

use Validator as Validator_extends;
use App\Helpers\Helpers;

class DataManajemenRequest extends FormRequest
{
    public $helpers;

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
        if (Auth::user()->user_type == 'App\Models\Admin') {
            return [
                'namaLengkap' => 'required|string',
                'email' => 'required|email|unique:users,email,' . $this->userId,
                'status' => 'required|in:Y,N',
                'noHp' => 'required',
                'jabatan' => 'required',
                'unitKerja' => 'required',
                'kelamin' => 'required|in:L,P',
                'instansiId' => 'required|integer'
            ];
        } else {
            return [
                'namaLengkap' => 'required|string',
                'email' => 'required|email',
                'status' => 'required|in:Y,N',
                'noHp' => 'required',
                'jabatan' => 'required|string',
                'kelamin' => 'required|in:L,P'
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
            'namaLengkap.required' => 'Nama Lengkap tidak boleh kosong',
            'namaLengkap.string' => 'Nama Lengkap harus berupa huruf, angka, atau tanda baca',
            'email.required' => 'E-mail tidak boleh kosong',
            'email.email' => 'Format E-mail salah',
            'email.unique' => 'E-mail sudah digunakan',
            'status.required' => 'Status Manajemen tidak boleh kosong',
            'status.in' => 'Format Status Manajemen salah',
            'instansiId.required' => 'Instansi tidak boleh kosong',
            'instansiId.integer' => 'Format Instansi tidak benar. Harus berupa angka',
            'jabatan.required' => 'Jabatan tidak boleh kosong',
            'unitKerja.required' => 'Unit Kerja tidak boleh kosong',
            'kelamin.required' => 'Jenis Kelamin tidak boleh kosong',
            'kelamin.in' => 'Format Jenis Kelamin tidak benar'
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
