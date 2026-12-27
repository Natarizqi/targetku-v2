<?php

namespace Tests\Feature\Auth;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;

use App\Services\Auth\LocalCaptchaService;

use App\Models\User;

use Mockery;
use Tests\TestCase;

class FortifyLoginTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['captcha.enabled' => false]);

        $this->prepareAuthSchema();
        RateLimiter::clear('login');
    }

    private function prepareAuthSchema(): void
    {
        Schema::dropAllTables();

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->nullable();
            $table->string('username')->unique();
            $table->string('email')->nullable();
            $table->string('password');
            $table->string('is_aktif')->default('aktif');
            $table->string('tipe_user')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('sistem_parameter', function (Blueprint $table): void {
            $table->id();
            $table->string('kategori_parameter')->nullable();
            $table->string('nama_parameter')->nullable();
            $table->text('isi')->nullable();
            $table->timestamps();
        });

        Schema::create('login_logs', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('username')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('status', 30);
            $table->string('reason', 80)->nullable();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('grup_permission', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('roles', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('guard_name')->default('web');
            $table->string('ubah_data_user_lain')->nullable();
            $table->string('lihat_data_user_lain')->nullable();
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('guard_name')->default('web');
            $table->unsignedBigInteger('grup_permission_id')->nullable();
            $table->timestamps();
        });

        Schema::create('model_has_roles', function (Blueprint $table): void {
            $table->unsignedBigInteger('role_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
        });

        Schema::create('model_has_permissions', function (Blueprint $table): void {
            $table->unsignedBigInteger('permission_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
        });

        Schema::create('role_has_permissions', function (Blueprint $table): void {
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('role_id');
        });

        Schema::create('route_permission', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('permission_has_route_permission', function (Blueprint $table): void {
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('route_permission_id');
        });

        Schema::create('menu', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_menu');
            $table->string('url')->nullable();
            $table->string('url_param')->nullable();
            $table->string('icon')->nullable();
            $table->unsignedBigInteger('parent_menu')->nullable();
            $table->string('section_menu')->default('0');
            $table->string('urutan')->default('0');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('menu_permission', function (Blueprint $table): void {
            $table->unsignedBigInteger('menu_id');
            $table->unsignedBigInteger('permission_id');
        });
    }

    public function test_login_page_and_captcha_endpoint_render_via_fortify(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Masuk ke TargetKu');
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
        User::create([
            'username' => 'lockout_user',
            'email' => 'lockout@example.test',
            'password' => Hash::make('CorrectPass#2026'),
            'is_aktif' => 'aktif',
        ]);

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
        $user = User::create([
            'username' => 'fortify_ok',
            'email' => 'fortify_ok@example.test',
            'password' => Hash::make('StrongPass#2026'),
            'is_aktif' => 'aktif',
        ]);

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
}
