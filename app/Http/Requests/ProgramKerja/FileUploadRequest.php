<?php

namespace App\Http\Requests\ProgramKerja;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use App\Helpers\Helpers;

class FileUploadRequest extends FormRequest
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
    public function rules()
    {
        return [
            'pekerjaan' => 'required|integer',
            'filePendukung' => 'required|mimes:png,jpg,jpeg,csv,xls,xlsx,pdf,pptx,doc,docx|max:2048',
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
            'pekerjaan.required' => 'Pekerjaan tidak boleh kosong',
            'filePendukung.required' => 'Dokumen Pendukung tidak boleh kosong',
            'filePendukung.mimes' => 'Format Dokumen Pendukung tidak sesuai',
            'filePendukung.max' => 'Dokumen Pendukung tidak boleh lebih dari 2MB',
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
