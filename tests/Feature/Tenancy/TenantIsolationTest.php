<?php

namespace Tests\Feature\Tenancy;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\Admin;
use App\Models\Anggota;
use App\Models\DataInstansi;
use App\Models\DataInstansiSubscribeLog;
use App\Models\DataKpi;
use App\Models\DataManajemen;
use App\Models\EDokumen;
use App\Models\Forum;
use App\Models\ForumKomentar;
use App\Models\MasterAreaKinerjaUtama;
use App\Models\MasterJabatan;
use App\Models\MasterJenisPekerjaan;
use App\Models\MasterNamaKpi;
use App\Models\MasterPrioritasPekerjaan;
use App\Models\MasterUnitKerja;
use App\Models\Permission;
use App\Models\ProgramKerjaBiaya;
use App\Models\ProgramKerjaData;
use App\Models\ProgramKerjaDokumen;
use App\Models\ProgramKerjaPekerjaan;
use App\Models\Role;
use App\Models\User;

use Database\Seeders\Rbac\RbacPermissionSeeder;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    private array $fx = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RbacPermissionSeeder::class);
        $this->fx = $this->createTwoTenantFixtures();
    }

    private function createTwoTenantFixtures(): array
    {
        $roleSuper = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web'], [
            'ubah_data_user_lain' => 'ya',
            'lihat_data_user_lain' => 'ya',
        ]);
        $roleAdminInstansi = Role::firstOrCreate(['name' => 'Admin Instansi', 'guard_name' => 'web'], [
            'ubah_data_user_lain' => 'ya',
            'lihat_data_user_lain' => 'ya',
        ]);
        $roleManajemenRestricted = Role::firstOrCreate(['name' => 'Manajemen Restricted', 'guard_name' => 'web'], [
            'ubah_data_user_lain' => 'tidak',
            'lihat_data_user_lain' => 'tidak',
        ]);

        // Re-sync all permissions to test roles so route permission middleware passes for HTTP checks
        $allPerms = Permission::pluck('name')->all();
        $roleSuper->syncPermissions($allPerms);
        $roleAdminInstansi->syncPermissions($allPerms);
        $roleManajemenRestricted->syncPermissions($allPerms);

        // Super Admin
        $adminModel = Admin::create(['username' => 'superadmin_test']);
        $superAdmin = $this->createUser('superadmin_test', Admin::class, $adminModel->id, $roleSuper);

        // Shared Master Jenis Pekerjaan
        $jenisPekerjaan = MasterJenisPekerjaan::create(['nama' => 'Operasional']);

        $tenants = [];

        foreach (['A', 'B'] as $label) {
            $instansi = DataInstansi::create([
                'nama_instansi' => 'Instansi ' . $label,
                'kode_instansi' => 'INS-' . $label,
                'alamat' => 'Jl. ' . $label,
                'email' => 'instansi' . strtolower($label) . '@example.test',
                'telepon' => '0812345678',
                'status' => 'Y',
                'status_reg' => 'Setuju',
                'expired_date' => now()->addYear()->toDateString(),
            ]);

            $adminInstansiUser = $this->createUser('admin_' . strtolower($label), DataInstansi::class, $instansi->id, $roleAdminInstansi);

            $jabatan = MasterJabatan::create(['nama' => 'Kepala ' . $label, 'status' => 'Y', 'instansi_id' => $instansi->id]);
            $unitKerja = MasterUnitKerja::create(['nama' => 'Unit ' . $label, 'status' => 'Y', 'instansi_id' => $instansi->id]);
            $prioritas = MasterPrioritasPekerjaan::create(['nama' => 'Tinggi ' . $label, 'warna' => '#ff0000', 'instansi_id' => $instansi->id]);

            $manajemenLeader = DataManajemen::create([
                'noreg' => 'REG-' . $label . '-1',
                'nama_lengkap' => 'Leader Proker ' . $label,
                'kelamin' => 'L',
                'jabatan' => $jabatan->id,
                'unit_kerja_id' => $unitKerja->id,
                'status' => 'Y',
                'instansi_id' => $instansi->id,
                'no_hp' => '08111',
            ]);
            $manajemenLeaderUser = $this->createUser('leader_' . strtolower($label), DataManajemen::class, $manajemenLeader->id, $roleManajemenRestricted);

            $manajemenStaff = DataManajemen::create([
                'noreg' => 'REG-' . $label . '-2',
                'nama_lengkap' => 'Staff Pekerjaan ' . $label,
                'kelamin' => 'P',
                'jabatan' => $jabatan->id,
                'unit_kerja_id' => $unitKerja->id,
                'status' => 'Y',
                'instansi_id' => $instansi->id,
                'no_hp' => '08222',
            ]);
            $manajemenStaffUser = $this->createUser('staff_' . strtolower($label), DataManajemen::class, $manajemenStaff->id, $roleManajemenRestricted);

            $manajemenOther = DataManajemen::create([
                'noreg' => 'REG-' . $label . '-3',
                'nama_lengkap' => 'Other Manajemen ' . $label,
                'kelamin' => 'L',
                'jabatan' => $jabatan->id,
                'unit_kerja_id' => $unitKerja->id,
                'status' => 'Y',
                'instansi_id' => $instansi->id,
                'no_hp' => '08333',
            ]);
            $manajemenOtherUser = $this->createUser('other_' . strtolower($label), DataManajemen::class, $manajemenOther->id, $roleManajemenRestricted);

            $anggota = Anggota::create([
                'nama_anggota' => 'Karyawan ' . $label,
                'instansi_id' => $instansi->id,
            ]);

            $area = MasterAreaKinerjaUtama::create([
                'nama' => 'Area ' . $label,
                'tahun' => date('Y'),
                'instansi_id' => $instansi->id,
            ]);

            $namaKpi = MasterNamaKpi::create([
                'nama' => 'KPI Nama ' . $label,
                'area_kinerja_utama_id' => $area->id,
            ]);

            $kpi = DataKpi::create([
                'area_kinerja' => $area->id,
                'nama' => $namaKpi->id,
                'target' => 100,
                'tahun' => date('Y'),
                'bobot' => 10,
                'pembanding_id' => 1,
                'unit_pengukuran_id' => 1,
                'instansi_id' => $instansi->id,
            ]);

            $proker = ProgramKerjaData::create([
                'nama_program_kerja' => 'Proker ' . $label,
                'instansi_id' => $instansi->id,
                'leader_id' => $manajemenLeader->id,
                'mulai_program_kerja' => now()->toDateString(),
                'batas_waktu' => now()->addMonth()->toDateString(),
                'status_program_kerja' => 'aktif',
                'status_pengerjaan' => 'berjalan',
            ]);

            $biaya = ProgramKerjaBiaya::create([
                'program_kerja_id' => $proker->id,
                'total_biaya' => 1000000,
                'catatan' => 'Biaya ' . $label,
            ]);

            $pekerjaanLeader = ProgramKerjaPekerjaan::create([
                'program_kerja_id' => $proker->id,
                'judul' => 'Pekerjaan Leader ' . $label,
                'batas_waktu' => now()->addDays(10)->toDateTimeString(),
                'prioritas_id' => $prioritas->id,
                'jenis_pekerjaan_id' => $jenisPekerjaan->id,
                'leader_id' => $manajemenLeader->id,
                'kpi_id' => $kpi->id,
                'status_pekerjaan' => 'doing',
                'anggaran' => 500000,
                'biaya' => 100000,
            ]);

            $pekerjaanStaff = ProgramKerjaPekerjaan::create([
                'program_kerja_id' => $proker->id,
                'judul' => 'Pekerjaan Staff ' . $label,
                'batas_waktu' => now()->addDays(12)->toDateTimeString(),
                'prioritas_id' => $prioritas->id,
                'jenis_pekerjaan_id' => $jenisPekerjaan->id,
                'leader_id' => $manajemenStaff->id,
                'kpi_id' => $kpi->id,
                'status_pekerjaan' => 'doing',
                'anggaran' => 400000,
                'biaya' => 50000,
            ]);

            $dokumen = ProgramKerjaDokumen::create([
                'pekerjaan_id' => $pekerjaanLeader->id,
                'nama_dokumen' => 'dok-' . strtolower($label) . '.pdf',
                'type_dokumen' => 'pdf',
                'ukuran_dokumen' => 1024,
            ]);

            $eDokumen = EDokumen::create([
                'nama' => 'EDok ' . $label,
                'instansi_id' => $instansi->id,
                'nama_dokumen' => 'edok-' . strtolower($label) . '.pdf',
                'type_dokumen' => 'pdf',
                'ukuran_dokumen' => 2048,
            ]);

            $forum = Forum::create([
                'judul' => 'Forum ' . $label,
                'isi' => 'Isi forum ' . $label,
                'user_id' => $adminInstansiUser->id,
                'instansi_id' => $instansi->id,
            ]);

            $komentar = ForumKomentar::create([
                'forum_id' => $forum->id,
                'user_id' => $adminInstansiUser->id,
                'komentar' => 'Komentar ' . $label,
                'status' => 'tampil',
            ]);

            $subLog = DataInstansiSubscribeLog::create([
                'instansi_id' => $instansi->id,
                'nama_paket' => 'Pro ' . $label,
                'lama_hari' => 365,
                'mode' => 'aktivasi',
                'expired_sesudah' => now()->addYear()->toDateString(),
                'created_by' => $superAdmin->id,
            ]);

            $tenants[$label] = compact(
                'instansi',
                'adminInstansiUser',
                'jabatan',
                'unitKerja',
                'prioritas',
                'manajemenLeader',
                'manajemenLeaderUser',
                'manajemenStaff',
                'manajemenStaffUser',
                'manajemenOther',
                'manajemenOtherUser',
                'anggota',
                'area',
                'namaKpi',
                'kpi',
                'proker',
                'biaya',
                'pekerjaanLeader',
                'pekerjaanStaff',
                'dokumen',
                'eDokumen',
                'forum',
                'komentar',
                'subLog'
            );
        }

        // Orphan non-admin user (no valid tenant)
        $orphanUser = $this->createUser('orphan_user', DataManajemen::class, 999999, $roleAdminInstansi);

        return [
            'superAdmin' => $superAdmin,
            'orphanUser' => $orphanUser,
            'A' => $tenants['A'],
            'B' => $tenants['B'],
        ];
    }

    private function createUser(string $username, string $userType, int $userId, Role $role): User
    {
        $user = new User;
        $user->forceFill([
            'username' => $username,
            'name' => $username,
            'email' => $username . '@example.test',
            'password' => Hash::make('Password#123'),
            'is_aktif' => 'aktif',
            'user_type' => $userType,
            'user_id' => $userId,
        ])->save();

        $user->assignRole($role);

        return $user;
    }

    public function test_admin_instansi_only_sees_own_tenant_across_all_models(): void
    {
        Auth::login($this->fx['A']['adminInstansiUser']);

        $this->assertEquals([$this->fx['A']['instansi']->id], DataInstansi::pluck('id')->all());
        $this->assertEquals([$this->fx['A']['proker']->id], ProgramKerjaData::pluck('id')->all());
        $this->assertEquals([$this->fx['A']['kpi']->id], DataKpi::pluck('id')->all());
        $this->assertEquals([$this->fx['A']['eDokumen']->id], EDokumen::pluck('id')->all());
        $this->assertEquals([$this->fx['A']['forum']->id], Forum::pluck('id')->all());
        $this->assertEquals([$this->fx['A']['komentar']->id], ForumKomentar::pluck('id')->all());
        $this->assertEquals([$this->fx['A']['anggota']->id], Anggota::pluck('id')->all());
        $this->assertEquals([$this->fx['A']['area']->id], MasterAreaKinerjaUtama::pluck('id')->all());
        $this->assertEquals([$this->fx['A']['namaKpi']->id], MasterNamaKpi::pluck('id')->all());
        $this->assertEquals([$this->fx['A']['jabatan']->id], MasterJabatan::pluck('id')->all());
        $this->assertEquals([$this->fx['A']['unitKerja']->id], MasterUnitKerja::pluck('id')->all());
        $this->assertEquals([$this->fx['A']['prioritas']->id], MasterPrioritasPekerjaan::pluck('id')->all());
        $this->assertEquals([$this->fx['A']['biaya']->id], ProgramKerjaBiaya::pluck('id')->all());
        $this->assertEquals([$this->fx['A']['dokumen']->id], ProgramKerjaDokumen::pluck('id')->all());
        $this->assertEquals([$this->fx['A']['subLog']->id], DataInstansiSubscribeLog::pluck('id')->all());

        // DataManajemen must only return Instansi A's 3 manajemen records
        $manajemenIds = DataManajemen::pluck('id')->sort()->values()->all();
        $expectedManajemenA = collect([
            $this->fx['A']['manajemenLeader']->id,
            $this->fx['A']['manajemenStaff']->id,
            $this->fx['A']['manajemenOther']->id,
        ])->sort()->values()->all();
        $this->assertEquals($expectedManajemenA, $manajemenIds);

        // ProgramKerjaPekerjaan must only return Instansi A's 2 pekerjaan
        $pekerjaanIds = ProgramKerjaPekerjaan::pluck('id')->sort()->values()->all();
        $expectedPekerjaanA = collect([
            $this->fx['A']['pekerjaanLeader']->id,
            $this->fx['A']['pekerjaanStaff']->id,
        ])->sort()->values()->all();
        $this->assertEquals($expectedPekerjaanA, $pekerjaanIds);
    }

    public function test_manajemen_cannot_find_other_tenant_parent_or_child_models(): void
    {
        Auth::login($this->fx['A']['manajemenLeaderUser']);

        $this->assertNull(DataInstansi::find($this->fx['B']['instansi']->id));
        $this->assertNull(DataManajemen::find($this->fx['B']['manajemenLeader']->id));
        $this->assertNull(ProgramKerjaData::find($this->fx['B']['proker']->id));
        $this->assertNull(ProgramKerjaPekerjaan::find($this->fx['B']['pekerjaanLeader']->id));
        $this->assertNull(ProgramKerjaDokumen::find($this->fx['B']['dokumen']->id));
        $this->assertNull(ProgramKerjaBiaya::find($this->fx['B']['biaya']->id));
        $this->assertNull(MasterNamaKpi::find($this->fx['B']['namaKpi']->id));
        $this->assertNull(ForumKomentar::find($this->fx['B']['komentar']->id));
        $this->assertNull(DataInstansiSubscribeLog::find($this->fx['B']['subLog']->id));
    }

    public function test_non_admin_without_valid_tenant_fails_closed_with_zero_records(): void
    {
        Auth::login($this->fx['orphanUser']);

        $this->assertCount(0, DataInstansi::all());
        $this->assertCount(0, DataManajemen::all());
        $this->assertCount(0, ProgramKerjaData::all());
        $this->assertCount(0, ProgramKerjaPekerjaan::all());
        $this->assertCount(0, ProgramKerjaDokumen::all());
        $this->assertCount(0, DataKpi::all());
        $this->assertCount(0, Forum::all());
        $this->assertCount(0, ForumKomentar::all());
    }

    public function test_super_admin_sees_all_tenants(): void
    {
        Auth::login($this->fx['superAdmin']);

        $this->assertCount(2, DataInstansi::all());
        $this->assertCount(2, ProgramKerjaData::all());
        $this->assertCount(4, ProgramKerjaPekerjaan::all());
        $this->assertCount(6, DataManajemen::all());
        $this->assertCount(2, ProgramKerjaDokumen::all());
        $this->assertCount(2, ForumKomentar::all());
    }

    public function test_creating_tenant_model_forces_authenticated_users_instansi_id(): void
    {
        Auth::login($this->fx['A']['adminInstansiUser']);

        $created = Anggota::create([
            'nama_anggota' => 'Percobaan Cross Tenant',
            'instansi_id' => $this->fx['B']['instansi']->id,
        ]);

        $this->assertEquals($this->fx['A']['instansi']->id, $created->instansi_id);
    }

    public function test_http_cross_tenant_endpoints_block_access_to_other_instansi(): void
    {
        $userA = $this->fx['A']['adminInstansiUser'];

        // Preview & edit DataManajemen belonging to Instansi B
        $this->actingAs($userA)
            ->getJson(route('data-manajemen.preview', $this->fx['B']['manajemenLeader']->id))
            ->assertNotFound();

        $this->actingAs($userA)
            ->getJson(route('data-manajemen.edit', $this->fx['B']['manajemenLeader']->id))
            ->assertNotFound();

        $this->actingAs($userA)
            ->getJson(route('data-manajemen.edit-akun-user', $this->fx['A']['manajemenLeader']->id))
            ->assertOk();

        $this->actingAs($userA)
            ->getJson(route('data-manajemen.edit-akun-user', $this->fx['B']['manajemenLeader']->id))
            ->assertNotFound();

        $this->actingAs($userA)
            ->putJson(route('data-manajemen.update-akun-user', $this->fx['B']['manajemenLeader']->id), [
                'username' => 'hijack_sdm_b',
                'password' => 'Password#999',
            ])
            ->assertNotFound();

        // Download & delete ProgramKerjaDokumen belonging to Instansi B
        $this->actingAs($userA)
            ->get(route('program-kerja.dokumen.show', [$this->fx['B']['proker']->id, $this->fx['B']['dokumen']->id]))
            ->assertNotFound();

        $this->actingAs($userA)
            ->deleteJson(route('program-kerja.dokumen.hapus.destroy', $this->fx['B']['proker']->id), ['item' => $this->fx['B']['dokumen']->id])
            ->assertNotFound();

        // Edit MasterNamaKpi of Instansi B using Instansi A's area URL
        $this->actingAs($userA)
            ->getJson(route('area-kinerja-utama.nama-kpi.edit', [$this->fx['A']['area']->id, $this->fx['B']['namaKpi']->id]))
            ->assertNotFound();

        // Post comment into Instansi B's forum
        $this->actingAs($userA)
            ->postJson(route('forum-interaksi.send-komentar'), [
                'forumId' => $this->fx['B']['forum']->id,
                'komentar' => 'Komentar lintas tenant',
            ])
            ->assertStatus(422);

        $this->assertDatabaseMissing('forum_komentar', [
            'forum_id' => $this->fx['B']['forum']->id,
            'komentar' => 'Komentar lintas tenant',
        ]);
    }

    public function test_proker_leader_can_crud_all_pekerjaan_and_update_proker_while_pekerjaan_leader_can_only_update_own(): void
    {
        $prokerId = $this->fx['A']['proker']->id;
        $pekerjaanLeaderId = $this->fx['A']['pekerjaanLeader']->id;
        $pekerjaanStaffId = $this->fx['A']['pekerjaanStaff']->id;
        $prokerLeader = $this->fx['A']['manajemenLeaderUser'];
        $staffLeader = $this->fx['A']['manajemenStaffUser'];
        $otherManajemen = $this->fx['A']['manajemenOtherUser'];

        // 1. Leader Proker (A1) BISA update Proker + CRUD penuh pekerjaan di dalamnya (termasuk pekerjaan milik Staff A2)
        $this->actingAs($prokerLeader)
            ->getJson(route('program-kerja.semua.edit', $prokerId))
            ->assertOk();

        $this->actingAs($prokerLeader)
            ->patchJson(route('program-kerja.semua.update-status', $prokerId), ['statusPengerjaan' => 'berjalan'])
            ->assertOk();

        $this->actingAs($prokerLeader)
            ->postJson(route('program-kerja.pekerjaan.store', $prokerId), [
                'namaPekerjaan' => 'Pekerjaan Baru Oleh Leader Proker',
                'prioritasPekerjaan' => $this->fx['A']['prioritas']->id,
                'anggaranBiayaPekerjaan' => 50000,
                'batasWaktu' => now()->addDays(5)->format('Y-m-d H:i'),
                'statusPekerjaan' => 'todo',
                'leaderPekerjaan' => $this->fx['A']['manajemenStaff']->id,
            ])
            ->assertOk();

        $createdByLeader = ProgramKerjaPekerjaan::where('judul', 'Pekerjaan Baru Oleh Leader Proker')->first();
        $this->assertNotNull($createdByLeader);

        $this->actingAs($prokerLeader)
            ->getJson(route('program-kerja.pekerjaan.show', [$prokerId, $pekerjaanStaffId]))
            ->assertOk();

        $this->actingAs($prokerLeader)
            ->patchJson(route('program-kerja.pekerjaan.update-status', [$prokerId, $pekerjaanStaffId]), [
                'statusPekerjaan' => 'done',
            ])
            ->assertOk();

        $this->actingAs($prokerLeader)
            ->deleteJson(route('program-kerja.pekerjaan.destroy', [$prokerId, $createdByLeader->id]))
            ->assertOk();

        // 2. Hanya Leader Pekerjaan (A2):
        //    - BISA melihat Proker induk & update pekerjaannya sendiri
        //    - TIDAK BISA edit/update Proker induk
        //    - TIDAK BISA tambah pekerjaan baru, validasi, atau hapus pekerjaannya sendiri
        //    - TIDAK BISA lihat/update pekerjaan milik orang lain (pekerjaanLeader)
        $this->actingAs($staffLeader)
            ->get(route('program-kerja.pekerjaan.index', $prokerId))
            ->assertOk();

        $this->actingAs($staffLeader)
            ->getJson(route('program-kerja.semua.edit', $prokerId))
            ->assertNotFound();

        $this->actingAs($staffLeader)
            ->patchJson(route('program-kerja.semua.update-status', $prokerId), ['statusPengerjaan' => 'pending'])
            ->assertStatus(400);

        $this->actingAs($staffLeader)
            ->postJson(route('program-kerja.pekerjaan.store', $prokerId), [
                'namaPekerjaan' => 'Percobaan Tambah Oleh Staff',
                'prioritasPekerjaan' => $this->fx['A']['prioritas']->id,
                'anggaranBiayaPekerjaan' => 10000,
                'batasWaktu' => now()->addDays(5)->format('Y-m-d H:i'),
                'statusPekerjaan' => 'todo',
                'leaderPekerjaan' => $this->fx['A']['manajemenStaff']->id,
            ])
            ->assertForbidden();

        $this->actingAs($staffLeader)
            ->patchJson(route('program-kerja.pekerjaan.update-status', [$prokerId, $pekerjaanStaffId]), [
                'statusPekerjaan' => 'doing',
            ])
            ->assertOk();

        $this->actingAs($staffLeader)
            ->deleteJson(route('program-kerja.pekerjaan.destroy', [$prokerId, $pekerjaanStaffId]))
            ->assertForbidden();

        $this->actingAs($staffLeader)
            ->postJson(route('program-kerja.pekerjaan.validasi', $prokerId), ['id' => $pekerjaanStaffId])
            ->assertForbidden();

        $this->actingAs($staffLeader)
            ->getJson(route('program-kerja.pekerjaan.show', [$prokerId, $pekerjaanLeaderId]))
            ->assertNotFound();

        // 3. Manajemen lain (A3, bukan leader proker maupun pekerjaan) tetap diblokir penuh
        $this->actingAs($otherManajemen)
            ->getJson(route('program-kerja.pekerjaan.show', [$prokerId, $pekerjaanStaffId]))
            ->assertNotFound();

        $this->actingAs($otherManajemen)
            ->patchJson(route('program-kerja.pekerjaan.update-status', [$prokerId, $pekerjaanStaffId]), [
                'statusPekerjaan' => 'todo',
            ])
            ->assertNotFound();
    }

    public function test_expired_instansi_is_blocked_on_datatable_endpoints(): void
    {
        $this->fx['A']['instansi']->update(['expired_date' => now()->subDay()->toDateString()]);

        $this->actingAs($this->fx['A']['adminInstansiUser'])
            ->postJson(route('program-kerja.semua.datatable'))
            ->assertForbidden();
    }

    public function test_data_instansi_is_restricted_to_super_admin_only(): void
    {
        $userA = $this->fx['A']['adminInstansiUser'];
        $manajemenA = $this->fx['A']['manajemenLeaderUser'];
        $instansiA = $this->fx['A']['instansi'];
        $instansiB = $this->fx['B']['instansi'];

        // Admin Instansi & Manajemen dilarang mengakses seluruh endpoint /data-instansi (403 Forbidden)
        foreach ([$userA, $manajemenA] as $nonAdmin) {
            $this->actingAs($nonAdmin)->get(route('data-instansi.index'))->assertForbidden();
            $this->actingAs($nonAdmin)
                ->postJson(route('data-instansi.datatable'), ['draw' => 1, 'start' => 0, 'length' => 10])
                ->assertForbidden();
            $this->actingAs($nonAdmin)->getJson(route('data-instansi.preview', $instansiA->id))->assertForbidden();
            $this->actingAs($nonAdmin)->getJson(route('data-instansi.edit', $instansiA->id))->assertForbidden();
            $this->actingAs($nonAdmin)->getJson(route('data-instansi.edit-akun-user', $instansiA->id))->assertForbidden();
            $this->actingAs($nonAdmin)->getJson(route('data-instansi.riwayat-subscribe', $instansiA->id))->assertForbidden();
            $this->actingAs($nonAdmin)->putJson(route('data-instansi.update-akun-user', $instansiB->id), [
                'username' => 'hijack_b',
                'password' => 'Password#999',
            ])->assertForbidden();
            $this->actingAs($nonAdmin)->deleteJson(route('data-instansi.destroy', $instansiA->id))->assertForbidden();
        }

        // Super Admin dapat mengakses penuh /data-instansi dan membuat akun login instansi baru
        $this->actingAs($this->fx['superAdmin'])->get(route('data-instansi.index'))->assertOk();
        $dtSuper = $this->actingAs($this->fx['superAdmin'])
            ->postJson(route('data-instansi.datatable'), ['draw' => 1, 'start' => 0, 'length' => 10])
            ->assertOk();
        $this->assertSame(2, (int) $dtSuper->json('recordsTotal'));
        $this->actingAs($this->fx['superAdmin'])->getJson(route('data-instansi.preview', $instansiA->id))->assertOk();

        $instansiBaru = DataInstansi::create([
            'nama_instansi' => 'Instansi Tanpa Akun',
            'kode_instansi' => 'INS-NEW',
            'email' => 'baru@example.test',
            'status' => 'Y',
            'status_reg' => 'Setuju',
            'expired_date' => now()->addYear()->toDateString(),
        ]);

        $this->actingAs($this->fx['superAdmin'])
            ->putJson(route('data-instansi.update-akun-user', $instansiBaru->id), [
                'username' => 'admin_baru_test',
                'password' => 'Password#1234',
            ])
            ->assertOk();

        $this->assertDatabaseHas('users', [
            'username' => 'admin_baru_test',
            'user_type' => DataInstansi::class,
            'user_id' => $instansiBaru->id,
        ]);
    }
}
