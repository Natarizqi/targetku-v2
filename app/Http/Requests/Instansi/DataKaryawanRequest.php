<?php

namespace App\Http\Requests\Instansi;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

use App\Helpers\Helpers;
use App\Support\Tenancy\TenantContext;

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
        $tenant = TenantContext::current();
        $isAdmin = $tenant->isSuperAdmin();
        $instansiId = $isAdmin
            ? (int) $this->input('instansiId', 0)
            : (int) ($tenant->instansiId() ?? 0);

        $id = $this->route('id');

        $existsInTenant = fn (string $table) => Rule::exists($table, 'id')
            ->where(fn ($q) => $q->where('instansi_id', $instansiId));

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
            'jabatanId' => ['nullable', 'integer', $existsInTenant('master_jabatan_pegawai')],
            'unitKerjaId' => ['nullable', 'integer', $existsInTenant('master_unit_kerja')],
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
