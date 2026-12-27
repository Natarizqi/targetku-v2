<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

use App\Services\Auth\LocalCaptchaService;

use App\Models\DataInstansi;
use App\Models\User;

use Mockery;
use Tests\TestCase;

class FortifyLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['captcha.enabled' => false]);
        RateLimiter::clear('login');
    }

    public function test_login_page_and_captcha_endpoint_render_via_fortify(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Masuk ke TargetKu');
        $response->assertSee('No. Register / Username');
        $response->assertSee('Lupa password?');
        $response->assertSee('Admin Instansi');
        $response->assertSee('captcha_image');

        $captcha = $this->getJson('/login/captcha');
        $captcha->assertOk()
            ->assertJsonStructure(['image']);
        $this->assertStringStartsWith('data:image/svg+xml;base64,', (string) $captcha->json('image'));
    }

    public function test_fortify_disabled_routes_return_not_found(): void
    {
        $this->get('/forgot-password')->assertNotFound();
        $this->get('/register')->assertNotFound();
    }

    public function test_login_validation_returns_indonesian_errors(): void
    {
        $response = $this->from('/login')->post('/login', [
            'username' => '',
            'password' => '',
            'captcha_code' => '',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['username', 'password', 'captcha_code']);
    }

    public function test_honeypot_rejects_bot_submissions_and_logs_attempt(): void
    {
        $response = $this->post('/login', [
            'username' => 'fortify_bot_test',
            'password' => 'secret123',
            'captcha_code' => 'ABCDE',
            'website_url' => 'https://spam.example.test',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('error-login');
        $this->assertGuest();

        $this->assertDatabaseHas('login_logs', [
            'username' => 'fortify_bot_test',
            'status' => 'failed',
            'reason' => 'honeypot_triggered',
        ]);
    }

    public function test_wrong_captcha_is_rejected(): void
    {
        $this->get('/login');

        $response = $this->post('/login', [
            'username' => 'fortify_user',
            'password' => 'secret123',
            'captcha_code' => 'ZZZZZ',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['captcha_code']);
        $this->assertGuest();
    }

    public function test_progressive_lockout_triggers_after_five_failed_attempts(): void
    {
        $u = new User;
        $u->forceFill([
            'name' => 'Lockout User',
            'username' => 'lockout_user',
            'email' => 'lockout@example.test',
            'password' => Hash::make('CorrectPass#2026'),
            'is_aktif' => 'aktif',
            'user_type' => 'App\Models\Admin',
            'user_id' => 1,
        ])->save();

        $mockCaptcha = Mockery::mock(LocalCaptchaService::class);
        $mockCaptcha->shouldReceive('shouldUseLocalCaptcha')->andReturn(true);
        $mockCaptcha->shouldReceive('verify')->andReturn(true);
        $this->app->instance(LocalCaptchaService::class, $mockCaptcha);

        for ($i = 1; $i <= 5; $i++) {
            $res = $this->post('/login', [
                'username' => 'lockout_user',
                'password' => 'WrongPassword',
                'captcha_code' => 'VALID',
            ]);
            $res->assertRedirect('/login');
        }

        $res->assertSessionHas('lockout_seconds');
        $this->assertGreaterThan(0, (int) session('lockout_seconds'));
        $this->assertGuest();
    }

    public function test_valid_login_and_logout_flow_via_fortify_clears_rbac_cache(): void
    {
        $user = new User;
        $user->forceFill([
            'name' => 'Fortify User',
            'username' => 'fortify_ok',
            'email' => 'fortify_ok@example.test',
            'password' => Hash::make('StrongPass#2026'),
            'is_aktif' => 'aktif',
            'user_type' => 'App\Models\Admin',
            'user_id' => 1,
        ])->save();

        $mockCaptcha = Mockery::mock(LocalCaptchaService::class);
        $mockCaptcha->shouldReceive('shouldUseLocalCaptcha')->andReturn(true);
        $mockCaptcha->shouldReceive('verify')->once()->andReturn(true);
        $this->app->instance(LocalCaptchaService::class, $mockCaptcha);

        $loginResponse = $this->post('/login', [
            'username' => 'fortify_ok',
            'password' => 'StrongPass#2026',
            'captcha_code' => 'VALID',
        ]);

        $loginResponse->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('login_logs', [
            'user_id' => $user->id,
            'status' => 'success',
        ]);

        // Prime user RBAC cache and verify Fortify Logout event listener clears it
        Cache::put('check-user-permission_' . $user->id, ['dummy'], 60);
        Cache::put('menu-web_' . $user->id, ['dummy'], 60);

        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect('/');
        $this->assertGuest();
        $this->assertNull(Cache::get('check-user-permission_' . $user->id));
        $this->assertNull(Cache::get('menu-web_' . $user->id));
    }

    public function test_instansi_and_manajemen_can_login_using_noregister(): void
    {
        $instansi = DataInstansi::create([
            'nama_instansi' => 'RSUD Uji NoReg',
            'kode_instansi' => 'RSUD-UJI-01',
            'email' => 'uji@example.test',
            'status' => 'Y',
            'status_reg' => 'Setuju',
            'expired_date' => now()->addYear()->toDateString(),
        ]);

        $instansiUser = $instansi->user()->create([
            'name' => 'Admin RSUD Uji',
            'username' => 'RSUD-UJI-01',
            'email' => 'uji@example.test',
            'password' => Hash::make('Password#123'),
            'is_aktif' => 'aktif',
        ]);

        $mockCaptcha = Mockery::mock(LocalCaptchaService::class);
        $mockCaptcha->shouldReceive('shouldUseLocalCaptcha')->andReturn(true);
        $mockCaptcha->shouldReceive('verify')->andReturn(true);
        $this->app->instance(LocalCaptchaService::class, $mockCaptcha);

        $this->post('/login', [
            'username' => 'RSUD-UJI-01',
            'password' => 'Password#123',
            'captcha_code' => 'VALID',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($instansiUser);

        // Simulasikan cold request baru (SessionGuard memuat user lewat CachedUserProvider::retrieveById)
        Cache::forget('user_' . $instansiUser->id);
        Auth::forgetGuards();

        $this->get('/dashboard')->assertOk();
    }
}
