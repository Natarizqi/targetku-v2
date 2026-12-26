<?php

namespace App\Http\Requests\Instansi;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

use App\Helpers\Helpers;

class MasterUnitKerjaRequest extends FormRequest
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
        $isAdmin = Auth::user()?->user_type === 'App\Models\Admin';

        return [
            'instansiId' => $isAdmin ? 'required|integer|exists:data_instansi,id' : 'nullable',
            'namaUnitKerja' => 'required|string|max:255',
            'statusData' => 'required|in:Y,T',
        ];
    }

    public function messages(): array
    {
        return [
            'instansiId.required' => 'Instansi wajib dipilih',
            'namaUnitKerja.required' => 'Nama unit kerja tidak boleh kosong',
            'statusData.required' => 'Status wajib dipilih',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->helpers->retunJson(422, 'Inputan Error. Mohon Cek Ulang', $validator->errors()));
    }
}
