<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Partner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class PartnershipPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_partnership_page_renders_structured_sections_partners_and_clean_markup(): void
    {
        $response = $this->get('/kemitraan');
        $response->assertOk();

        $content = (string) $response->getContent();

        // Breadcrumb & Intro
        $response->assertSee('Beranda');
        $response->assertSee('KEMITRAAN STRATEGIS RAKAMA');
        $response->assertSee('Kemitraan');

        // 3 Skema Kemitraan
        foreach ([
            'Kerja Sama Operasional',
            'Investasi &amp; Pengembangan Aset',
            'Sinergi Riset &amp; Industri',
        ] as $schemeTitle) {
            $this->assertStringContainsString($schemeTitle, $content);
        }

        // 4 Tahap Alur Kerja Sama
        foreach (['01', '02', '03', '04'] as $stepNumber) {
            $response->assertSee($stepNumber);
        }
        foreach ([
            'Penjajakan &amp; Surat Minat',
            'Kajian Kelayakan &amp; Uji Tuntas',
            'Penyusunan Perjanjian Kerja Sama',
            'Pelaksanaan &amp; Evaluasi Berkala',
        ] as $stepTitle) {
            $this->assertStringContainsString($stepTitle, $content);
        }

        // 4 Poin Kesiapan Calon Mitra
        foreach ([
            'Profil Perusahaan &amp; Legalitas',
            'Proposal Nilai &amp; Model Bisnis',
            'Rencana Keuangan &amp; Mitigasi Risiko',
            'Komitmen Kepatuhan &amp; Mutu',
        ] as $readinessTitle) {
            $this->assertStringContainsString($readinessTitle, $content);
        }

        // Logo mitra aktif dari DB
        $activePartners = Partner::query()->active()->ordered()->get();
        $this->assertGreaterThan(0, $activePartners->count());
        foreach ($activePartners as $partner) {
            $response->assertSee($partner->name);
            if ($partner->logo_path) {
                $this->assertStringContainsString($partner->logo_path, $content);
            }
        }
        $this->assertStringContainsString('grayscale', $content);

        // Tautan CTA menuju /hubungi-kami
        $this->assertStringContainsString(route('contact'), $content);
        $response->assertSee('Ajukan Penjajakan');

        // Zero legacy refs & zero stray serif/blue inside <main>
        $this->assertStringNotContainsString('bpu.ub.ac.id', $content);
        $this->assertStringNotContainsString('pixfort.com', $content);

        $mainStart = strpos($content, '<main');
        $mainEnd = strpos($content, '</main>');
        $this->assertNotFalse($mainStart);
        $this->assertNotFalse($mainEnd);
        $mainHtml = substr($content, $mainStart, $mainEnd - $mainStart);
        $this->assertStringNotContainsString('font-serif', $mainHtml);
        $this->assertStringNotContainsString('#0389FF', $mainHtml);
    }

    public function test_partnership_page_supports_english_locale(): void
    {
        $this->get('/locale/en')->assertRedirect();

        $response = $this->get('/kemitraan');
        $response->assertOk();
        $response->assertSee('<html lang="en">', false);
        $response->assertSee('RAKAMA STRATEGIC PARTNERSHIPS');
        $response->assertSee('Partnership Schemes');
        $response->assertSee('Operational Cooperation');
        $response->assertSee('Investment &amp; Asset Development', false);
        $response->assertSee('Research &amp; Industry Synergy', false);
        $response->assertSee('Initial Inquiry &amp; Letter of Intent', false);
        $response->assertSee('Feasibility Review &amp; Due Diligence', false);
        $response->assertSee('Cooperation Agreement Drafting');
        $response->assertSee('Execution &amp; Periodic Review', false);
        $response->assertSee('Company Profile &amp; Legal Standing', false);
        $response->assertSee('Submit Inquiry');
    }

    public function test_partnership_page_falls_back_to_sanitized_body_when_content_sections_empty(): void
    {
        $page = Page::query()->where('slug', 'kemitraan')->firstOrFail();
        $page->update([
            'content_sections' => null,
            'body_id' => '<p>Konten cadangan kemitraan aman.</p><script>alert(1)</script>',
        ]);

        $response = $this->get('/kemitraan');
        $response->assertOk();
        $response->assertSee('Konten cadangan kemitraan aman.');
        $response->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_partnership_seeder_is_idempotent(): void
    {
        $this->artisan('db:seed', ['--class' => 'PartnershipStructureSeeder'])->assertSuccessful();
        $this->artisan('db:seed', ['--class' => 'PartnershipStructureSeeder'])->assertSuccessful();

        $this->assertSame(1, Page::query()->where('slug', 'kemitraan')->count());

        $page = Page::query()->where('slug', 'kemitraan')->firstOrFail();
        $this->assertTrue($page->is_published);
        $this->assertSame('/images/partnership/hero-partnership.svg', $page->hero_image);
        $this->assertCount(3, $page->content_sections['schemes'] ?? []);
        $this->assertCount(4, $page->content_sections['steps'] ?? []);
        $this->assertCount(4, $page->content_sections['readiness']['items'] ?? []);
    }
}
