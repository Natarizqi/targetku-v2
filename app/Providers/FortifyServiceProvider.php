<?php

namespace App\Providers;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

use App\Actions\Fortify\EnsureLoginSecurityChecks;
use App\Http\Requests\Auth\LoginRequest as AppLoginRequest;
use App\Services\Auth\AuthSecurityService;
use App\Services\Auth\LocalCaptchaService;
use App\Support\Tenancy\TenantContext;

use App\Models\SistemParameter;
use App\Models\User;

use Laravel\Fortify\Actions\AttemptToAuthenticate;
use Laravel\Fortify\Actions\PrepareAuthenticatedSession;
use Laravel\Fortify\Contracts\LogoutResponse;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Requests\LoginRequest as FortifyLoginRequest;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(TenantContext::class, fn () => new TenantContext);
        $this->app->bind(FortifyLoginRequest::class, AppLoginRequest::class);

        $this->app->instance(LogoutResponse::class, new class implements LogoutResponse
        {
            public function toResponse($request)
            {
                return redirect('/');
            }
        });
    }

    public function boot(): void
    {
        $this->configureRateLimiting();
        $this->configureViews();
        $this->configureAuthenticationPipeline();
        $this->configureLogoutCacheCleanup();
    }

    private function configureRateLimiting(): void
    {
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(20)->by($request->ip());
        });
    }

    private function configureViews(): void
    {
        Fortify::loginView(function (Request $request) {
            $localCaptcha = app(LocalCaptchaService::class);
            $useLocalCaptcha = $localCaptcha->shouldUseLocalCaptcha();

            return view('auth.login', [
                'globalLabel' => (new SistemParameter)->settingDefault(),
                'merchant' => collect([]),
                'useLocalCaptcha' => $useLocalCaptcha,
                'captchaImage' => $useLocalCaptcha ? $localCaptcha->generateDataUri($request) : null,
            ]);
        });
    }

    private function configureAuthenticationPipeline(): void
    {
        Fortify::authenticateThrough(function (Request $request) {
            return array_filter([
                EnsureLoginSecurityChecks::class,
                AttemptToAuthenticate::class,
                PrepareAuthenticatedSession::class,
            ]);
        });

        Fortify::authenticateUsing(function (Request $request) {
            $authSecurity = app(AuthSecurityService::class);
            $username = trim((string) $request->input(Fortify::username(), ''));
            $password = (string) $request->input('password', '');

            // Constant-time credential verification to prevent user enumeration via timing side-channel
            $candidate = User::where('username', $username)->first();

            if (! $candidate || $candidate->is_aktif !== 'aktif') {
                $authSecurity->mitigateTimingAttack($password);
                $failure = $authSecurity->recordFailure(
                    $request,
                    $username,
                    $candidate ? 'account_inactive' : 'user_not_found'
                );

                $this->throwFailedLoginResponse($request, $failure);
            }

            if (! Hash::check($password, (string) $candidate->password)) {
                $failure = $authSecurity->recordFailure($request, $username, 'invalid_password');

                $this->throwFailedLoginResponse($request, $failure);
            }

            // Rehash password transparently if hashing cost/algorithm was upgraded
            if (Hash::needsRehash((string) $candidate->password)) {
                $candidate->forceFill(['password' => Hash::make($password)])->save();
            }

            $authSecurity->recordSuccess($request, $candidate);
            cacheGlobalData($candidate);

            return $candidate;
        });
    }

    private function configureLogoutCacheCleanup(): void
    {
        Event::listen(Login::class, function (): void {
            TenantContext::current()->forget();
        });

        Event::listen(Logout::class, function (Logout $event): void {
            TenantContext::current()->forget();

            $user = $event->user;

            if (! $user) {
                return;
            }

            cache()->forget('check-user-permission_' . $user->id);
            cache()->forget('check-route-permission_' . $user->id);
            cache()->forget('menu-web_' . $user->id);
            cache()->forget('user_' . $user->id);
        });
    }

    /**
     * @param  array{locked_now: bool, seconds: int}  $failure
     */
    private function throwFailedLoginResponse(Request $request, array $failure): never
    {
        $response = redirect()->route('login')
            ->withInput($request->except(['password', 'captcha_code']));

        if ($failure['locked_now']) {
            $response = $response
                ->with('lockout_seconds', $failure['seconds'])
                ->with(
                    'error-login',
                    'Percobaan login melebihi batas. Demi keamanan akun, silakan tunggu ' . $failure['seconds'] . ' detik sebelum mencoba lagi.'
                );
        } else {
            $response = $response->with(
                'error-login',
                'No. Register / Username atau password tidak sesuai. Silakan periksa kembali.'
            );
        }

        throw new HttpResponseException($response);
    }
}
