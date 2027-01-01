<?php

namespace App\Http\Requests\Instansi;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

use App\Helpers\Helpers;
use App\Services\Auth\LocalCaptchaService;

class RegistrasiRequest extends FormRequest
{
    /**
     * Reserved usernames that cannot be registered publicly.
     *
     * @var array<int, string>
     */
    private const RESERVED_USERNAMES = [
        'admin',
        'administrator',
        'superadmin',
        'super_admin',
        'root',
        'system',
        'sistem',
        'owner',
        'operator',
        'support',
        'targetku',
    ];

    /**
     * Sensitive fields that must never be flashed back to session.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
        'captcha_code',
    ];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('website_url')) {
            Log::warning('Public registration honeypot triggered', [
                'ip' => $this->ip(),
                'username' => Str::limit((string) $this->input('username_regis', ''), 100, ''),
                'user_agent' => Str::limit((string) $this->userAgent(), 255, ''),
            ]);

            throw new HttpResponseException(
                Helpers::instance()->retunJson(422, 'Permintaan tidak dapat diproses. Silakan coba lagi.')
            );
        }

        $this->merge([
            'nama_instansi' => trim((string) $this->input('nama_instansi', '')),
            'telepon' => trim((string) $this->input('telepon', '')),
            'email' => Str::lower(trim((string) $this->input('email', ''))),
            'username_regis' => trim((string) $this->input('username_regis', '')),
            'filename' => trim((string) $this->input('filename', '')),
            'captcha_code' => trim((string) $this->input('captcha_code', '')),
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'nama_instansi' => [
                'required',
                'string',
                'min:3',
                'max:255',
                Rule::unique('data_instansi', 'nama_instansi'),
            ],
            'telepon' => [
                'required',
                'string',
                'regex:/^[0-9+\-\s()]{8,20}$/',
            ],
            'email' => [
                'required',
                'email:rfc',
                'max:255',
                Rule::unique('data_instansi', 'email'),
                Rule::unique('users', 'email'),
            ],
            'filename' => 'required|string|max:255',
            'username_regis' => [
                'required',
                'string',
                'min:4',
                'max:50',
                'regex:/^[A-Za-z0-9._-]+$/',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (in_array(Str::lower((string) $value), self::RESERVED_USERNAMES, true)) {
                        $fail('Username ini tidak dapat digunakan, silakan pilih username lain');
                    }
                },
                Rule::unique('users', 'username'),
            ],
            'password' => [
                'required',
                'string',
                'max:128',
                'confirmed',
                Password::min(8)->mixedCase()->numbers(),
            ],
            'agree_terms' => 'accepted',
        ];

        $localCaptcha = app(LocalCaptchaService::class);

        if ($localCaptcha->shouldUseLocalCaptcha()) {
            $rules['captcha_code'] = 'required|string|max:10';
        } elseif (config('captcha.enabled', true) && config('captcha.sitekey')) {
            $rules['g-recaptcha-response'] = 'required|captcha';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'nama_instansi.required' => 'Nama instansi tidak boleh kosong',
            'nama_instansi.min' => 'Nama instansi minimal 3 karakter',
            'nama_instansi.unique' => 'Nama instansi sudah terdaftar',
            'telepon.required' => 'Nomor telepon tidak boleh kosong',
            'telepon.regex' => 'Format nomor telepon tidak valid (8–20 digit angka)',
            'email.required' => 'Email instansi tidak boleh kosong',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar di sistem',
            'username_regis.required' => 'Username akun tidak boleh kosong',
            'username_regis.min' => 'Username minimal 4 karakter',
            'username_regis.max' => 'Username maksimal 50 karakter',
            'username_regis.regex' => 'Username hanya boleh berisi huruf, angka, titik (.), garis bawah (_), atau tanda hubung (-)',
            'username_regis.unique' => 'Username sudah digunakan, silakan pilih yang lain',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password minimal 8 karakter',
            'password.max' => 'Password maksimal 128 karakter',
            'password.mixed' => 'Password harus mengandung huruf besar dan huruf kecil',
            'password.numbers' => 'Password harus mengandung minimal satu angka',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'filename.required' => 'Surat pernyataan wajib diunggah terlebih dahulu',
            'agree_terms.accepted' => 'Anda harus menyetujui Syarat & Ketentuan serta Kebijakan Privasi',
            'captcha_code.required' => 'Kode keamanan wajib diisi',
            'captcha_code.max' => 'Kode keamanan tidak valid',
            'g-recaptcha-response.required' => 'Captcha wajib diselesaikan',
            'g-recaptcha-response.captcha' => 'Verifikasi captcha tidak valid',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            Helpers::instance()->retunJson(422, 'Inputan Error. Mohon Cek Ulang', $validator->errors())
        );
    }
}
