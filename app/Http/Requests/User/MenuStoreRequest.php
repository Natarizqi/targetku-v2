<?php

namespace App\Http\Requests\User;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

use App\Helpers\Helpers;

class MenuStoreRequest extends FormRequest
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
        return [
            'namaMenu' => 'required|string',
            'menuSection' => 'required',
            'permissionList' => 'required_if:menuSection,0',
            'urutanMenu' => 'numeric|nullable',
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
            'namaMenu.required' => 'Nama Menu tidak boleh kosong',
            'menuSection.required' => 'Section Menu tidak boleh kosong',
            'permissionList.required' => 'Permission tidak boleh kosong',
            'permissionList.required_if' => 'Permission tidak boleh kosong',
            'namaMenu.string' => 'Nama Menu harus berupa string',
            'urutanMenu.numeric' => 'Urutan Menu harus berupa angka',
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
