<?php

namespace App\Http\Requests\Setting;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use App\Helpers\Helpers;

class PaketSubscribeRequest extends FormRequest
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
        return [
            'namaPaket' => 'required|string|max:150',
            'lamaMasaSubscribe' => 'required|integer|min:1|max:3650',
        ];
    }

    public function messages(): array
    {
        return [
            'namaPaket.required' => 'Nama paket tidak boleh kosong',
            'lamaMasaSubscribe.required' => 'Durasi masa aktif tidak boleh kosong',
            'lamaMasaSubscribe.integer' => 'Durasi harus berupa angka hari bulat',
            'lamaMasaSubscribe.min' => 'Durasi minimal 1 hari',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->helpers->retunJson(422, 'Inputan Error. Mohon Cek Ulang', $validator->errors()));
    }
}
