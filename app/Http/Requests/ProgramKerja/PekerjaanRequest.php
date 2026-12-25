<?php

namespace App\Http\Requests\ProgramKerja;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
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
            'namaPekerjaan' => 'required|string',
            'catatan' => 'required|string',
            'batasWaktu' => 'required|string',
            'anggaranBiayaPekerjaan' => 'required|string',
            'prioritasPekerjaan' => 'required',
            'statusPekerjaan' => 'required',
            'leaderPekerjaan' => 'required',
            'kpiPekerjaan' => 'required'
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
            'namaPekerjaan.string' => 'Nama Pekerjaan harus berupa string',
            'catatan.required' => 'Catatan tidak boleh kosong',
            'catatan.string' => 'Catatan harus berupa string',
            'batasWaktu.required' => 'Batas Waktu tidak boleh kosong',
            'batasWaktu.string' => 'Batas Waktu harus berupa string',
            'anggaranBiayaPekerjaan.required' => 'Anggaran Biaya Pekerjaan tidak boleh kosong',
            'anggaranBiayaPekerjaan.string' => 'Anggaran Biaya Pekerjaan harus berupa string',
            'prioritasPekerjaan.required' => 'Prioritas Pekerjaan tidak boleh kosong',
            'statusPekerjaan.required' => 'Status Pekerjaan tidak boleh kosong',
            'leaderPekerjaan.required' => 'Leader Pekerjaan tidak boleh kosong',
            'kpiPekerjaan.required' => 'KPI Pekerjaan tidak boleh kosong',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.*
     * @return array
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->helpers->retunJson(422, 'Inputan Error. Mohon Cek Ulang', $validator->errors()));
    }
}
