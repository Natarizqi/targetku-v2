<?php

namespace App\Http\Requests\Setting;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use App\Helpers\Helpers;

class LampiranFileRequest extends FormRequest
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
            'folderLampiran' => 'required',
            'lampiran-file' => 'required|mimes:png,jpg,jpeg,pdf,pptx,doc,docx,csv,xls,xlsx|max:10240',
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
            'folderLampiran.required' => 'Folder Lampiran tidak boleh kosong',
            'lampiran-file.required' => 'Dokumen Lampiran tidak boleh kosong',
            'lampiran-file.mimes' => 'Format Dokumen Lampiran tidak sesuai',
            'lampiran-file.max' => 'Dokumen Lampiran tidak boleh lebih dari 10MB',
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
