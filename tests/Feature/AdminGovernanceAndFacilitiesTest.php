<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Admin\FacilityManager;
use App\Livewire\Admin\GovernanceManager;
use App\Livewire\Admin\PageManager;
use App\Models\Facility;
use App\Models\GovernanceItem;
use App\Models\Page;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

final class AdminGovernanceAndFacilitiesTest extends TestCase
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

    public function test_editor_and_admin_can_access_governance_and_facilities_pages(): void
    {
        $this->actingAs($this->editor)->get('/admin/governance')->assertOk();
        $this->actingAs($this->editor)->get('/admin/facilities')->assertOk();
        $this->actingAs($this->admin)->get('/admin/governance')->assertOk();
        $this->actingAs($this->admin)->get('/admin/facilities')->assertOk();
    }

    public function test_editor_can_create_sop_with_a4_png_and_pdf_and_it_renders_on_public_page(): void
    {
        $this->actingAs($this->editor);

        $a4Png = UploadedFile::fake()->image('sop-a4.png', 210, 297);
        $sopPdf = UploadedFile::fake()->create('sop-internal.pdf', 120, 'application/pdf');

        Livewire::test(GovernanceManager::class)
            ->call('setTab', GovernanceItem::TYPE_SOP)
            ->call('openCreate')
            ->set('form.code', 'SOP-UJI-99')
            ->set('form.title_id', 'SOP Uji Operasional Baru')
            ->set('form.title_en', 'New Operational Test SOP')
            ->set('form.subtitle_id', 'Divisi Penjaminan Mutu')
            ->set('form.image_upload', $a4Png)
            ->set('form.file_upload', $sopPdf)
            ->set('form.sort_order', 99)
            ->set('form.is_active', true)
            ->call('save')
            ->assertHasNoErrors();

        $item = GovernanceItem::query()->where('code', 'SOP-UJI-99')->firstOrFail();
        $this->assertSame(GovernanceItem::TYPE_SOP, $item->type);
        $this->assertNotNull($item->image_path);
        $this->assertStringStartsWith('/storage/governance/sop/', $item->image_path);
        $this->assertNotNull($item->file_path);
        $this->assertStringStartsWith('/storage/governance/documents/', $item->file_path);

        $this->get('/tata-kelola')
            ->assertOk()
            ->assertSee('SOP-UJI-99')
            ->assertSee('SOP Uji Operasional Baru');
    }

    public function test_governance_manager_rejects_svg_upload_for_sop_preview(): void
    {
        $this->actingAs($this->editor);

        $fakeSvg = UploadedFile::fake()->create('xss.svg', 10, 'image/svg+xml');

        Livewire::test(GovernanceManager::class)
            ->call('setTab', GovernanceItem::TYPE_SOP)
            ->call('openCreate')
            ->set('form.code', 'SOP-BAD-01')
            ->set('form.title_id', 'SOP Invalid Upload')
            ->set('form.image_upload', $fakeSvg)
            ->call('save')
            ->assertHasErrors(['form.image_upload']);
    }

    public function test_governance_manager_crud_for_financial_report_and_pnbp_metric(): void
    {
        $this->actingAs($this->editor);

        Livewire::test(GovernanceManager::class)
            ->call('setTab', GovernanceItem::TYPE_FINANCIAL_REPORT)
            ->call('openCreate')
            ->set('form.period', 'SM II 2026')
            ->set('form.title_id', 'Laporan Uji Semester II 2026')
            ->set('form.subtitle_id', 'Audit Internal')
            ->call('save')
            ->assertHasNoErrors();

        Livewire::test(GovernanceManager::class)
            ->call('setTab', GovernanceItem::TYPE_PNBP_METRIC)
            ->call('openCreate')
            ->set('form.value_text', '99%')
            ->set('form.description_id', 'Kepatuhan pelaporan tepat waktu')
            ->call('save')
            ->assertHasNoErrors();

        $this->get('/tata-kelola')
            ->assertOk()
            ->assertSee('SM II 2026')
            ->assertSee('Laporan Uji Semester II 2026')
            ->assertSee('99%')
            ->assertSee('Kepatuhan pelaporan tepat waktu');
    }

    public function test_facility_manager_crud_and_public_rendering(): void
    {
        $this->actingAs($this->editor);

        $photo = UploadedFile::fake()->image('facility-slot.png', 800, 600);

        Livewire::test(FacilityManager::class)
            ->call('openCreate')
            ->set('form.badge_location_id', 'Zona Uji Timur')
            ->set('form.badge_category_id', 'Logistik')
            ->set('form.title_id', 'Pusat Logistik Uji Terpadu')
            ->set('form.description_id', 'Gudang dan distribusi modern untuk uji integrasi CMS.')
            ->set('form.features.0.icon', 'shield-check')
            ->set('form.features.0.label_id', 'Keamanan 24 Jam')
            ->set('form.image_uploads.0', $photo)
            ->set('form.sort_order', 10)
            ->call('save')
            ->assertHasNoErrors();

        $facility = Facility::query()->where('title_id', 'Pusat Logistik Uji Terpadu')->firstOrFail();
        $this->assertCount(1, $facility->features ?? []);
        $this->assertNotEmpty($facility->images);
        $this->assertStringStartsWith('/storage/facilities/', (string) ($facility->images[0] ?? ''));

        $this->get('/sumber-daya-sarana-prasarana')
            ->assertOk()
            ->assertSee('Pusat Logistik Uji Terpadu')
            ->assertSee('Keamanan 24 Jam');
    }

    public function test_page_manager_save_preserves_existing_content_sections(): void
    {
        $this->actingAs($this->admin);

        $page = Page::query()->where('slug', 'kemitraan')->firstOrFail();
        $originalSections = $page->content_sections;
        $this->assertNotEmpty($originalSections);

        Livewire::test(PageManager::class)
            ->call('openEdit', $page->id)
            ->set('form.meta_description_id', 'Deskripsi SEO diperbarui melalui CMS.')
            ->call('save')
            ->assertHasNoErrors();

        $page->refresh();
        $this->assertSame('Deskripsi SEO diperbarui melalui CMS.', $page->meta_description_id);
        $this->assertSame($originalSections, $page->content_sections);
    }
}
