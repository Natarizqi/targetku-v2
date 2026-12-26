<?php

namespace App\Http\Requests\ProgramKerja;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use App\Helpers\Helpers;

class SemuaProgramKerjaRequest extends FormRequest
{
    private $helpers;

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
            'namaProgramKerja' => 'required|string',
            'deskripsi' => 'required|string',
            'batasWaktu' => 'required|string',
            'mulaiProgramKerja' => 'required|string',
            'biayaProgramKerja' => 'required|string',
            'statusProgramKerja' => 'required',
            'statusPengerjaan' => 'required',
            'leaderProgramKerja' => 'required',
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
            'namaProgramKerja.required' => 'Nama Program Kerja tidak boleh kosong',
            'namaProgramKerja.string' => 'Nama Program Kerja harus berupa string',
            'deskripsi.required' => 'Deskripsi tidak boleh kosong',
            'deskripsi.string' => 'Deskripsi harus berupa string',
            'batasWaktu.required' => 'Batas Waktu tidak boleh kosong',
            'batasWaktu.string' => 'Batas Waktu harus berupa string',
            'biayaProgramKerja.required' => 'Biaya Program Kerja tidak boleh kosong',
            'biayaProgramKerja.string' => 'Biaya Program Kerja harus berupa string',
            'mulaiProgramKerja.required' => 'Waktu Mulai Program Kerja tidak boleh kosong',
            'mulaiProgramKerja.string' => 'Waktu Mulai Program Kerja harus berupa string',
            'statusProgramKerja.required' => 'Status Program Kerja tidak boleh kosong',
            'statusPengerjaan.required' => 'Status Pengerjaan tidak boleh kosong',
            'leaderProgramKerja.required' => 'PIC Utama tidak boleh kosong',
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
