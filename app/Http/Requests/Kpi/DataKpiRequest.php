<?php

namespace App\Http\Requests\Kpi;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use App\Helpers\Helpers;

class DataKpiRequest extends FormRequest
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
            'instansiId' => 'required',
            'namaKpi' => 'required|string',
            'targetKpi' => 'required|string',
            'tahunKpi' => 'required|string',
            'bobotKpi' => 'required|integer',
            'pembandingKpi' => 'required',
            'unitPengukuran' => 'required',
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
            'instansiId.required' => 'Instansi tidak boleh kosong',
            'areaKpi.required' => 'Area KPI tidak boleh kosong',
            'areaKpi.integer' => 'Area KPI harus berupa integer',
            'namaKpi.required' => 'Nama KPI tidak boleh kosong',
            'namaKpi.integer' => 'Nama KPI harus berupa integer',
            'targetKpi.required' => 'Target KPI tidak boleh kosong',
            'targetKpi.string' => 'Target KPI harus berupa string',
            'tahunKpi.required' => 'Tahun KPI tidak boleh kosong',
            'tahunKpi.string' => 'Tahun KPI harus berupa string',
            'bobotKpi.required' => 'Bobot KPI tidak boleh kosong',
            'bobotKpi.integer' => 'Bobot KPI harus berupa angka',
            'pembandingKpi.required' => 'Pembanding KPI tidak boleh kosong',
            'unitPengukuran.required' => 'Unit Pengukuran KPI tidak boleh kosong',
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
