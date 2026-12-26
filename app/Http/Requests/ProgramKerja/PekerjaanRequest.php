<?php

namespace App\Http\Requests\ProgramKerja;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use App\Helpers\Helpers;

class PekerjaanRequest extends FormRequest
{
    public $helpers;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'namaPekerjaan' => 'required|string|max:255',
            'catatan' => 'nullable|string',
            'batasWaktu' => 'required|date',
            'anggaranBiayaPekerjaan' => 'required|numeric|min:0',
            'prioritasPekerjaan' => 'required|integer',
            'statusPekerjaan' => 'required|in:todo,doing,done,pending',
            'leaderPekerjaan' => 'required|integer',
            'kpiPekerjaan' => 'nullable|integer',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'namaPekerjaan.required' => 'Nama Pekerjaan tidak boleh kosong',
            'namaPekerjaan.string' => 'Nama Pekerjaan harus berupa teks',
            'catatan.string' => 'Catatan harus berupa teks',
            'batasWaktu.required' => 'Batas Waktu tidak boleh kosong',
            'batasWaktu.date' => 'Format Batas Waktu tidak valid',
            'anggaranBiayaPekerjaan.required' => 'Anggaran Biaya Pekerjaan tidak boleh kosong',
            'anggaranBiayaPekerjaan.numeric' => 'Anggaran Biaya Pekerjaan harus berupa angka',
            'anggaranBiayaPekerjaan.min' => 'Anggaran Biaya Pekerjaan tidak boleh kurang dari 0',
            'prioritasPekerjaan.required' => 'Prioritas Pekerjaan tidak boleh kosong',
            'statusPekerjaan.required' => 'Status Pekerjaan tidak boleh kosong',
            'statusPekerjaan.in' => 'Status Pekerjaan tidak valid',
            'leaderPekerjaan.required' => 'Leader Pekerjaan tidak boleh kosong',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.*
     *
     * @return array
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->helpers->retunJson(422, 'Inputan Error. Mohon Cek Ulang', $validator->errors()));
    }
}
