<?php

namespace App\Http\Requests\Auth;

use Illuminate\Http\Exceptions\HttpResponseException;

use App\Services\Auth\AuthSecurityService;
use App\Services\Auth\LocalCaptchaService;

use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Requests\LoginRequest as FortifyLoginRequest;

class LoginRequest extends FortifyLoginRequest
{
    /**
     * Kolom sensitif yang tidak boleh di-flash kembali ke sesi setelah error validasi.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'password',
        'captcha_code',
    ];

    protected function prepareForValidation(): void
    {
        // Honeypot trap: automated bots that fill hidden fields are rejected immediately
        if ($this->filled('website_url')) {
            app(AuthSecurityService::class)->recordFailure(
                $this,
                (string) $this->input(Fortify::username(), 'bot'),
                'honeypot_triggered'
            );

            throw new HttpResponseException(
                redirect()->route('login')->with(
                    'error-login',
                    'Permintaan tidak dapat diproses. Silakan coba lagi.'
                )
            );
        }

        if ($this->has(Fortify::username())) {
            $this->merge([
                Fortify::username() => trim((string) $this->input(Fortify::username())),
            ]);
        }
    }

    public function rules(): array
    {
        $rules = [
            Fortify::username() => 'required|string|max:100',
            'password' => 'required|string|max:128',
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
            'username.required' => 'No. Register / Username tidak boleh kosong',
            'username.max' => 'No. Register / Username maksimal 100 karakter',
            'password.required' => 'Password tidak boleh kosong',
            'password.max' => 'Password maksimal 128 karakter',
            'captcha_code.required' => 'Kode keamanan wajib diisi',
            'captcha_code.max' => 'Kode keamanan tidak valid',
            'g-recaptcha-response.required' => 'Captcha tidak boleh kosong',
            'g-recaptcha-response.captcha' => 'Captcha tidak valid',
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('login');
    }
}
