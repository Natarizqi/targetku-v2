<?php

namespace Tests\Feature\Instansi;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

use App\Livewire\Instansi\Forum\ForumKomentar as ForumKomentarComponent;

use App\Models\DataInstansi;
use App\Models\Forum;
use App\Models\ForumKomentar;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;

use Database\Seeders\Rbac\RbacPermissionSeeder;
use Livewire\Livewire;
use Tests\TestCase;

class ForumInteraksiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Forum $forum;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RbacPermissionSeeder::class);

        $role = Role::firstOrCreate(['name' => 'Admin Instansi', 'guard_name' => 'web'], [
            'ubah_data_user_lain' => 'ya',
            'lihat_data_user_lain' => 'ya',
        ]);
        $role->syncPermissions(Permission::pluck('name')->all());

        $instansi = DataInstansi::create([
            'nama_instansi' => 'Instansi Forum Test',
            'kode_instansi' => 'INS-FORUM',
            'alamat' => 'Jl. Forum No. 1',
            'email' => 'forum@example.test',
            'telepon' => '0812345678',
            'status' => 'Y',
            'status_reg' => 'Setuju',
            'expired_date' => now()->addYear()->toDateString(),
        ]);

        $this->user = User::forceCreate([
            'name' => "Dr. Ma'ruf",
            'email' => 'maruf@example.test',
            'username' => 'INS-FORUM',
            'password' => Hash::make('Password#123'),
            'is_aktif' => 'aktif',
            'user_type' => DataInstansi::class,
            'user_id' => $instansi->id,
        ]);
        $this->user->assignRole($role);

        $this->actingAs($this->user);

        $this->forum = Forum::create([
            'judul' => 'Diskusi Inline Reply Forum',
            'isi' => 'Konten topik diskusi forum.',
            'user_id' => $this->user->id,
            'instansi_id' => $instansi->id,
        ]);
    }

    public function test_join_forum_renders_standalone_comment_form_and_inline_reply_template(): void
    {
        $parent = ForumKomentar::create([
            'forum_id' => $this->forum->id,
            'user_id' => $this->user->id,
            'komentar' => 'Komentar utama pertama',
            'status' => 'tampil',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('forum-interaksi.join-forum', $this->forum->id));

        $response->assertOk()
            ->assertSee('id="form_send_komentar"', false)
            ->assertSee('id="template_reply_komentar"', false)
            ->assertSee('data-reply-slot="' . $parent->id . '"', false)
            ->assertDontSee('id="komentar_parentId"', false)
            ->assertDontSee('id="reply_indicator"', false);
    }

    public function test_send_komentar_supports_top_level_reply_and_normalizes_nested_parent_id(): void
    {
        // Validation error on empty comment
        $this->actingAs($this->user)
            ->postJson(route('forum-interaksi.send-komentar'), [
                'forumId' => $this->forum->id,
                'komentar' => '',
            ])
            ->assertStatus(422);

        // Create top-level comment
        $this->actingAs($this->user)
            ->postJson(route('forum-interaksi.send-komentar'), [
                'forumId' => $this->forum->id,
                'komentar' => 'Komentar induk',
            ])
            ->assertOk();

        $parent = ForumKomentar::where('forum_id', $this->forum->id)->whereNull('parent_id')->firstOrFail();

        // Reply to top-level comment
        $this->actingAs($this->user)
            ->postJson(route('forum-interaksi.send-komentar'), [
                'forumId' => $this->forum->id,
                'parentId' => $parent->id,
                'komentar' => 'Balasan ke induk',
            ])
            ->assertOk();

        $child = ForumKomentar::where('parent_id', $parent->id)->firstOrFail();

        // Reply passing child ID normalizes to root parent_id so it never gets orphaned
        $this->actingAs($this->user)
            ->postJson(route('forum-interaksi.send-komentar'), [
                'forumId' => $this->forum->id,
                'parentId' => $child->id,
                'komentar' => 'Balasan lanjutan di thread',
            ])
            ->assertOk();

        $this->assertDatabaseHas('forum_komentar', [
            'forum_id' => $this->forum->id,
            'parent_id' => $parent->id,
            'komentar' => 'Balasan lanjutan di thread',
        ]);
    }

    public function test_livewire_forum_komentar_renders_inline_slots_and_dispatches_updated_count(): void
    {
        $parent = ForumKomentar::create([
            'forum_id' => $this->forum->id,
            'user_id' => $this->user->id,
            'komentar' => 'Komentar induk',
            'status' => 'tampil',
        ]);

        $reply = ForumKomentar::create([
            'forum_id' => $this->forum->id,
            'user_id' => $this->user->id,
            'parent_id' => $parent->id,
            'komentar' => 'Balasan pertama',
            'status' => 'tampil',
        ]);

        Livewire::actingAs($this->user)
            ->test(ForumKomentarComponent::class, ['forumId' => $this->forum->id])
            ->assertSee('Komentar induk')
            ->assertSee('Balasan pertama')
            ->assertSeeHtml('data-reply-slot="' . $parent->id . '"')
            ->assertSeeHtml('data-reply-slot="' . $reply->id . '"')
            ->assertSeeHtml('data-author-name="Dr. Ma&#039;ruf"')
            ->dispatch('refresh', forumId: $this->forum->id)
            ->assertDispatched('forum-komentar-updated', count: 2);
    }
}
