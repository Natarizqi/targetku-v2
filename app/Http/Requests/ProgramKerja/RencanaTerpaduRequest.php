<?php

namespace App\Http\Requests\ProgramKerja;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

use App\Helpers\Helpers;
use App\Support\Tenancy\TenantContext;

use App\Models\ProgramKerjaBiaya;
use App\Models\ProgramKerjaPekerjaan;

class RencanaTerpaduRequest extends FormRequest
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

        $modeKpi = $this->input('modeKpi', 'new');
        $modeProker = $this->input('modeProker', 'new');

        $existsInTenant = fn (string $table) => Rule::exists($table, 'id')
            ->where(fn ($q) => $q->where('instansi_id', $instansiId));

        $rules = [
            'instansiId' => $isAdmin ? 'required|integer|exists:data_instansi,id' : 'nullable|integer',
            'tahun' => 'required|integer|min:2020|max:2100',
            'modeKpi' => 'required|in:new,existing,none',
            'modeProker' => 'required|in:new,existing',
            'autoAnggaranProker' => 'nullable',
            'pekerjaan' => 'nullable|array',
            'pekerjaan.*.judul' => 'required|string|max:255',
            'pekerjaan.*.leader_id' => ['required', 'integer', $existsInTenant('data_manajemen')],
            'pekerjaan.*.prioritas_id' => ['required', 'integer', $existsInTenant('master_prioritas')],
            'pekerjaan.*.batas_waktu' => 'required|date',
            'pekerjaan.*.anggaran' => 'required|numeric|min:0',
            'pekerjaan.*.status' => 'required|in:todo,doing,done,pending',
            'pekerjaan.*.catatan' => 'nullable|string',
        ];

        if ($modeKpi === 'new') {
            $rules['areaKinerja'] = 'nullable|integer';
            $rules['namaKpi'] = 'required|string|max:255';
            $rules['pembandingKpi'] = 'required|integer';
            $rules['targetKpi'] = 'required|numeric';
            $rules['unitPengukuran'] = 'required|integer';
            $rules['bobotKpi'] = 'required|numeric|min:0|max:100';
        } elseif ($modeKpi === 'existing') {
            $rules['existingKpiId'] = ['required', 'integer', $existsInTenant('data_kpi')];
        }

        if ($modeProker === 'new') {
            $autoAnggaran = filter_var($this->input('autoAnggaranProker', false), FILTER_VALIDATE_BOOLEAN);
            $rules['namaProgramKerja'] = 'required|string|max:255';
            $rules['deskripsi'] = 'nullable|string';
            $rules['mulaiProgramKerja'] = 'required|date';
            $rules['batasWaktu'] = 'required|date|after_or_equal:mulaiProgramKerja';
            $rules['leaderProgramKerja'] = ['required', 'integer', $existsInTenant('data_manajemen')];
            $rules['biayaProgramKerja'] = $autoAnggaran ? 'nullable|numeric|min:0' : 'required|numeric|min:0';
            $rules['statusProgramKerja'] = 'required|in:aktif,tidak';
            $rules['statusPengerjaan'] = 'required|in:berjalan,pending,selesai';
        } else {
            $rules['existingProkerId'] = ['required', 'integer', $existsInTenant('program_kerja_data')];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'instansiId.required' => 'Instansi wajib dipilih',
            'tahun.required' => 'Tahun wajib dipilih',
            'namaKpi.required' => 'Nama KPI tidak boleh kosong',
            'targetKpi.required' => 'Target KPI tidak boleh kosong',
            'targetKpi.numeric' => 'Target KPI harus berupa angka',
            'bobotKpi.required' => 'Bobot KPI tidak boleh kosong',
            'bobotKpi.numeric' => 'Bobot KPI harus berupa angka',
            'existingKpiId.required' => 'Pilih KPI eksisting terlebih dahulu',
            'namaProgramKerja.required' => 'Nama Program Kerja tidak boleh kosong',
            'mulaiProgramKerja.required' => 'Tanggal mulai wajib diisi',
            'batasWaktu.required' => 'Batas waktu wajib diisi',
            'batasWaktu.after_or_equal' => 'Batas waktu harus sama atau setelah tanggal mulai',
            'leaderProgramKerja.required' => 'Leader Program Kerja wajib dipilih',
            'biayaProgramKerja.required' => 'Anggaran Total Program Kerja wajib diisi',
            'existingProkerId.required' => 'Pilih Program Kerja eksisting terlebih dahulu',
            'pekerjaan.*.judul.required' => 'Judul pekerjaan tidak boleh kosong',
            'pekerjaan.*.leader_id.required' => 'Leader pekerjaan wajib dipilih',
            'pekerjaan.*.prioritas_id.required' => 'Prioritas wajib dipilih',
            'pekerjaan.*.batas_waktu.required' => 'Batas waktu pekerjaan wajib diisi',
            'pekerjaan.*.anggaran.required' => 'Anggaran pekerjaan wajib diisi',
            'pekerjaan.*.anggaran.numeric' => 'Anggaran harus berupa angka',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            $pekerjaan = $this->input('pekerjaan', []);

            if (! is_array($pekerjaan) || empty($pekerjaan)) {
                return;
            }

            $totalAnggaranPekerjaan = array_reduce(
                $pekerjaan,
                fn (float $carry, $item) => $carry + (float) (is_array($item) ? ($item['anggaran'] ?? 0) : 0),
                0.0
            );

            $modeProker = $this->input('modeProker', 'new');

            if ($modeProker === 'new') {
                $autoAnggaran = filter_var($this->input('autoAnggaranProker', false), FILTER_VALIDATE_BOOLEAN);

                if (! $autoAnggaran) {
                    $pagu = (float) $this->input('biayaProgramKerja', 0);

                    if ($totalAnggaranPekerjaan > $pagu) {
                        $v->errors()->add(
                            'biayaProgramKerja',
                            'Total anggaran pekerjaan (' . $this->helpers->formatRupiah($totalAnggaranPekerjaan) . ') melebihi pagu Program Kerja (' . $this->helpers->formatRupiah($pagu) . '). Naikkan pagu atau aktifkan hitung otomatis.'
                        );
                    }
                }
            } elseif ($modeProker === 'existing' && $this->filled('existingProkerId')) {
                $prokerId = (int) $this->input('existingProkerId');
                $biayaRow = ProgramKerjaBiaya::where('program_kerja_id', $prokerId)->first();

                if ($biayaRow) {
                    $totalBiaya = (float) $biayaRow->total_biaya;
                    $terpakai = (float) ProgramKerjaPekerjaan::where('program_kerja_id', $prokerId)->sum('anggaran');
                    $sisa = max(0, $totalBiaya - $terpakai);

                    if ($totalAnggaranPekerjaan > $sisa) {
                        $v->errors()->add(
                            'existingProkerId',
                            'Total anggaran pekerjaan baru (' . $this->helpers->formatRupiah($totalAnggaranPekerjaan) . ') melebihi sisa anggaran Program Kerja (' . $this->helpers->formatRupiah($sisa) . ').'
                        );
                    }
                }
            }
        });
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            $this->helpers->retunJson(422, 'Inputan belum valid. Periksa kolom bertanda merah.', $validator->errors())
        );
    }
}
