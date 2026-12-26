<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

class TermRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_term' => 'required|string|max:255',
            'isi' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_term.required' => 'Judul dokumen wajib dipilih.',
            'isi.required' => 'Isi dokumen tidak boleh kosong.',
        ];
    }
}
