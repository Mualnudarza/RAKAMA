<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Admin\ExecutiveManager;
use App\Livewire\Admin\MilestoneManager;
use App\Models\Executive;
use App\Models\ProfileMilestone;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

final class ProfilePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_profile_page_renders_all_nine_blocks_and_eight_anchors(): void
    {
        $response = $this->get('/profil');

        $response->assertOk();
        $response->assertDontSee('pixfort.com', false);
        $response->assertDontSee('href="#"', false);

        foreach ([
            'id="kedudukan"',
            'id="tugas-pokok-dan-fungsi"',
            'id="ruang-lingkup"',
            'id="peran-dan-nilai-dasar"',
            'id="jajaran-manajemen"',
            'id="timeline"',
            'id="visi-misi"',
            'id="nilai-organisasi"',
        ] as $anchor) {
            $response->assertSee($anchor, false);
        }

        // 4 seeded executives and modal trigger
        $response->assertSee('Dr. Hendra Pratama, M.Si.');
        $response->assertSee('Rina Kusumawardhani, S.E., M.M.');
        $response->assertSee('Budi Santoso, S.T., M.T.');
        $response->assertSee('Dr. Nadia Rahmawati, M.Ak.');
        $response->assertSee('Lihat Profil');

        // 6 seeded milestones
        foreach (['2014', '2017', '2020', '2022', '2024-2025', '2026-2027'] as $period) {
            $response->assertSee($period);
        }

        // 7 core value cards
        foreach (['Governance', 'Innovation', 'Reputation', 'Agile', 'Focused', 'Fund', 'Efficiency'] as $value) {
            $response->assertSee($value);
        }
    }

    public function test_profile_page_switches_locale_to_english(): void
    {
        $this->get('/locale/en')->assertRedirect();

        $response = $this->get('/profil');
        $response->assertOk();
        $response->assertSee('<html lang="en">', false);
        $response->assertSee('View Profile');
    }

    public function test_admin_profile_cms_routes_require_authentication(): void
    {
        $this->get('/admin/executives')->assertRedirect('/admin/login');
        $this->get('/admin/milestones')->assertRedirect('/admin/login');
    }

    public function test_admin_can_crud_executives(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)->get('/admin/executives')->assertOk();

        Livewire::actingAs($admin)
            ->test(ExecutiveManager::class)
            ->call('openCreate')
            ->set('form.name', 'Dr. Uji Coba, M.M.')
            ->set('form.position_id', 'Penasihat Strategis')
            ->set('form.position_en', 'Strategic Advisor')
            ->set('form.bio_id', "Paragraf pertama.\n\nParagraf kedua.")
            ->set('form.bio_en', "First paragraph.\n\nSecond paragraph.")
            ->set('form.sort_order', 5)
            ->set('form.is_active', true)
            ->call('save')
            ->assertHasNoErrors();

        $exec = Executive::query()->where('name', 'Dr. Uji Coba, M.M.')->firstOrFail();

        Livewire::actingAs($admin)
            ->test(ExecutiveManager::class)
            ->call('toggleActive', $exec->id);

        $this->assertFalse($exec->fresh()->is_active);

        Livewire::actingAs($admin)
            ->test(ExecutiveManager::class)
            ->call('confirmDelete', $exec->id)
            ->call('delete');

        $this->assertDatabaseMissing('executives', ['id' => $exec->id]);
    }

    public function test_admin_can_crud_milestones(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)->get('/admin/milestones')->assertOk();

        Livewire::actingAs($admin)
            ->test(MilestoneManager::class)
            ->call('openCreate')
            ->set('form.period', '2028')
            ->set('form.title_id', 'Ekspansi Regional')
            ->set('form.title_en', 'Regional Expansion')
            ->set('form.description_id', 'Perluasan layanan ke tingkat regional.')
            ->set('form.description_en', 'Expanding services to regional level.')
            ->set('form.sort_order', 7)
            ->set('form.is_active', true)
            ->call('save')
            ->assertHasNoErrors();

        $milestone = ProfileMilestone::query()->where('period', '2028')->firstOrFail();

        Livewire::actingAs($admin)
            ->test(MilestoneManager::class)
            ->call('confirmDelete', $milestone->id)
            ->call('delete');

        $this->assertDatabaseMissing('profile_milestones', ['id' => $milestone->id]);
    }
}
