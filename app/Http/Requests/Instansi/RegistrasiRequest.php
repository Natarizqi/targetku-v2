<?php

namespace App\Http\Requests\Instansi;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

use App\Helpers\Helpers;

use Validator as Validator_extends;

class RegistrasiRequest extends FormRequest
{
    public Helpers $helpers;

    public function __construct()
    {
        parent::__construct();
        $this->helpers = new Helpers;
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        Validator_extends::extend('without_spaces', function ($attr, $value) {
            return preg_match('/^\S*$/u', (string) $value);
        });

        return [
            'nama_instansi' => [
                'required',
                'string',
                'max:255',
                Rule::unique('data_instansi', 'nama_instansi'),
            ],
            'telepon' => 'required|string|max:30',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('data_instansi', 'email'),
                Rule::unique('users', 'email'),
            ],
            'filename' => 'required|string',
            'username_regis' => [
                'required',
                'string',
                'max:100',
                'without_spaces',
                Rule::unique('users', 'username'),
            ],
            'password' => 'required|min:8|confirmed',
            'agree_terms' => 'accepted',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_instansi.required' => 'Nama instansi tidak boleh kosong',
            'nama_instansi.unique' => 'Nama instansi sudah terdaftar',
            'telepon.required' => 'Nomor telepon tidak boleh kosong',
            'email.required' => 'Email instansi tidak boleh kosong',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar di sistem',
            'username_regis.required' => 'Username akun tidak boleh kosong',
            'username_regis.unique' => 'Username sudah digunakan, silakan pilih yang lain',
            'username_regis.without_spaces' => 'Username tidak boleh mengandung spasi',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'filename.required' => 'Surat pernyataan wajib diunggah terlebih dahulu',
            'agree_terms.accepted' => 'Anda harus menyetujui Syarat & Ketentuan serta Kebijakan Privasi',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->helpers->retunJson(422, 'Inputan Error. Mohon Cek Ulang', $validator->errors()));
    }
}
