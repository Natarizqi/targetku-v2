<?php

namespace Tests\Feature\Instansi;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\Web\Instansi\RegistrasiController;
use App\Services\Auth\LocalCaptchaService;

use App\Models\Admin;
use App\Models\DataInstansi;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;

use Database\Seeders\Rbac\RbacPermissionSeeder;
use Mockery;
use Tests\TestCase;

class RegistrasiSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['captcha.enabled' => false]);
        Storage::fake('local');
    }

    public function test_registration_form_and_scoped_captcha_render_for_guests_and_dead_unduh_route_is_removed(): void
    {
        $response = $this->get(route('registrasi.form'));

        $response->assertOk()
            ->assertSee('Registrasi Instansi')
            ->assertSee('captcha_image')
            ->assertSee('name="website_url"', false);

        $captcha = $this->getJson(route('registrasi.captcha'));
        $captcha->assertOk()
            ->assertJsonStructure(['image']);
        $this->assertStringStartsWith('data:image/svg+xml;base64,', (string) $captcha->json('image'));

        // Legacy unauthenticated unduh route must not exist
        $this->get('/registrasi/1/unduh')->assertNotFound();
    }

    public function test_authenticated_user_cannot_access_guest_registration_routes(): void
    {
        $admin = Admin::create(['username' => 'auth_guest_check']);
        $user = User::forceCreate([
            'name' => 'Admin Auth',
            'email' => 'admin-auth@example.test',
            'username' => 'auth_guest_check',
            'password' => Hash::make('Password#123'),
            'is_aktif' => 'aktif',
            'user_type' => Admin::class,
            'user_id' => $admin->id,
        ]);

        $this->actingAs($user)
            ->get(route('registrasi.form'))
            ->assertRedirect('/dashboard');
    }

    public function test_honeypot_rejects_bot_registration_immediately(): void
    {
        $response = $this->postJson(route('registrasi.store'), [
            'nama_instansi' => 'Bot Instansi',
            'telepon' => '08123456789',
            'email' => 'bot@example.test',
            'username_regis' => 'bot_instansi',
            'password' => 'StrongPass123',
            'password_confirmation' => 'StrongPass123',
            'filename' => 'surat-fake.pdf',
            'agree_terms' => '1',
            'captcha_code' => 'ABCDE',
            'website_url' => 'https://spam.example.test',
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseMissing('data_instansi', ['email' => 'bot@example.test']);
    }

    public function test_wrong_captcha_is_rejected_and_does_not_create_instansi(): void
    {
        $this->get(route('registrasi.form'));

        $pdf = UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf');
        $upload = $this->postJson(route('registrasi.upload'), [
            'data_upload_surat' => $pdf,
        ])->assertOk();

        $filename = (string) $upload->json('response.filename');

        $this->postJson(route('registrasi.store'), [
            'nama_instansi' => 'RSUD Uji Captcha',
            'telepon' => '08123456789',
            'email' => 'captcha@example.test',
            'username_regis' => 'rsud_captcha',
            'password' => 'StrongPass123',
            'password_confirmation' => 'StrongPass123',
            'filename' => $filename,
            'agree_terms' => '1',
            'captcha_code' => 'ZZZZZ',
        ])->assertStatus(422)
            ->assertJsonPath('response.captcha_code.0', 'Kode keamanan tidak sesuai atau sudah kedaluwarsa.');

        $this->assertDatabaseMissing('data_instansi', ['email' => 'captcha@example.test']);
    }

    public function test_upload_rejects_dangerous_files_stores_privately_and_enforces_session_ownership(): void
    {
        // Reject executable/script upload
        $phpFile = UploadedFile::fake()->create('shell.php', 10, 'application/x-httpd-php');
        $this->postJson(route('registrasi.upload'), [
            'data_upload_surat' => $phpFile,
        ])->assertStatus(422);

        // Valid PDF upload goes into private temp directory with UUID filename
        $pdf1 = UploadedFile::fake()->create('my surat..pdf', 120, 'application/pdf');
        $res1 = $this->postJson(route('registrasi.upload'), [
            'data_upload_surat' => $pdf1,
        ])->assertOk();

        $filename1 = (string) $res1->json('response.filename');
        $this->assertMatchesRegularExpression('/^surat-[0-9a-f-]{36}\.pdf$/', $filename1);
        Storage::disk('local')->assertExists(RegistrasiController::PATH_SURAT_TEMP . $filename1);
        Storage::disk('local')->assertMissing('public/instansi/surat-pernyataan/data/temp/' . $filename1);

        // Re-uploading in same session deletes previous unsubmitted temp file
        $pdf2 = UploadedFile::fake()->create('surat-baru.pdf', 120, 'application/pdf');
        $res2 = $this->postJson(route('registrasi.upload'), [
            'data_upload_surat' => $pdf2,
        ])->assertOk();

        $filename2 = (string) $res2->json('response.filename');
        Storage::disk('local')->assertMissing(RegistrasiController::PATH_SURAT_TEMP . $filename1);
        Storage::disk('local')->assertExists(RegistrasiController::PATH_SURAT_TEMP . $filename2);

        // Attempting to delete a filename not owned by this session returns 403
        Storage::disk('local')->put(RegistrasiController::PATH_SURAT_TEMP . 'victim-file.pdf', 'secret');
        $this->deleteJson(route('registrasi.delete'), [
            'filename' => 'victim-file.pdf',
        ])->assertStatus(403);
        Storage::disk('local')->assertExists(RegistrasiController::PATH_SURAT_TEMP . 'victim-file.pdf');
    }

    public function test_store_blocks_file_hijacking_weak_password_and_reserved_usernames(): void
    {
        $mockCaptcha = Mockery::mock(LocalCaptchaService::class);
        $mockCaptcha->shouldReceive('shouldUseLocalCaptcha')->andReturn(true);
        $mockCaptcha->shouldReceive('verify')->andReturn(true);
        $this->app->instance(LocalCaptchaService::class, $mockCaptcha);

        // Seed an existing permanent file belonging to another instansi
        Storage::disk('local')->put(RegistrasiController::PATH_SURAT . 'other-instansi.pdf', 'confidential');

        // Weak password + reserved username rejected at validation
        $this->postJson(route('registrasi.store'), [
            'nama_instansi' => 'Instansi Uji Validasi',
            'telepon' => '08123456789',
            'email' => 'weak@example.test',
            'username_regis' => 'superadmin',
            'password' => '12345678',
            'password_confirmation' => '12345678',
            'filename' => 'other-instansi.pdf',
            'agree_terms' => '1',
            'captcha_code' => 'VALID',
        ])->assertStatus(422)
            ->assertJsonStructure(['response' => ['username_regis', 'password']]);

        // Hijacking another instansi's permanent file without session ownership rejected with 422
        $this->postJson(route('registrasi.store'), [
            'nama_instansi' => 'Instansi Pembajak File',
            'telepon' => '08123456789',
            'email' => 'hijack@example.test',
            'username_regis' => 'instansi_hijack',
            'password' => 'StrongPass123',
            'password_confirmation' => 'StrongPass123',
            'filename' => 'other-instansi.pdf',
            'agree_terms' => '1',
            'captcha_code' => 'VALID',
        ])->assertStatus(422);

        $this->assertDatabaseMissing('data_instansi', ['email' => 'hijack@example.test']);
    }

    public function test_valid_public_registration_commits_private_file_and_super_admin_can_download(): void
    {
        $this->seed(RbacPermissionSeeder::class);

        $mockCaptcha = Mockery::mock(LocalCaptchaService::class);
        $mockCaptcha->shouldReceive('shouldUseLocalCaptcha')->andReturn(true);
        $mockCaptcha->shouldReceive('verify')->once()->andReturn(true);
        $this->app->instance(LocalCaptchaService::class, $mockCaptcha);

        $pdf = UploadedFile::fake()->create('surat-resmi.pdf', 150, 'application/pdf');
        $upload = $this->postJson(route('registrasi.upload'), [
            'data_upload_surat' => $pdf,
        ])->assertOk();
        $filename = (string) $upload->json('response.filename');

        $this->postJson(route('registrasi.store'), [
            'nama_instansi' => 'RSUD Harapan Aman',
            'telepon' => '081234567890',
            'email' => 'Admin@HarapanAman.id',
            'username_regis' => 'rsud_harapan_aman',
            'password' => 'StrongPass123',
            'password_confirmation' => 'StrongPass123',
            'filename' => $filename,
            'agree_terms' => '1',
            'captcha_code' => 'VALID',
        ])->assertOk();

        $instansi = DataInstansi::withoutGlobalScope('statusAktif')
            ->where('email', 'admin@harapanaman.id')
            ->firstOrFail();

        $this->assertSame('N', $instansi->status);
        $this->assertSame('Menunggu', $instansi->status_reg);
        $this->assertSame($filename, $instansi->surat_pernyataan);

        Storage::disk('local')->assertMissing(RegistrasiController::PATH_SURAT_TEMP . $filename);
        Storage::disk('local')->assertExists(RegistrasiController::PATH_SURAT . $filename);

        $this->assertDatabaseHas('users', [
            'username' => 'rsud_harapan_aman',
            'email' => 'admin@harapanaman.id',
            'is_aktif' => 'tidak',
        ]);

        // Super Admin can download the private surat pernyataan
        $role = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $role->syncPermissions(Permission::pluck('name')->all());
        $adminModel = Admin::create(['username' => 'sa_dl']);
        $superAdmin = User::forceCreate([
            'name' => 'Super Admin',
            'email' => 'sa-dl@example.test',
            'username' => 'sa_dl',
            'password' => Hash::make('Password#123'),
            'is_aktif' => 'aktif',
            'user_type' => Admin::class,
            'user_id' => $adminModel->id,
        ]);
        $superAdmin->assignRole($role);

        $this->actingAs($superAdmin)
            ->get(route('data-instansi.unduh-surat', $instansi->id))
            ->assertOk();
    }

    public function test_registration_store_endpoint_is_rate_limited(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->postJson(route('registrasi.store'), [])->assertStatus(422);
        }

        $this->postJson(route('registrasi.store'), [])->assertStatus(429);
    }
}
