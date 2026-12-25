<?php

declare(strict_types=1);

use App\Http\Controllers\Public\BusinessUnitController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\LocaleController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\PostController;
use App\Http\Controllers\Public\SearchController;
use App\Http\Controllers\Public\SitemapController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

// Locale switching (session-based, clean URLs without language prefix)
Route::get('/locale/{lang}', [LocaleController::class, 'switch'])
    ->whereIn('lang', ['id', 'en'])
    ->name('locale.switch');

// Sitemap XML (published entities only)
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Public search (rate-limited)
Route::get('/search', [SearchController::class, 'index'])
    ->middleware('throttle:search')
    ->name('search');

// Legacy /berita/{slug} permanent redirect to canonical /blog/{slug}
Route::get('/berita/{slug}', static fn (string $slug) => redirect()->route('blog.show', ['slug' => $slug], 301))
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('blog.legacy');

// Tracked public routes
Route::middleware('track.pageview')->group(function (): void {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Business Units Directory & Detail
    Route::get('/unit-usaha', [BusinessUnitController::class, 'index'])->name('units.index');
    Route::get('/unit-usaha/{slug}', [BusinessUnitController::class, 'show'])
        ->where('slug', '[A-Za-z0-9\-]+')
        ->name('units.show');

    // Blog Archive, Category & Detail
    Route::get('/blog', [PostController::class, 'index'])->name('blog.index');
    Route::get('/category/{slug}', [PostController::class, 'category'])
        ->where('slug', '[A-Za-z0-9\-]+')
        ->name('blog.category');
    Route::get('/blog/{slug}', [PostController::class, 'show'])
        ->where('slug', '[A-Za-z0-9\-]+')
        ->name('blog.show');

    // Contact Page
    Route::get('/hubungi-kami', [ContactController::class, 'show'])->name('contact');

    // Legacy governance URLs permanently redirected to unified /tata-kelola#<anchor>
    $governanceRedirects = [
        'rencana-strategis' => ['name' => 'pages.renstra', 'anchor' => 'rencana-strategis'],
        'standar-operasional-prosedur' => ['name' => 'pages.sop', 'anchor' => 'sop'],
        'laporan-keuangan' => ['name' => 'pages.financial', 'anchor' => 'laporan-keuangan'],
        'kontribusi-pnbp' => ['name' => 'pages.pnbp', 'anchor' => 'kontribusi-pnbp'],
    ];

    foreach ($governanceRedirects as $oldSlug => $target) {
        Route::get('/'.$oldSlug, static fn () => redirect()->to(route('pages.governance').'#'.$target['anchor'], 301))
            ->name($target['name']);
    }

    // CMS-managed static & archetype pages
    $staticPages = [
        'profil' => 'pages.profile',
        'tata-kelola' => 'pages.governance',
        'unit-usaha-berbadan-hukum' => 'units.legal',
        'unit-usaha-non-badan-hukum' => 'units.non-legal',
        'sumber-daya-manusia' => 'pages.sdm',
        'sumber-daya-sarana-prasarana' => 'pages.sarpras',
        'kolaborasi-sinergi' => 'pages.collaboration',
        'kemitraan' => 'pages.partnership',
        'accessibility' => 'pages.accessibility',
        'terms-of-use' => 'pages.terms',
        'privacy-policy' => 'pages.privacy',
    ];

    foreach ($staticPages as $slug => $routeName) {
        Route::get('/'.$slug, [PageController::class, 'show'])
            ->defaults('slug', $slug)
            ->name($routeName);
    }
});

// Optional fallback: 301 redirect legacy root post slugs to /blog/{slug}
Route::fallback(static function () {
    $slug = trim(request()->path(), '/');

    if (
        $slug !== ''
        && ! str_contains($slug, '/')
        && ! str_starts_with($slug, 'admin')
        && ! str_starts_with($slug, 'livewire')
        && preg_match('/^[A-Za-z0-9\-]+$/', $slug) === 1
    ) {
        $exists = Post::query()->published()->where('slug', $slug)->exists();
        if ($exists) {
            return redirect()->route('blog.show', ['slug' => $slug], 301);
        }
    }

    abort(404);
});
