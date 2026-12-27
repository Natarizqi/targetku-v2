<?php

namespace App\Http\Requests\Instansi;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

use App\Helpers\Helpers;

use App\Models\DataInstansi;
use App\Models\User;

class AkunDataInstansiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $instansiId = (int) $this->route('id');
        $user = User::where('user_id', $instansiId)
            ->where('user_type', DataInstansi::class)
            ->first();

        $rules = [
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

        return $rules;
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Username tidak boleh kosong',
            'username.string' => 'Username harus berupa teks',
            'username.max' => 'Username maksimal 100 karakter',
            'username.regex' => 'Username tidak boleh mengandung spasi',
            'username.unique' => 'Username sudah digunakan, masukkan username yang lain',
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
