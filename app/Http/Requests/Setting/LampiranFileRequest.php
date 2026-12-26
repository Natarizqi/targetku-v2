<?php

namespace App\Http\Requests\Setting;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use App\Helpers\Helpers;

class LampiranFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'folderLampiran' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]+$/'],
            'lampiran-file' => ['required', 'file', 'mimes:png,jpg,jpeg,webp,pdf,pptx,doc,docx,csv,xls,xlsx,zip', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'folderLampiran.required' => 'Folder lampiran tidak boleh kosong.',
            'folderLampiran.regex' => 'Format folder lampiran tidak valid.',
            'lampiran-file.required' => 'Dokumen lampiran tidak boleh kosong.',
            'lampiran-file.mimes' => 'Format dokumen lampiran tidak didukung.',
            'lampiran-file.max' => 'Ukuran dokumen lampiran tidak boleh lebih dari 10 MB.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            Helpers::instance()->retunJson(422, 'Periksa kembali file lampiran Anda.', $validator->errors())
        );
    }
}
