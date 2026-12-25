<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Admin\BusinessUnitManager;
use App\Livewire\Admin\CategoryManager;
use App\Livewire\Admin\HeroSlideManager;
use App\Livewire\Admin\MessageInbox;
use App\Livewire\Admin\PageManager;
use App\Livewire\Admin\PostManager;
use App\Livewire\Admin\SettingsManager;
use App\Models\BusinessUnit;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

final class AdminCmsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $editor;

    private User $inactiveUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::query()->create([
            'name' => 'Admin Uji',
            'email' => 'admin-uji@rakama.local',
            'password' => Hash::make('RahasiaAdmin123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->editor = User::query()->create([
            'name' => 'Editor Uji',
            'email' => 'editor-uji@rakama.local',
            'password' => Hash::make('RahasiaEditor123!'),
            'role' => User::ROLE_EDITOR,
            'is_active' => true,
        ]);

        $this->inactiveUser = User::query()->create([
            'name' => 'Nonaktif Uji',
            'email' => 'nonaktif@rakama.local',
            'password' => Hash::make('RahasiaNonaktif123!'),
            'role' => User::ROLE_EDITOR,
            'is_active' => false,
        ]);
    }

    public function test_guest_is_redirected_to_login_for_all_admin_routes(): void
    {
        $routes = [
            '/admin',
            '/admin/pages',
            '/admin/business-units',
            '/admin/posts',
            '/admin/categories',
            '/admin/hero-slides',
            '/admin/messages',
            '/admin/settings',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertRedirect(route('admin.login'));
        }
    }

    public function test_login_authentication_flows_and_inactive_user_rejection(): void
    {
        // Admin valid login regenerates session
        $this->startSession();
        $oldSessionId = session()->getId();

        $adminLogin = $this->post(route('admin.login.attempt'), [
            'email' => $this->admin->email,
            'password' => 'RahasiaAdmin123!',
        ]);
        $adminLogin->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);
        $this->assertNotSame($oldSessionId, session()->getId());

        // Logout invalidates session
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();

        // Editor valid login
        $this->post(route('admin.login.attempt'), [
            'email' => $this->editor->email,
            'password' => 'RahasiaEditor123!',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->editor);
        $this->post(route('admin.logout'));

        // Wrong password fails
        $this->post(route('admin.login.attempt'), [
            'email' => $this->admin->email,
            'password' => 'PasswordSalah999!',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Inactive user is rejected
        $this->post(route('admin.login.attempt'), [
            'email' => $this->inactiveUser->email,
            'password' => 'RahasiaNonaktif123!',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_rate_limiter_triggers_429_after_five_attempts(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->post(route('admin.login.attempt'), [
                'email' => 'brute@rakama.local',
                'password' => 'WrongPass'.$i,
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('admin.login.attempt'), [
            'email' => 'brute@rakama.local',
            'password' => 'WrongPass6',
        ])->assertStatus(429);
    }

    public function test_editor_role_access_and_settings_and_message_delete_restrictions(): void
    {
        $this->actingAs($this->editor);

        foreach (['/admin', '/admin/pages', '/admin/posts', '/admin/business-units', '/admin/categories', '/admin/hero-slides', '/admin/messages'] as $uri) {
            $this->get($uri)->assertOk();
        }

        // Editor forbidden on settings
        $this->get('/admin/settings')->assertForbidden();

        // Editor cannot delete contact messages (manage-settings Gate)
        $message = ContactMessage::query()->create([
            'name' => 'Pengunjung Uji',
            'email' => 'pengunjung@example.com',
            'subject' => 'Pesan Terproteksi',
            'message' => 'Pesan ini hanya boleh dihapus oleh admin.',
            'ip_hash' => hash('sha256', 'test'),
            'status' => ContactMessage::STATUS_UNREAD,
        ]);

        Livewire::test(MessageInbox::class)
            ->call('confirmDelete', $message->id)
            ->assertForbidden();

        $this->assertDatabaseHas('contact_messages', ['id' => $message->id]);

        // Admin can delete contact message
        $this->actingAs($this->admin);
        $this->get('/admin/settings')->assertOk();

        Livewire::test(MessageInbox::class)
            ->call('confirmDelete', $message->id)
            ->call('delete')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }

    public function test_livewire_crud_and_xss_sanitization_for_pages_units_posts_categories_and_slides(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        // 1. Category CRUD
        Livewire::test(CategoryManager::class)
            ->call('openCreate')
            ->set('form.type', Category::TYPE_POST)
            ->set('form.name_id', 'Berita Riset')
            ->set('form.slug', 'berita-riset')
            ->call('save')
            ->assertHasNoErrors();

        $postCategory = Category::query()->where('slug', 'berita-riset')->firstOrFail();

        Livewire::test(CategoryManager::class)
            ->call('openCreate')
            ->set('form.type', Category::TYPE_BUSINESS_UNIT)
            ->set('form.name_id', 'Sektor Jasa')
            ->set('form.slug', 'sektor-jasa')
            ->call('save')
            ->assertHasNoErrors();

        $unitCategory = Category::query()->where('slug', 'sektor-jasa')->firstOrFail();

        // 2. Page CRUD + XSS sanitization
        Livewire::test(PageManager::class)
            ->call('openCreate')
            ->set('form.slug', 'halaman-uji-keamanan')
            ->set('form.template', 'standard')
            ->set('form.title_id', 'Halaman Uji Keamanan')
            ->set('form.body_id', '<h2>Judul Aman</h2><p>Isi aman</p><script>alert(1)</script><img src="/x.jpg" onerror="alert(2)">')
            ->set('form.is_published', true)
            ->call('save')
            ->assertHasNoErrors();

        $page = Page::query()->where('slug', 'halaman-uji-keamanan')->firstOrFail();
        $this->assertStringContainsString('<h2>Judul Aman</h2>', (string) $page->body_id);
        $this->assertStringNotContainsString('<script', (string) $page->body_id);
        $this->assertStringNotContainsString('onerror', (string) $page->body_id);

        Livewire::test(PageManager::class)
            ->call('openEdit', $page->id)
            ->set('form.title_id', 'Halaman Uji Diperbarui')
            ->call('save')
            ->assertHasNoErrors();
        $this->assertSame('Halaman Uji Diperbarui', $page->fresh()->title_id);

        Livewire::test(PageManager::class)
            ->call('confirmDelete', $page->id)
            ->call('delete')
            ->assertHasNoErrors();
        $this->assertDatabaseMissing('pages', ['id' => $page->id]);

        // 3. BusinessUnit CRUD + XSS sanitization
        Livewire::test(BusinessUnitManager::class)
            ->call('openCreate')
            ->set('form.category_id', $unitCategory->id)
            ->set('form.slug', 'pt-rakama-uji')
            ->set('form.entity_type', BusinessUnit::TYPE_LEGAL_ENTITY)
            ->set('form.name_id', 'PT Rakama Uji')
            ->set('form.description_id', '<p>Deskripsi</p><script>evil()</script><iframe src="https://evil.test"></iframe>')
            ->set('form.is_published', true)
            ->call('save')
            ->assertHasNoErrors();

        $unit = BusinessUnit::query()->where('slug', 'pt-rakama-uji')->firstOrFail();
        $this->assertStringContainsString('<p>Deskripsi</p>', (string) $unit->description_id);
        $this->assertStringNotContainsString('<script', (string) $unit->description_id);
        $this->assertStringNotContainsString('<iframe', (string) $unit->description_id);

        Livewire::test(BusinessUnitManager::class)
            ->call('confirmDelete', $unit->id)
            ->call('delete')
            ->assertHasNoErrors();
        $this->assertDatabaseMissing('business_units', ['id' => $unit->id]);

        // 4. Post CRUD + XSS sanitization
        Livewire::test(PostManager::class)
            ->call('openCreate')
            ->set('form.category_id', $postCategory->id)
            ->set('form.slug', 'berita-uji-cms')
            ->set('form.title_id', 'Berita Uji CMS')
            ->set('form.body_id', '<p>Konten sah</p><a href="javascript:alert(1)">klik</a><svg onload="alert(1)"></svg>')
            ->set('form.status', Post::STATUS_PUBLISHED)
            ->call('save')
            ->assertHasNoErrors();

        $post = Post::query()->where('slug', 'berita-uji-cms')->firstOrFail();
        $this->assertStringContainsString('<p>Konten sah</p>', $post->body_id);
        $this->assertStringNotContainsString('javascript:', strtolower($post->body_id));
        $this->assertStringNotContainsString('<svg', strtolower($post->body_id));

        Livewire::test(PostManager::class)
            ->call('confirmDelete', $post->id)
            ->call('delete')
            ->assertHasNoErrors();
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);

        // Delete created categories
        Livewire::test(CategoryManager::class)
            ->call('confirmDelete', $postCategory->id)
            ->call('delete')
            ->assertHasNoErrors();
        $this->assertDatabaseMissing('categories', ['id' => $postCategory->id]);

        // 5. HeroSlide CRUD with valid image upload (UUID filename)
        $validImage = UploadedFile::fake()->image('original-banner-name.jpg', 1200, 600);

        Livewire::test(HeroSlideManager::class)
            ->call('openCreate')
            ->set('form.title_id', 'Slide Uji Utama')
            ->set('form.image', $validImage)
            ->set('form.cta_url', '/profil')
            ->set('form.is_active', true)
            ->call('save')
            ->assertHasNoErrors();

        $slide = HeroSlide::query()->where('title_id', 'Slide Uji Utama')->firstOrFail();
        $this->assertStringNotContainsString('original-banner-name', $slide->image_path);
        $this->assertTrue(Str::isUuid(pathinfo($slide->image_path, PATHINFO_FILENAME)));
        Storage::disk('public')->assertExists($slide->image_path);

        $this->get('/')
            ->assertOk()
            ->assertSee('/storage/'.$slide->image_path, false);

        Livewire::test(HeroSlideManager::class)
            ->call('confirmDelete', $slide->id)
            ->call('delete')
            ->assertHasNoErrors();
        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
        Storage::disk('public')->assertMissing($slide->image_path);
    }

    public function test_sql_injection_payloads_on_search_are_handled_safely(): void
    {
        $payloads = [
            "' OR 1=1 --",
            '"; DROP TABLE posts; --',
            "' UNION SELECT email, password FROM users --",
        ];

        foreach ($payloads as $payload) {
            $response = $this->get('/search?q='.urlencode($payload));
            $response->assertOk();
            $this->assertStringNotContainsString('SQLSTATE', (string) $response->getContent());
            $this->assertStringNotContainsString('admin-uji@rakama.local', (string) $response->getContent());
        }

        $this->assertDatabaseHas('users', ['email' => $this->admin->email]);
    }

    public function test_forbidden_and_oversized_uploads_are_rejected_by_validation(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        $phpShell = UploadedFile::fake()->create('shell.php', 10, 'application/x-php');
        $svgPayload = UploadedFile::fake()->create('xss.svg', 10, 'image/svg+xml');
        $oversizedImage = UploadedFile::fake()->image('huge.jpg')->size(3072);
        $oversizedPdf = UploadedFile::fake()->create('huge.pdf', 11264, 'application/pdf');

        // Page hero image rejects .php, .svg, and >2MB
        Livewire::test(PageManager::class)
            ->call('openCreate')
            ->set('form.slug', 'uji-upload-page')
            ->set('form.title_id', 'Uji Upload')
            ->set('form.hero_image', $phpShell)
            ->call('save')
            ->assertHasErrors('form.hero_image');

        Livewire::test(PageManager::class)
            ->call('openCreate')
            ->set('form.slug', 'uji-upload-svg')
            ->set('form.title_id', 'Uji SVG')
            ->set('form.hero_image', $svgPayload)
            ->call('save')
            ->assertHasErrors('form.hero_image');

        Livewire::test(PageManager::class)
            ->call('openCreate')
            ->set('form.slug', 'uji-upload-huge')
            ->set('form.title_id', 'Uji Huge')
            ->set('form.hero_image', $oversizedImage)
            ->call('save')
            ->assertHasErrors('form.hero_image');

        // HeroSlide rejects .svg and .php
        Livewire::test(HeroSlideManager::class)
            ->call('openCreate')
            ->set('form.title_id', 'Slide Buruk')
            ->set('form.image', $svgPayload)
            ->call('save')
            ->assertHasErrors('form.image');

        // Settings PDF rejects .php and >10MB PDF
        Livewire::test(SettingsManager::class)
            ->set('brand_name', 'RAKAMA')
            ->set('compro_pdf_upload', $phpShell)
            ->call('saveSettings')
            ->assertHasErrors('compro_pdf_upload');

        Livewire::test(SettingsManager::class)
            ->set('brand_name', 'RAKAMA')
            ->set('compro_pdf_upload', $oversizedPdf)
            ->call('saveSettings')
            ->assertHasErrors('compro_pdf_upload');

        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
