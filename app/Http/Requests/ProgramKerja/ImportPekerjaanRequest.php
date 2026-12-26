<?php

namespace App\Http\Requests\ProgramKerja;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

use App\Helpers\Helpers;

class ImportPekerjaanRequest extends FormRequest
{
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
    public function rules(Request $request)
    {
        $rules = [
            'modeImport' => 'required',
            'filePekerjaan' => 'required|mimes:csv,xls,xlsx|max:2048',
        ];

        return $rules;
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        $message = [
            'modeImport.required' => 'Mode Import harus dipilih',
            'filePekerjaan.required' => 'File Pekerjaan tidak boleh kosong',
            'filePekerjaan.mimes' => 'Format File Pekerjaan tidak sesuai',
            'filePekerjaan.max' => 'File Pekerjaan tidak boleh lebih dari 2MB',
        ];

        return $message;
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
