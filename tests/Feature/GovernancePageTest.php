<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class GovernancePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_governance_page_renders_all_unified_sections_and_clean_markup(): void
    {
        $response = $this->get('/tata-kelola');
        $response->assertOk();

        $content = (string) $response->getContent();

        $response->assertSee('MEWUJUDKAN TATA KELOLA USAHA YANG PROFESIONAL');
        $response->assertSee('Tata Kelola &amp; Laporan', false);

        foreach (['rencana-strategis', 'sop', 'laporan-keuangan', 'kontribusi-pnbp'] as $anchor) {
            $this->assertStringContainsString('id="'.$anchor.'"', $content);
            $this->assertStringContainsString('href="#'.$anchor.'"', $content);
        }

        // 4 SOP cards & internal PDF link
        foreach (['SOP-ADM-01', 'SOP-KEU-02', 'SOP-PGD-03', 'SOP-LYN-04'] as $code) {
            $response->assertSee($code);
        }

        foreach ([
            'Layanan Administrasi &amp; Persuratan',
            'Pengajuan Dana &amp; Pelaporan SPJ',
            'Pengadaan Barang &amp; Jasa',
            'Penanganan Pengaduan &amp; Mitra',
        ] as $title) {
            $this->assertStringContainsString($title, $content);
        }

        $this->assertStringContainsString('aspect-[210/297]', $content);
        $this->assertStringContainsString('role="dialog"', $content);
        $this->assertStringContainsString('aria-modal="true"', $content);
        $this->assertStringContainsString('SOP Internal (PDF)', $content);
        $this->assertStringContainsString('/storage/documents/rakama-company-profile.pdf', $content);

        // No slop, no external legacy refs, no serif font, no stray blue accent
        $this->assertStringNotContainsString(
            'Seluruh proses kerja strategis di lingkungan RAKAMA didukung SOP terdokumentasi yang ditinjau berkala.',
            $content
        );
        $this->assertStringNotContainsString('bpu.ub.ac.id', $content);
        $this->assertStringNotContainsString('pixfort.com', $content);

        // Assert page main content itself does not use font-serif or #0389FF
        $mainStart = strpos($content, '<main');
        $mainEnd = strpos($content, '</main>');
        $this->assertNotFalse($mainStart);
        $this->assertNotFalse($mainEnd);
        $mainHtml = substr($content, $mainStart, $mainEnd - $mainStart);
        $this->assertStringNotContainsString('font-serif', $mainHtml);
        $this->assertStringNotContainsString('#0389FF', $mainHtml);
    }

    public function test_governance_page_supports_english_locale(): void
    {
        $this->get('/locale/en')->assertRedirect();

        $response = $this->get('/tata-kelola');
        $response->assertOk();
        $response->assertSee('<html lang="en">', false);
        $response->assertSee('BUILDING PROFESSIONAL ENTERPRISE GOVERNANCE');
        $response->assertSee('Governance &amp; Reports', false);
        $response->assertSee('Strategic Plan');
        $response->assertSee('Administrative &amp; Correspondence Services', false);
        $response->assertSee('Financial Reports');
        $response->assertSee('Non-Tax Revenue (PNBP) Contribution');
    }

    public function test_legacy_governance_urls_redirect_301_to_unified_anchors(): void
    {
        $redirects = [
            '/rencana-strategis' => url('/tata-kelola').'#rencana-strategis',
            '/standar-operasional-prosedur' => url('/tata-kelola').'#sop',
            '/laporan-keuangan' => url('/tata-kelola').'#laporan-keuangan',
            '/kontribusi-pnbp' => url('/tata-kelola').'#kontribusi-pnbp',
        ];

        foreach ($redirects as $oldUrl => $expectedLocation) {
            $response = $this->get($oldUrl);
            $response->assertStatus(301);
            $response->assertRedirect($expectedLocation);
        }
    }

    public function test_header_and_footer_link_to_unified_governance_anchors(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $content = (string) $response->getContent();

        $baseUrl = route('pages.governance');
        foreach (['rencana-strategis', 'sop', 'laporan-keuangan', 'kontribusi-pnbp'] as $anchor) {
            $this->assertStringContainsString($baseUrl.'#'.$anchor, $content);
        }
    }

    public function test_sitemap_lists_canonical_governance_page_and_excludes_redirect_slugs(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertOk();
        $xml = (string) $response->getContent();

        $this->assertStringContainsString(url('/tata-kelola'), $xml);
        foreach ([
            '/rencana-strategis',
            '/standar-operasional-prosedur',
            '/laporan-keuangan',
            '/kontribusi-pnbp',
        ] as $oldSlug) {
            $this->assertStringNotContainsString($oldSlug.'</loc>', $xml);
        }
    }

    public function test_governance_seeder_is_idempotent(): void
    {
        $this->artisan('db:seed', ['--class' => 'GovernanceStructureSeeder'])->assertSuccessful();
        $this->artisan('db:seed', ['--class' => 'GovernanceStructureSeeder'])->assertSuccessful();

        $this->assertSame(1, Page::query()->where('slug', 'tata-kelola')->count());

        $page = Page::query()->where('slug', 'tata-kelola')->firstOrFail();
        $this->assertSame('governance', $page->template);
        $this->assertTrue($page->is_published);
        $this->assertCount(4, $page->content_sections['sop']['items'] ?? []);
        $this->assertCount(4, $page->content_sections['strategic_plan']['items'] ?? []);
        $this->assertCount(4, $page->content_sections['financial_reports']['items'] ?? []);
        $this->assertCount(3, $page->content_sections['pnbp_contribution']['metrics'] ?? []);
    }
}
