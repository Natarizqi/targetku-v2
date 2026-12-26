<?php

namespace App\Http\Requests\Instansi;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

use App\Helpers\Helpers;

use App\Models\DataManajemen;
use App\Models\User;

class DataManajemenRequest extends FormRequest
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
        $manajemenId = $this->route('id');
        $ignoreUserId = $manajemenId
            ? User::where('user_id', $manajemenId)->where('user_type', DataManajemen::class)->value('id')
            : null;

        $emailUniqueRule = $ignoreUserId
            ? 'unique:users,email,' . $ignoreUserId
            : 'unique:users,email';

        $isAdmin = Auth::user()?->user_type === 'App\Models\Admin';

        return [
            'instansiId' => $isAdmin ? 'required|integer|exists:data_instansi,id' : 'nullable',
            'namaLengkap' => 'required|string|max:255',
            'gelarDepan' => 'nullable|string|max:50',
            'gelarBelakang' => 'nullable|string|max:50',
            'email' => ['required', 'email', 'max:255', $emailUniqueRule],
            'status' => 'required|in:Y,N',
            'noHp' => 'nullable|string|max:30',
            'jabatan' => 'required',
            'unitKerja' => 'required',
            'kelamin' => 'required|in:L,P',
        ];
    }

    public function messages(): array
    {
        return [
            'instansiId.required' => 'Instansi wajib dipilih',
            'namaLengkap.required' => 'Nama lengkap tidak boleh kosong',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan oleh akun lain',
            'status.required' => 'Status SDM wajib dipilih',
            'jabatan.required' => 'Jabatan wajib dipilih',
            'unitKerja.required' => 'Unit kerja wajib dipilih',
            'kelamin.required' => 'Jenis kelamin wajib dipilih',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->helpers->retunJson(422, 'Inputan Error. Mohon Cek Ulang', $validator->errors()));
    }
}
