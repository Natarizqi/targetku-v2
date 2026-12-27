<?php

namespace App\Http\Requests\Instansi;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

use App\Helpers\Helpers;

use App\Models\DataManajemen;
use App\Models\User;

class AkunDataManajemenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $manajemenId = (int) $this->route('id');
        $user = User::where('user_id', $manajemenId)
            ->where('user_type', DataManajemen::class)
            ->first();

        return [
            'username' => [
                'required',
                'string',
                'max:100',
                'regex:/^\S+$/u',
                Rule::unique('users', 'username')->ignore($user?->id),
            ],
            'password' => $user
                ? ['nullable', 'string', 'min:8']
                : ['required', 'string', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'No. Register / Username tidak boleh kosong',
            'username.string' => 'No. Register / Username harus berupa teks',
            'username.max' => 'No. Register / Username maksimal 100 karakter',
            'username.regex' => 'No. Register / Username tidak boleh mengandung spasi',
            'username.unique' => 'No. Register / Username sudah digunakan, masukkan yang lain',
            'password.required' => 'Password wajib diisi saat membuat akun baru',
            'password.min' => 'Password minimal 8 karakter',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            Helpers::instance()->retunJson(422, 'Inputan Error. Mohon Cek Ulang', $validator->errors())
        );
    }
}
