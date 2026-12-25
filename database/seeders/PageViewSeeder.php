<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BusinessUnit;
use App\Models\Page;
use App\Models\PageView;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

final class PageViewSeeder extends Seeder
{
    public function run(): void
    {
        if (PageView::query()->exists()) {
            return;
        }

        $salt = (string) config('app.key', 'rakama-seed');
        $today = Carbon::now('Asia/Jakarta')->startOfDay();

        $pages = Page::query()->pluck('id', 'slug');
        $posts = Post::query()->published()->pluck('id', 'slug');
        $units = BusinessUnit::query()->published()->pluck('id', 'slug');

        $targets = [
            ['path' => '/', 'type' => null, 'id' => null, 'weight' => 30],
            ['path' => '/profil', 'type' => Page::class, 'id' => $pages->get('profil'), 'weight' => 14],
            ['path' => '/unit-usaha', 'type' => null, 'id' => null, 'weight' => 18],
            ['path' => '/blog', 'type' => null, 'id' => null, 'weight' => 12],
            ['path' => '/hubungi-kami', 'type' => null, 'id' => null, 'weight' => 9],
            ['path' => '/rencana-strategis', 'type' => Page::class, 'id' => $pages->get('rencana-strategis'), 'weight' => 5],
            ['path' => '/standar-operasional-prosedur', 'type' => Page::class, 'id' => $pages->get('standar-operasional-prosedur'), 'weight' => 4],
            ['path' => '/laporan-keuangan', 'type' => Page::class, 'id' => $pages->get('laporan-keuangan'), 'weight' => 4],
        ];

        foreach ($posts->take(5) as $slug => $id) {
            $targets[] = ['path' => '/blog/'.$slug, 'type' => Post::class, 'id' => $id, 'weight' => 6];
        }

        foreach ($units->take(4) as $slug => $id) {
            $targets[] = ['path' => '/unit-usaha/'.$slug, 'type' => BusinessUnit::class, 'id' => $id, 'weight' => 5];
        }

        $weightedPool = [];
        foreach ($targets as $target) {
            for ($w = 0; $w < $target['weight']; $w++) {
                $weightedPool[] = $target;
            }
        }

        $referrers = [null, null, 'search.example.org', 'rakama.local', 'portal.example.org'];
        $rows = [];
        $poolCount = count($weightedPool);

        // Deterministic synthetic distribution: 165 rows across the last 30 days.
        for ($i = 0; $i < 165; $i++) {
            $daysAgo = $i % 30;
            $date = $today->copy()->subDays($daysAgo);
            $dateStr = $date->toDateString();
            $target = $weightedPool[($i * 17 + $daysAgo * 7) % $poolCount];

            // Rotate visitor buckets so daily unique visitors look realistic.
            $visitorBucket = ($i % 19) + 1;
            $visitorHash = hash('sha256', $salt.'|'.$dateStr.'|visitor-'.$visitorBucket);
            $locale = ($i % 4 === 0) ? 'en' : 'id';
            $referrer = $referrers[$i % count($referrers)];

            $rows[] = [
                'path' => $target['path'],
                'locale' => $locale,
                'viewable_type' => $target['type'],
                'viewable_id' => $target['id'],
                'visitor_hash' => $visitorHash,
                'referrer' => $referrer,
                'viewed_date' => $dateStr,
                'created_at' => $date->copy()->addHours(8 + ($i % 11))->addMinutes(($i * 13) % 60),
            ];
        }

        foreach (array_chunk($rows, 50) as $chunk) {
            PageView::query()->insert($chunk);
        }
    }
}
