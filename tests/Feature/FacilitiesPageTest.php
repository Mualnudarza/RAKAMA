<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Page;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class FacilitiesPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_facilities_page_renders_structured_sections_and_clean_markup(): void
    {
        $response = $this->get('/sumber-daya-sarana-prasarana');

        $response->assertOk();

        // Valid breadcrumb links
        $response->assertSee('aria-label="Breadcrumb"', false);
        $response->assertSee(route('home'), false);
        $response->assertSee(route('units.index'), false);
        $response->assertSee('Beranda');
        $response->assertSee('Unit Usaha');
        $response->assertSee('Sumber Daya Sarana &amp; Prasarana', false);

        // 3 laurel highlights
        $response->assertSee('15+ Unit Usaha Dikelola');
        $response->assertSee('Puluhan Aset Strategis');
        $response->assertSee('4+ Sektor Utama');

        // Exactly 4 facility blocks
        $content = $response->getContent();
        $this->assertIsString($content);
        $this->assertSame(4, substr_count($content, 'data-facility-block="'));

        // All 4 facility titles
        $response->assertSee('Fasilitas Manufaktur &amp; Produksi', false);
        $response->assertSee('Fasilitas Pendidikan &amp; Pengembangan SDM', false);
        $response->assertSee('Layanan Kesehatan &amp; Laboratorium Terpadu', false);
        $response->assertSee('Akomodasi, Perhotelan &amp; Area Komersial', false);

        // Sticky helper class present
        $response->assertSee('sticky-below-header', false);

        // Zero forbidden elements or legacy references (search check scoped to <main>, excluding global search modal)
        $mainMatches = [];
        $this->assertSame(1, preg_match('/<main\b[^>]*>(.*?)<\/main>/si', $content, $mainMatches));
        $mainContent = $mainMatches[1];
        $this->assertSame(0, substr_count($mainContent, 'type="search"'));
        $response->assertDontSee('bpu.ub.ac.id', false);
        $response->assertDontSee('pixfort.com', false);
        $response->assertDontSee('href="#"', false);
        $response->assertDontSee('font-serif', false);
    }

    public function test_facilities_page_switches_locale_to_english(): void
    {
        $this->get('/locale/en')->assertRedirect();

        $response = $this->get('/sumber-daya-sarana-prasarana');

        $response->assertOk();
        $response->assertSee('<html lang="en">', false);
        $response->assertSee('Home');
        $response->assertSee('Business Units');
        $response->assertSee('Facilities &amp; Infrastructure', false);
        $response->assertSee('15+ Managed Business Units');
        $response->assertSee('Dozens of Strategic Assets');
        $response->assertSee('4+ Core Sectors');
        $response->assertSee('Manufacturing &amp; Production', false);
        $response->assertSee('Education &amp; Talent Development', false);
        $response->assertSee('Healthcare &amp; Integrated Laboratory', false);
        $response->assertSee('Hospitality &amp; Commercial Area', false);
    }

    public function test_facilities_page_falls_back_to_sanitized_body_when_sections_empty(): void
    {
        Facility::query()->delete();
        $page = Page::query()->where('slug', 'sumber-daya-sarana-prasarana')->firstOrFail();
        $page->update(['content_sections' => null]);

        $response = $this->get('/sumber-daya-sarana-prasarana');

        $response->assertOk();
        $response->assertSee('Pengelolaan Aset Produktif');
    }
}
