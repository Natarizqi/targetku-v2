<?php

namespace App\Http\Requests\Setting;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

use App\Helpers\Helpers;

class PremiumBonusRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'judulBonus' => 'required|string',
            'deskripsiBonus' => 'required|string',
            'unggulanType' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'judulBonus.required' => 'Judul tidak boleh kosong',
            'judulBonus.string' => 'Judul harus berupa string',
            'deskripsiBonus.required' => 'Deskripsi tidak boleh kosong',
            'deskripsiBonus.string' => 'Deskripsi harus berupa string',
            'unggulanType.required' => 'Unggulan tidak boleh kosong',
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
