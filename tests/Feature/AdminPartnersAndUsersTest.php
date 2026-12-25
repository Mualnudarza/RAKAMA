<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Admin\MetricManager;
use App\Livewire\Admin\PartnerManager;
use App\Livewire\Admin\UserManager;
use App\Models\Metric;
use App\Models\Partner;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

final class AdminPartnersAndUsersTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::query()->where('email', 'admin@rakama.local')->firstOrFail();
        $this->editor = User::query()->where('email', 'editor@rakama.local')->firstOrFail();
    }

    public function test_editor_can_access_and_manage_partners_and_metrics(): void
    {
        $this->actingAs($this->editor)->get('/admin/partners')->assertOk();
        $this->actingAs($this->editor)->get('/admin/metrics')->assertOk();

        $logo = UploadedFile::fake()->image('partner-uji.png', 240, 80);

        Livewire::actingAs($this->editor)
            ->test(PartnerManager::class)
            ->call('openCreate')
            ->set('form.name', 'Mitra Uji Nusantara')
            ->set('form.url', 'https://example.org/mitra-uji')
            ->set('form.logo', $logo)
            ->set('form.sort_order', 50)
            ->set('form.is_active', true)
            ->call('save')
            ->assertHasNoErrors();

        $partner = Partner::query()->where('name', 'Mitra Uji Nusantara')->firstOrFail();
        $this->assertStringStartsWith('/storage/partners/', $partner->logo_path);

        Livewire::actingAs($this->editor)
            ->test(MetricManager::class)
            ->call('openCreate')
            ->set('form.value_text', '250+')
            ->set('form.numeric_target', 250)
            ->set('form.suffix', '+')
            ->set('form.label_id', 'Mitra Aktif Nasional')
            ->set('form.sort_order', 10)
            ->set('form.is_active', true)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('metrics', [
            'label_id' => 'Mitra Aktif Nasional',
            'value_text' => '250+',
        ]);
        $this->assertGreaterThan(0, Metric::query()->count());
    }

    public function test_editor_is_forbidden_from_users_and_settings_pages(): void
    {
        $this->actingAs($this->editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($this->editor)->get('/admin/settings')->assertForbidden();
    }

    public function test_admin_can_create_editor_user_and_cannot_self_demote_or_delete(): void
    {
        $this->actingAs($this->admin)->get('/admin/users')->assertOk();

        Livewire::actingAs($this->admin)
            ->test(UserManager::class)
            ->call('openCreate')
            ->set('name', 'Editor Baru Uji')
            ->set('email', 'editor.baru@rakama.local')
            ->set('role', User::ROLE_EDITOR)
            ->set('password', 'PasswordKuat123!')
            ->set('password_confirmation', 'PasswordKuat123!')
            ->set('is_active', true)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('users', [
            'email' => 'editor.baru@rakama.local',
            'role' => User::ROLE_EDITOR,
            'is_active' => true,
        ]);

        Livewire::actingAs($this->admin)
            ->test(UserManager::class)
            ->call('openEdit', $this->admin->id)
            ->set('role', User::ROLE_EDITOR)
            ->call('save')
            ->assertHasErrors(['role']);

        $this->admin->refresh();
        $this->assertSame(User::ROLE_ADMIN, $this->admin->role);
        $this->assertTrue($this->admin->is_active);

        Livewire::actingAs($this->admin)
            ->test(UserManager::class)
            ->call('toggleActive', $this->admin->id)
            ->call('confirmDelete', $this->admin->id);

        $this->admin->refresh();
        $this->assertTrue($this->admin->is_active);
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }
}
