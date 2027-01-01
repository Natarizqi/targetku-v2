<?php

namespace Tests\Feature\Setting;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

use App\Livewire\Setting\DetailPanduanSistem;
use App\Livewire\Setting\DetailPremiumBonus;
use App\Livewire\Setting\DetailPromosiProduk;
use App\Livewire\Setting\PanduanSistemLampiranFile;
use App\Livewire\Setting\PanduanSistemThumbnail;
use App\Livewire\Setting\PremiumBonusLampiranFile;
use App\Livewire\Setting\PremiumBonusThumbnail;
use App\Livewire\Setting\PromosiProdukThumbnail;

use App\Models\Admin;
use App\Models\PanduanSistem;
use App\Models\Permission;
use App\Models\PremiumBonus;
use App\Models\PromosiProduk;
use App\Models\Role;
use App\Models\SistemParameter;
use App\Models\User;

use Database\Seeders\Rbac\RbacPermissionSeeder;
use Livewire\Livewire;
use Tests\TestCase;

class CatalogSettingTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RbacPermissionSeeder::class);

        $role = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web'], [
            'ubah_data_user_lain' => 'ya',
            'lihat_data_user_lain' => 'ya',
        ]);
        $role->syncPermissions(Permission::pluck('name')->all());

        $admin = Admin::create(['username' => 'superadmin_setting']);

        $this->superAdmin = User::forceCreate([
            'name' => 'Super Admin',
            'email' => 'superadmin-setting@example.test',
            'username' => 'superadmin_setting',
            'password' => Hash::make('Password#123'),
            'is_aktif' => 'aktif',
            'user_type' => Admin::class,
            'user_id' => $admin->id,
        ]);
        $this->superAdmin->assignRole($role);
    }

    public function test_setting_datatables_render_edit_and_delete_action_buttons(): void
    {
        $bonus = PremiumBonus::create([
            'judul' => 'Template KPI Premium',
            'deskripsi' => 'Deskripsi bonus premium',
            'unggulan' => 'ya',
        ]);

        $promosi = PromosiProduk::create([
            'judul' => 'Paket Pendampingan RS',
            'deskripsi' => 'Deskripsi promosi produk',
        ]);

        $panduan = PanduanSistem::create([
            'judul' => 'Panduan Awal',
            'deskripsi' => 'Deskripsi panduan sistem',
        ]);

        $pesan = SistemParameter::create([
            'nama_parameter' => 'welcome_banner',
            'isi' => 'Selamat datang di TargetKu',
            'kategori_parameter' => 'pesan_sistem',
        ]);

        $bonusAction = $this->actingAs($this->superAdmin)
            ->postJson(route('premium-bonus.datatable'))
            ->assertOk()
            ->json('data.0.action');

        $this->assertStringContainsString("editBonus({$bonus->id})", $bonusAction);
        $this->assertStringContainsString("hapusBonus({$bonus->id})", $bonusAction);

        $promosiAction = $this->actingAs($this->superAdmin)
            ->postJson(route('promosi-produk.datatable'))
            ->assertOk()
            ->json('data.0.action');

        $this->assertStringContainsString("editPromosi({$promosi->id})", $promosiAction);
        $this->assertStringContainsString("hapusPromosi({$promosi->id})", $promosiAction);

        $panduanAction = $this->actingAs($this->superAdmin)
            ->postJson(route('panduan-sistem.datatable'))
            ->assertOk()
            ->json('data.0.action');

        $this->assertStringContainsString("editPanduan({$panduan->id})", $panduanAction);
        $this->assertStringContainsString("hapusPanduan({$panduan->id})", $panduanAction);

        $pesanAction = $this->actingAs($this->superAdmin)
            ->postJson(route('setting.pesan-sistem.datatable'))
            ->assertOk()
            ->json('data.0.action');

        $this->assertStringContainsString("editPesanSistem({$pesan->id})", $pesanAction);
        $this->assertStringContainsString("hapusPesanSistem({$pesan->id})", $pesanAction);
    }

    public function test_promosi_produk_livewire_components_handle_detail_and_edit_events_without_binding_errors(): void
    {
        $promosi = PromosiProduk::create([
            'judul' => 'Workshop Strategi KPI',
            'deskripsi' => 'Detail workshop strategi KPI.',
        ]);

        Livewire::actingAs($this->superAdmin)
            ->test(DetailPromosiProduk::class)
            ->dispatch('detailPromosiProduk', id: $promosi->id)
            ->assertSee('Workshop Strategi KPI')
            ->dispatch('dataPromosiProduk', promosiProdukId: $promosi->id)
            ->assertSee('Workshop Strategi KPI');

        Livewire::actingAs($this->superAdmin)
            ->test(PromosiProdukThumbnail::class)
            ->dispatch('dataPromosiProduk', id: $promosi->id)
            ->assertSet('promosiProdukId', $promosi->id)
            ->dispatch('dataPromosiProduk', promosiProdukId: null)
            ->assertSet('promosiProdukId', null);
    }

    public function test_premium_bonus_and_panduan_livewire_components_handle_detail_and_edit_events(): void
    {
        $bonus = PremiumBonus::create([
            'judul' => 'Checklist Audit Internal',
            'deskripsi' => 'Checklist siap pakai.',
            'unggulan' => 'ya',
        ]);

        $panduan = PanduanSistem::create([
            'judul' => 'Panduan Pengisian KPI',
            'deskripsi' => 'Langkah pengisian KPI.',
        ]);

        Livewire::actingAs($this->superAdmin)
            ->test(DetailPremiumBonus::class)
            ->dispatch('detailPremiumBonus', id: $bonus->id)
            ->assertSee('Checklist Audit Internal')
            ->dispatch('dataPremiumBonus', premiumBonusId: $bonus->id)
            ->assertSee('Checklist Audit Internal');

        Livewire::actingAs($this->superAdmin)
            ->test(PremiumBonusThumbnail::class)
            ->dispatch('dataPremiumBonus', id: $bonus->id)
            ->assertSet('premiumBonusId', $bonus->id);

        Livewire::actingAs($this->superAdmin)
            ->test(PremiumBonusLampiranFile::class)
            ->dispatch('dataPremiumBonus', id: $bonus->id)
            ->assertSet('dataPremiumBonusId', $bonus->id);

        Livewire::actingAs($this->superAdmin)
            ->test(DetailPanduanSistem::class)
            ->dispatch('detailPanduanSistem', id: $panduan->id)
            ->assertSee('Panduan Pengisian KPI');

        Livewire::actingAs($this->superAdmin)
            ->test(PanduanSistemThumbnail::class)
            ->dispatch('dataPanduanSistem', id: $panduan->id)
            ->assertSet('panduanSistemId', $panduan->id);

        Livewire::actingAs($this->superAdmin)
            ->test(PanduanSistemLampiranFile::class)
            ->dispatch('dataPanduanSistem', id: $panduan->id)
            ->assertSet('dataPanduanSistemId', $panduan->id);
    }
}
