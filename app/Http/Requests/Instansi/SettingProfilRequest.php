<?php

namespace App\Http\Requests\Instansi;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

use App\Helpers\Helpers;

use Validator as Validator_extends;

class SettingProfilRequest extends FormRequest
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

        $userType = Auth::user()?->user_type;

        if ($userType === 'App\Models\DataInstansi') {
            return [
                'namaInstansi' => 'required|string|max:255',
                'kodeInstansi' => 'required|string|max:50|without_spaces|unique:data_instansi,kode_instansi,' . Auth::user()->user_id,
                'alamat' => 'nullable|string',
                'telepon' => 'nullable|string|max:30',
                'email' => 'required|email|max:255',
            ];
        }

        if ($userType === 'App\Models\DataManajemen') {
            return [
                'namaLengkap' => 'required|string|max:255',
                'gelarDepan' => 'nullable|string|max:50',
                'gelarBelakang' => 'nullable|string|max:50',
                'noHp' => 'nullable|string|max:30',
                'jabatan' => 'nullable',
                'kelamin' => 'required|in:L,P',
            ];
        }

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
        ];
    }

    public function messages(): array
    {
        return [
            'namaInstansi.required' => 'Nama instansi tidak boleh kosong',
            'kodeInstansi.required' => 'Kode instansi tidak boleh kosong',
            'kodeInstansi.unique' => 'Kode instansi sudah digunakan',
            'kodeInstansi.without_spaces' => 'Kode instansi tidak boleh mengandung spasi',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan oleh akun lain',
            'namaLengkap.required' => 'Nama lengkap tidak boleh kosong',
            'kelamin.required' => 'Jenis kelamin wajib dipilih',
            'name.required' => 'Nama lengkap tidak boleh kosong',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->helpers->retunJson(422, 'Inputan Error. Mohon Cek Ulang', $validator->errors()));
    }
}
