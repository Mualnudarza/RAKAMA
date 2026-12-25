<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Public\BlogIndex;
use App\Livewire\Public\BusinessUnitDirectory;
use App\Models\BusinessUnit;
use App\Models\Category;
use App\Models\PageView;
use App\Models\Post;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

final class PublicRoutesTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER_UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_all_public_archetypes_return_200_and_are_clean(): void
    {
        $post = Post::query()->published()->firstOrFail();
        $unit = BusinessUnit::query()->published()->firstOrFail();
        $category = Category::query()->ofType(Category::TYPE_POST)->firstOrFail();

        $routes = [
            '/',
            '/profil',
            '/tata-kelola',
            '/sumber-daya-manusia',
            '/unit-usaha',
            '/unit-usaha-berbadan-hukum',
            '/unit-usaha-non-badan-hukum',
            '/sumber-daya-sarana-prasarana',
            '/kolaborasi-sinergi',
            '/kemitraan',
            '/blog',
            '/category/'.$category->slug,
            '/blog/'.$post->slug,
            '/unit-usaha/'.$unit->slug,
            '/hubungi-kami',
            '/accessibility',
            '/terms-of-use',
            '/privacy-policy',
        ];

        $governanceRedirects = [
            '/rencana-strategis' => url('/tata-kelola').'#rencana-strategis',
            '/standar-operasional-prosedur' => url('/tata-kelola').'#sop',
            '/laporan-keuangan' => url('/tata-kelola').'#laporan-keuangan',
            '/kontribusi-pnbp' => url('/tata-kelola').'#kontribusi-pnbp',
        ];

        foreach ($governanceRedirects as $oldUri => $targetUrl) {
            $redirect = $this->withHeaders(['User-Agent' => self::BROWSER_UA])->get($oldUri);
            $redirect->assertStatus(301);
            $redirect->assertRedirect($targetUrl);
        }

        foreach ($routes as $uri) {
            $response = $this->withHeaders(['User-Agent' => self::BROWSER_UA])->get($uri);

            $response->assertOk();
            $content = (string) $response->getContent();

            $this->assertStringNotContainsString('href="#"', $content, "Dead href=\"#\" found on {$uri}");
            $this->assertStringNotContainsString('contact@site.com', $content, "Placeholder email found on {$uri}");
            $this->assertStringNotContainsString('/?page_id=3', $content, "Legacy WP link found on {$uri}");
            $this->assertStringNotContainsString('?preview=true', $content, "Draft preview link found on {$uri}");
        }
    }

    public function test_locale_defaults_to_id_switches_to_en_persists_and_rejects_invalid(): void
    {
        // Default locale is id
        $homeId = $this->get('/');
        $homeId->assertOk();
        $homeId->assertSee('<html lang="id">', false);

        // Switch to en
        $switchEn = $this->get('/locale/en');
        $switchEn->assertRedirect();
        $switchEn->assertSessionHas('locale', 'en');

        // Persist across navigation
        $profileEn = $this->get('/profil');
        $profileEn->assertOk();
        $profileEn->assertSee('<html lang="en">', false);
        $profileEn->assertSee('About RAKAMA');

        // Invalid locale rejected safely
        $invalid = $this->get('/locale/xx');
        $invalid->assertNotFound();

        // Switch back to id
        $this->get('/locale/id')->assertRedirect()->assertSessionHas('locale', 'id');
        $profileId = $this->get('/profil');
        $profileId->assertOk();
        $profileId->assertSee('<html lang="id">', false);
        $profileId->assertSee('Profil RAKAMA');
    }

    public function test_global_search_and_empty_state(): void
    {
        $post = Post::query()->published()->firstOrFail();

        $matched = $this->get('/search?q='.urlencode(mb_substr($post->title_id, 0, 8)));
        $matched->assertOk();
        $matched->assertSee($post->title_id);

        $empty = $this->get('/search?q=KataKunciYangTidakAdaXYZ987');
        $empty->assertOk();

        $blank = $this->get('/search');
        $blank->assertOk();
    }

    public function test_livewire_blog_index_and_business_unit_directory_filters(): void
    {
        $author = User::query()->firstOrFail();
        $postCategory = Category::query()->ofType(Category::TYPE_POST)->firstOrFail();
        $publishedPost = Post::query()->create([
            'category_id' => $postCategory->id,
            'author_id' => $author->id,
            'slug' => 'artikel-khusus-filter-test',
            'title_id' => 'Artikel Unik Pengujian Filter',
            'body_id' => '<p>Isi artikel uji filter.</p>',
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subMinute(),
        ]);

        $draftPost = Post::query()->create([
            'category_id' => $postCategory->id,
            'author_id' => $author->id,
            'slug' => 'artikel-draft-rahasia',
            'title_id' => 'Artikel Draft Rahasia Filter',
            'body_id' => '<p>Isi draft.</p>',
            'status' => Post::STATUS_DRAFT,
            'published_at' => null,
        ]);

        Livewire::test(BlogIndex::class)
            ->set('search', 'Artikel Unik Pengujian Filter')
            ->call('setCategory', $postCategory->slug)
            ->assertSee($publishedPost->title_id)
            ->assertDontSee($draftPost->title_id);

        $unitCategory = Category::query()->ofType(Category::TYPE_BUSINESS_UNIT)->firstOrFail();
        $unit = BusinessUnit::query()->create([
            'category_id' => $unitCategory->id,
            'slug' => 'unit-khusus-filter-test',
            'entity_type' => BusinessUnit::TYPE_LEGAL_ENTITY,
            'name_id' => 'PT Uji Filter Nusantara',
            'summary_id' => 'Ringkasan unit uji filter.',
            'is_published' => true,
            'sort_order' => 1,
        ]);

        Livewire::test(BusinessUnitDirectory::class)
            ->call('setEntityType', BusinessUnit::TYPE_LEGAL_ENTITY)
            ->set('categorySlug', $unitCategory->slug)
            ->set('search', 'PT Uji Filter Nusantara')
            ->assertSee($unit->name_id);

        // Detail pages render cleanly
        $this->get('/unit-usaha/'.$unit->slug)->assertOk()->assertSee($unit->name_id);
        $this->get('/blog/'.$publishedPost->slug)->assertOk()->assertSee($publishedPost->title_id);
        $this->get('/blog/'.$draftPost->slug)->assertNotFound();
    }

    public function test_legacy_berita_url_redirects_301_to_blog(): void
    {
        $post = Post::query()->published()->firstOrFail();

        $response = $this->get('/berita/'.$post->slug);
        $response->assertStatus(301);
        $response->assertRedirect(route('blog.show', ['slug' => $post->slug]));
    }

    public function test_sitemap_xml_is_valid_and_excludes_admin_and_draft_posts(): void
    {
        $author = User::query()->firstOrFail();
        $draft = Post::query()->create([
            'author_id' => $author->id,
            'slug' => 'draft-tersembunyi-sitemap',
            'title_id' => 'Draft Tersembunyi Sitemap',
            'body_id' => '<p>Draft.</p>',
            'status' => Post::STATUS_DRAFT,
        ]);

        $published = Post::query()->published()->firstOrFail();

        $response = $this->get('/sitemap.xml');
        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));

        $xmlContent = (string) $response->getContent();
        $xml = simplexml_load_string($xmlContent);
        $this->assertNotFalse($xml, 'sitemap.xml must be valid XML');

        $this->assertStringContainsString(route('blog.show', $published->slug), $xmlContent);
        $this->assertStringNotContainsString('/admin', $xmlContent);
        $this->assertStringNotContainsString($draft->slug, $xmlContent);
    }

    public function test_security_headers_are_attached_to_html_responses(): void
    {
        $public = $this->get('/');
        $public->assertOk();
        $public->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $public->assertHeader('X-Content-Type-Options', 'nosniff');
        $public->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertNotEmpty($public->headers->get('Permissions-Policy'));

        $adminLogin = $this->get('/admin/login');
        $adminLogin->assertOk();
        $adminLogin->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $adminLogin->assertHeader('X-Content-Type-Options', 'nosniff');
        $adminLogin->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_track_page_view_records_browser_without_raw_ip_and_ignores_bots_and_admin(): void
    {
        PageView::query()->delete();
        Carbon::setTestNow(Carbon::create(2026, 6, 20, 9, 30, 0, 'Asia/Jakarta'));

        $rawIp = '203.0.113.99';

        // Normal browser visit is recorded
        $this->withServerVariables(['REMOTE_ADDR' => $rawIp])
            ->withHeaders(['User-Agent' => self::BROWSER_UA])
            ->get('/profil')
            ->assertOk();

        $this->assertSame(1, PageView::query()->count());
        $record = PageView::query()->firstOrFail();

        $this->assertSame('/profil', $record->path);
        $this->assertSame('id', $record->locale);
        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $record->visitor_hash);
        $this->assertStringNotContainsString($rawIp, json_encode($record->toArray(), JSON_THROW_ON_ERROR));

        // Bot visits are ignored
        foreach (['Googlebot/2.1', 'curl/8.5.0', 'python-requests/2.31.0', ''] as $botUa) {
            $this->withServerVariables(['REMOTE_ADDR' => $rawIp])
                ->withHeaders(['User-Agent' => $botUa])
                ->get('/profil')
                ->assertOk();
        }

        // Admin route is excluded
        $this->withServerVariables(['REMOTE_ADDR' => $rawIp])
            ->withHeaders(['User-Agent' => self::BROWSER_UA])
            ->get('/admin/login')
            ->assertOk();

        $this->assertSame(1, PageView::query()->count());
    }
}
