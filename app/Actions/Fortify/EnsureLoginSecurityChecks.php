<?php

namespace App\Actions\Fortify;

use Illuminate\Http\Request;

use App\Services\Auth\AuthSecurityService;
use App\Services\Auth\LocalCaptchaService;

use Laravel\Fortify\Fortify;

class EnsureLoginSecurityChecks
{
    public function __construct(
        private readonly AuthSecurityService $authSecurity,
        private readonly LocalCaptchaService $localCaptcha
    ) {}

    public function __invoke(Request $request, callable $next)
    {
        $username = trim((string) $request->input(Fortify::username(), ''));

        // Multi-layer lockout check (username+IP, IP-wide spray protection, username-wide distributed protection)
        $lockout = $this->authSecurity->checkLockout($request, $username);

        if ($lockout['locked']) {
            return redirect()->route('login')
                ->withInput($request->except(['password', 'captcha_code']))
                ->with('lockout_seconds', $lockout['seconds'])
                ->with(
                    'error-login',
                    'Terlalu banyak percobaan masuk yang gagal. Silakan tunggu ' . $lockout['seconds'] . ' detik sebelum mencoba lagi.'
                );
        }

        // Verify local visual CAPTCHA (single-use, constant-time, 5 min TTL)
        if ($this->localCaptcha->shouldUseLocalCaptcha() && ! $this->localCaptcha->verify($request, (string) $request->input('captcha_code', ''))) {
            $failure = $this->authSecurity->recordFailure($request, $username, 'invalid_captcha');

            if ($failure['locked_now']) {
                return redirect()->route('login')
                    ->withInput($request->except(['password', 'captcha_code']))
                    ->with('lockout_seconds', $failure['seconds'])
                    ->with(
                        'error-login',
                        'Percobaan login melebihi batas. Demi keamanan akun, silakan tunggu ' . $failure['seconds'] . ' detik sebelum mencoba lagi.'
                    );
            }

            return redirect()->route('login')
                ->withErrors(['captcha_code' => 'Kode keamanan tidak sesuai atau sudah kedaluwarsa.'])
                ->withInput($request->except(['password', 'captcha_code']));
        }

        return $next($request);
    }
}
