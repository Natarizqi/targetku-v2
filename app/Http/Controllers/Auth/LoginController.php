<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SistemParameter;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    protected string $redirectTo = '/dashboard';

    public int $maxAttempts = 5;

    public int $decayMinutes = 5;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function username(): string
    {
        return 'username';
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            cache()->forget('check-user-permission_' . $user->id);
            cache()->forget('check-route-permission_' . $user->id);
            cache()->forget('menu-web_' . $user->id);
            cache()->forget('user_' . $user->id);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function showLoginForm(Request $request)
    {
        $sistemParameter = new SistemParameter;
        $globalLabel = $sistemParameter->settingDefault();

        $data = [
            'globalLabel' => $globalLabel,
            'merchant' => collect([]),
        ];

        return view('auth.login', $data);
    }

    public function login(Request $request)
    {
        $rules = [
            'username' => 'required|string',
            'password' => 'required|string',
        ];

        if (config('captcha.enabled', true) && config('captcha.sitekey')) {
            $rules['g-recaptcha-response'] = 'required|captcha';
        }

        $validator = Validator::make($request->all(), $rules, [
            'username.required' => 'Username tidak boleh kosong',
            'password.required' => 'Password tidak boleh kosong',
            'username.string' => 'Username harus berupa string',
            'password.string' => 'Password harus berupa string',
            'g-recaptcha-response.required' => 'Captcha tidak boleh kosong',
            'g-recaptcha-response.captcha' => 'Captcha tidak valid',
        ]);

        if ($validator->fails()) {
            return redirect()->route('login')
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }

        $throttleKey = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($throttleKey, $this->maxAttempts)) {
            event(new Lockout($request));

            $seconds = RateLimiter::availableIn($throttleKey);

            return redirect()->route('login')->withInput($request->except('password'))->with(
                'error-login',
                'Percobaan login anda sudah lebih dari ' . $this->maxAttempts . ' kali. untuk kembali login mohon tunggu selama ' . $seconds . ' detik.'
            );
        }

        if (Auth::attempt([
            'username' => $request->get('username'),
            'password' => $request->get('password'),
            'is_aktif' => 'aktif',
        ])) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            $user = Auth::user();
            cacheGlobalData($user);

            return redirect($this->redirectTo);
        }

        RateLimiter::hit($throttleKey, $this->decayMinutes * 60);

        return redirect()->route('login')->withInput($request->except('password'))->with(
            'error-login',
            'Maaf Login Tidak Berhasil. Cek Kembali Username dan Password Anda'
        );
    }

    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(Str::lower($request->string($this->username())) . '|' . $request->ip());
    }
}
