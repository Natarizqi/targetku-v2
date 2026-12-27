<?php

namespace App\Http\Requests\Instansi;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use App\Helpers\Helpers;

use Validator as Validator_extends;

class DataInstansiRequest extends FormRequest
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

        $id = $this->route('id') ?? $this->id;

        if (! empty($id)) {
            if ($this->filled('statusReg')) {
                $rules = [
                    'statusReg' => 'required|in:Setuju,Ditolak,Menunggu',
                ];

                if ($this->statusReg === 'Setuju') {
                    $rules['paketId'] = 'required|integer|exists:master_subscribe,id';
                    $rules['kodeInstansi'] = 'required|string|max:50|without_spaces|unique:data_instansi,kode_instansi,' . $id;
                }

                return $rules;
            }

            if ($this->mulaiMasaSubscribe || $this->has('selectUpdateSubscribe')) {
                return [
                    'selectUpdateSubscribe' => 'required|integer|exists:master_subscribe,id',
                    'subscribeMode' => 'nullable|in:extend,reset',
                    'catatan' => 'nullable|string|max:500',
                ];
            }

            return [
                'namaInstansi' => 'required|string|max:255',
                'kodeInstansi' => 'nullable|string|max:50|without_spaces|unique:data_instansi,kode_instansi,' . $id,
                'alamat' => 'nullable|string',
                'email' => 'required|email|max:255',
                'telepon' => 'nullable|string|max:30',
                'status' => 'required|in:Y,N',
            ];
        }

        return [
            'namaInstansi' => 'required|string|max:255|unique:data_instansi,nama_instansi',
            'kodeInstansi' => 'required|string|max:50|without_spaces|unique:data_instansi,kode_instansi|unique:users,username',
            'alamat' => 'nullable|string',
            'email' => 'required|email|max:255',
            'telepon' => 'nullable|string|max:30',
            'status' => 'required|in:Y,N',
            'statusReg' => 'required|in:Setuju,Ditolak,Menunggu',
            'username' => 'nullable|string|max:100|without_spaces|unique:users,username',
            'password' => 'required|min:8|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'namaInstansi.required' => 'Nama instansi tidak boleh kosong',
            'namaInstansi.unique' => 'Nama instansi sudah pernah dimasukkan',
            'kodeInstansi.required' => 'Kode instansi tidak boleh kosong',
            'kodeInstansi.unique' => 'Kode instansi sudah digunakan',
            'kodeInstansi.without_spaces' => 'Kode instansi tidak boleh mengandung spasi',
            'email.required' => 'Email instansi tidak boleh kosong',
            'email.email' => 'Format email tidak valid',
            'status.required' => 'Status aktif wajib dipilih',
            'status.in' => 'Status aktif tidak sesuai',
            'statusReg.required' => 'Status registrasi wajib dipilih',
            'statusReg.in' => 'Status registrasi tidak sesuai',
            'paketId.required' => 'Paket subscribe awal wajib dipilih',
            'username.required' => 'Username tidak boleh kosong',
            'username.unique' => 'Username sudah digunakan',
            'username.without_spaces' => 'Username tidak boleh mengandung spasi',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'selectUpdateSubscribe.required' => 'Paket subscribe wajib dipilih',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->helpers->retunJson(422, 'Inputan Error. Mohon Cek Ulang', $validator->errors()));
    }
}
