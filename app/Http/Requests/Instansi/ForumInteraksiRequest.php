<?php

namespace App\Http\Requests\Instansi;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use App\Helpers\Helpers;

class ForumInteraksiRequest extends FormRequest
{
    public Helpers $helpers;

    public function __construct()
    {
        $this->helpers = new Helpers;
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->has('komentar') || $this->routeIs('forum-interaksi.send-komentar')) {
            return [
                'komentar' => 'required|string',
            ];
        }

        return [
            'isi' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'komentar.required' => 'Komentar tidak boleh kosong.',
            'isi.required' => 'Isi komentar tidak boleh kosong.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            $this->helpers->retunJson(422, 'Periksa kembali isian komentar Anda', $validator->errors())
        );
    }
}
