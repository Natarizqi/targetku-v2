<?php

namespace App\Http\Requests\Setting;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use App\Helpers\Helpers;

class FileImageUpload extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'folderFile' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]+$/'],
            'file-upload' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'folderFile.required' => 'Folder file tidak boleh kosong.',
            'folderFile.regex' => 'Format folder file tidak valid.',
            'file-upload.required' => 'File gambar tidak boleh kosong.',
            'file-upload.image' => 'File harus berupa gambar yang valid.',
            'file-upload.mimes' => 'Format gambar harus PNG, JPG, JPEG, atau WEBP.',
            'file-upload.max' => 'Ukuran gambar tidak boleh lebih dari 2 MB.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            Helpers::instance()->retunJson(422, 'Periksa kembali file gambar Anda.', $validator->errors())
        );
    }
}
