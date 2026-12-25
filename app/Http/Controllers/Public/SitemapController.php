<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BusinessUnit;
use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Response;

final class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [];

        $urls[] = [
            'loc' => route('home'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '1.0',
        ];

        $urls[] = [
            'loc' => route('units.index'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.9',
        ];

        $urls[] = [
            'loc' => route('blog.index'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '0.9',
        ];

        $urls[] = [
            'loc' => route('contact'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.8',
        ];

        $redirectedPageSlugs = [
            'rencana-strategis',
            'standar-operasional-prosedur',
            'laporan-keuangan',
            'kontribusi-pnbp',
        ];

        $pages = Page::query()
            ->published()
            ->whereNotIn('slug', $redirectedPageSlugs)
            ->ordered()
            ->get(['slug', 'updated_at']);

        foreach ($pages as $page) {
            $urls[] = [
                'loc' => url('/'.$page->slug),
                'lastmod' => ($page->updated_at ?? now())->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ];
        }

        $units = BusinessUnit::query()
            ->published()
            ->ordered()
            ->get(['slug', 'updated_at']);

        foreach ($units as $unit) {
            $urls[] = [
                'loc' => route('units.show', $unit->slug),
                'lastmod' => ($unit->updated_at ?? now())->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ];
        }

        $categories = Category::query()
            ->ofType(Category::TYPE_POST)
            ->ordered()
            ->get(['slug', 'updated_at']);

        foreach ($categories as $category) {
            $urls[] = [
                'loc' => route('blog.category', $category->slug),
                'lastmod' => ($category->updated_at ?? now())->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.6',
            ];
        }

        $posts = Post::query()
            ->published()
            ->recent()
            ->get(['slug', 'updated_at', 'published_at']);

        foreach ($posts as $post) {
            $lastmod = $post->updated_at ?? $post->published_at ?? now();
            $urls[] = [
                'loc' => route('blog.show', $post->slug),
                'lastmod' => $lastmod->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ];
        }

        // Deduplicate by loc in case a slug overlaps a static route.
        $uniqueUrls = [];
        foreach ($urls as $entry) {
            $uniqueUrls[$entry['loc']] = $entry;
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($uniqueUrls as $entry) {
            $loc = htmlspecialchars($entry['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $lastmod = htmlspecialchars($entry['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$loc}</loc>\n";
            $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "    <changefreq>{$entry['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$entry['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
