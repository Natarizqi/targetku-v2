<?php

namespace App\Http\Requests\Instansi;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

use App\Helpers\Helpers;

use App\Models\User;

use Validator as Validator_extends;

class AkunDataInstansiRequest extends FormRequest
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
        Validator_extends::extend('without_spaces', function ($attr, $value) {
            return preg_match('/^\S*$/u', $value);
        });

        if ($this->password != '') {
            $user = User::where('user_id', $this->id)->where('user_type', 'App\Models\DataInstansi')->first();

            return [
                'username' => ['required', 'string', 'without_spaces',
                    Rule::unique('users', 'username')->ignore($user->id),
                ],
                'password' => 'min:8|confirmed',
            ];
        } else {
            $user = User::where('user_id', $this->id)->where('user_type', 'App\Models\DataInstansi')->first();

            return [
                'username' => [
                    'required',
                    'string',
                    'without_spaces',
                    Rule::unique('users', 'username')->ignore($user->id),
                ],
            ];
        }
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'username.required' => 'Username tidak boleh kosong',
            'username.string' => 'Username harus berupa string',
            'username.unique' => 'Username sudah digunakan, masukan username yang lain',
            'password.min' => 'Password minimal 8 karakter ',
            'password.confirmed' => 'Password dan Konfirmasi Password Tidak Sama ',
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
