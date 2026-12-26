<?php

namespace App\Http\Requests\User;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

use App\Helpers\Helpers;

class UserStoreRequest extends FormRequest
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
    public function rules(Request $request)
    {
        return [
            'username' => 'required|string',
            'namaUser' => 'required|string',
            'email' => 'required',
            'statusUser' => 'required',
            'password' => 'required|min:8|confirmed',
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
            'username.required' => 'Username tidak boleh kosong',
            'username.string' => 'Username harus berupa string',
            'namaUser.required' => 'Nama User tidak boleh kosong',
            'namaUser.string' => 'Nama User harus berupa string',
            'email.required' => 'Email tidak boleh kosong',
            'statusUser.required' => 'Status User tidak boleh kosong',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password Minimal 8 Karakter',
            'password.confirmed' => 'Password dan Konfirmasi Password Tidak Sama',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.*
     *
     * @return array
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->helpers->retunJson(422, 'Inputan Error. Mohon Cek Ulang', $validator->errors()));
    }
}
