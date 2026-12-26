<?php

namespace App\Http\Requests\User;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rules\Password;

use App\Helpers\Helpers;

class GantiPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string', 'max:128'],
            'password' => [
                'required',
                'string',
                'max:128',
                'confirmed',
                'different:current_password',
                Password::min(8)->letters()->mixedCase()->numbers(),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required' => 'Password saat ini tidak boleh kosong.',
            'password.required' => 'Password baru tidak boleh kosong.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.max' => 'Password baru maksimal 128 karakter.',
            'password.confirmed' => 'Password baru dan konfirmasi password tidak sama.',
            'password.different' => 'Password baru harus berbeda dari password saat ini.',
            'password.mixed' => 'Password baru harus mengandung huruf besar dan huruf kecil.',
            'password.letters' => 'Password baru harus mengandung huruf.',
            'password.numbers' => 'Password baru harus mengandung minimal satu angka.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            Helpers::instance()->retunJson(422, 'Periksa kembali isian password Anda.', $validator->errors())
        );
    }
}
