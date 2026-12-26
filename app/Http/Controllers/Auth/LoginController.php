<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

use App\Services\Auth\AuthSecurityService;

use App\Models\SistemParameter;
use App\Models\User;

class LoginController extends Controller
{
    protected string $redirectTo = '/dashboard';

    public function __construct(private readonly AuthSecurityService $authSecurity)
    {
        $this->middleware('guest')->except('logout');
    }

    public function username(): string
    {
        return 'username';
    }

    public function showLoginForm(Request $request)
    {
        $globalLabel = (new SistemParameter)->settingDefault();

        return view('auth.login', [
            'globalLabel' => $globalLabel,
            'merchant' => collect([]),
        ]);
    }

    public function login(Request $request)
    {
        // Honeypot trap: automated bots that fill hidden fields are rejected immediately
        if ($request->filled('website_url')) {
            $this->authSecurity->recordFailure($request, (string) $request->input('username', 'bot'), 'honeypot_triggered');

            return redirect()->route('login')->with(
                'error-login',
                'Permintaan tidak dapat diproses. Silakan coba lagi.'
            );
        }

        $rules = [
            'username' => 'required|string|max:100',
            'password' => 'required|string|max:128',
        ];

        if (config('captcha.enabled', true) && config('captcha.sitekey')) {
            $rules['g-recaptcha-response'] = 'required|captcha';
        }

        $validator = Validator::make($request->all(), $rules, [
            'username.required' => 'Username tidak boleh kosong',
            'username.max' => 'Username maksimal 100 karakter',
            'password.required' => 'Password tidak boleh kosong',
            'password.max' => 'Password maksimal 128 karakter',
            'g-recaptcha-response.required' => 'Captcha tidak boleh kosong',
            'g-recaptcha-response.captcha' => 'Captcha tidak valid',
        ]);

        if ($validator->fails()) {
            return redirect()->route('login')
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }

        $username = trim((string) $request->input('username'));
        $password = (string) $request->input('password');

        // Multi-layer lockout check (username+IP, IP-wide spray protection, username-wide distributed protection)
        $lockout = $this->authSecurity->checkLockout($request, $username);

        if ($lockout['locked']) {
            return redirect()->route('login')
                ->withInput($request->except('password'))
                ->with('lockout_seconds', $lockout['seconds'])
                ->with(
                    'error-login',
                    'Terlalu banyak percobaan masuk yang gagal. Silakan tunggu ' . $lockout['seconds'] . ' detik sebelum mencoba lagi.'
                );
        }

        // Constant-time credential verification to prevent user enumeration via timing side-channel
        $candidate = User::where('username', $username)->first();

        if (! $candidate || $candidate->is_aktif !== 'aktif') {
            $this->authSecurity->mitigateTimingAttack($password);
            $failure = $this->authSecurity->recordFailure($request, $username, $candidate ? 'account_inactive' : 'user_not_found');

            return $this->failedLoginResponse($request, $failure);
        }

        if (! Hash::check($password, (string) $candidate->password)) {
            $failure = $this->authSecurity->recordFailure($request, $username, 'invalid_password');

            return $this->failedLoginResponse($request, $failure);
        }

        // Rehash password transparently if hashing cost/algorithm was upgraded
        if (Hash::needsRehash((string) $candidate->password)) {
            $candidate->forceFill(['password' => Hash::make($password)])->save();
        }

        Auth::login($candidate);
        $request->session()->regenerate();
        $this->authSecurity->recordSuccess($request, $candidate);

        cacheGlobalData($candidate);

        return redirect()->intended($this->redirectTo);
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

    private function failedLoginResponse(Request $request, array $failure)
    {
        if ($failure['locked_now']) {
            return redirect()->route('login')
                ->withInput($request->except('password'))
                ->with('lockout_seconds', $failure['seconds'])
                ->with(
                    'error-login',
                    'Percobaan login melebihi batas. Demi keamanan akun, silakan tunggu ' . $failure['seconds'] . ' detik sebelum mencoba lagi.'
                );
        }

        return redirect()->route('login')
            ->withInput($request->except('password'))
            ->with('error-login', 'Username atau password tidak sesuai. Silakan periksa kembali.');
    }
}
