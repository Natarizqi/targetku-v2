<?php

namespace App\Http\Requests\Instansi;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

use App\Helpers\Helpers;

class DataKaryawanRequest extends FormRequest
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
        $instansiId = $isAdmin
            ? $this->input('instansiId')
            : (Auth::user()?->user?->instansi_id ?? Auth::user()?->user_id);

        $id = $this->route('id');

        return [
            'instansiId' => $isAdmin ? 'required|integer|exists:data_instansi,id' : 'nullable',
            'namaAnggota' => [
                'required',
                'string',
                'max:255',
                Rule::unique('anggota', 'nama_anggota')
                    ->where(fn ($q) => $q->where('instansi_id', $instansiId))
                    ->ignore($id),
            ],
            'jabatanId' => 'nullable|integer|exists:master_jabatan_pegawai,id',
            'unitKerjaId' => 'nullable|integer|exists:master_unit_kerja,id',
            'noHp' => 'nullable|string|max:30',
            'statusData' => 'required|in:Y,T',
        ];
    }

    public function messages(): array
    {
        return [
            'instansiId.required' => 'Instansi wajib dipilih',
            'namaAnggota.required' => 'Nama karyawan tidak boleh kosong',
            'namaAnggota.unique' => 'Nama karyawan sudah terdaftar pada instansi ini',
            'statusData.required' => 'Status aktif wajib dipilih',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->helpers->retunJson(422, 'Inputan Error. Mohon Cek Ulang', $validator->errors()));
    }
}
