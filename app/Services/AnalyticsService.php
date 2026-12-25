<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\PageView;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class AnalyticsService
{
    /**
     * @var list<string>
     */
    private const BOT_PATTERNS = [
        'bot',
        'crawl',
        'spider',
        'slurp',
        'curl',
        'wget',
        'python',
        'httpx',
        'lighthouse',
        'headless',
        'uptime',
        'facebookexternalhit',
        'whatsapp',
        'telegrambot',
        'mediapartners',
        'pingdom',
        'gtmetrix',
        'go-http-client',
        'java/',
        'scrapy',
    ];

    public function isBot(?string $userAgent): bool
    {
        if ($userAgent === null || trim($userAgent) === '') {
            return true;
        }

        $lower = strtolower($userAgent);

        foreach (self::BOT_PATTERNS as $pattern) {
            if (str_contains($lower, $pattern)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Daily rotating SHA-256 visitor hash without storing raw IP addresses.
     */
    public function visitorHash(Request $request, ?string $date = null): string
    {
        $day = $date ?? Carbon::now('Asia/Jakarta')->toDateString();
        $ip = (string) ($request->ip() ?? '');
        $ua = (string) ($request->userAgent() ?? '');
        $key = (string) config('app.key', '');

        return hash('sha256', $key.'|'.$day.'|'.$ip.'|'.$ua);
    }

    /**
     * Daily rotating SHA-256 hash of client IP only (used for contact message throttling/privacy).
     */
    public function ipHash(Request $request, ?string $date = null): string
    {
        $day = $date ?? Carbon::now('Asia/Jakarta')->toDateString();
        $ip = (string) ($request->ip() ?? '');
        $key = (string) config('app.key', '');

        return hash('sha256', $key.'|'.$day.'|'.$ip);
    }

    public function record(Request $request, ?Model $viewable = null): void
    {
        if ($this->isBot($request->userAgent())) {
            return;
        }

        $now = Carbon::now('Asia/Jakarta');
        $viewedDate = $now->toDateString();
        $visitorHash = $this->visitorHash($request, $viewedDate);

        $path = '/'.ltrim($request->path(), '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }
        $path = mb_substr($path, 0, 255);

        $locale = app()->getLocale();
        $safeLocale = in_array($locale, ['id', 'en'], true) ? $locale : 'id';

        $referrer = $this->sanitizeReferrer($request->headers->get('referer'));

        $viewableType = $viewable?->getMorphClass();
        $viewableId = $viewable?->getKey();

        $alreadyViewedPostToday = false;
        if ($viewable instanceof Post && is_int($viewableId)) {
            $alreadyViewedPostToday = PageView::query()
                ->where('viewable_type', $viewableType)
                ->where('viewable_id', $viewableId)
                ->where('visitor_hash', $visitorHash)
                ->where('viewed_date', $viewedDate)
                ->exists();
        }

        PageView::query()->create([
            'path' => $path,
            'locale' => $safeLocale,
            'viewable_type' => $viewableType,
            'viewable_id' => $viewableId,
            'visitor_hash' => $visitorHash,
            'referrer' => $referrer,
            'viewed_date' => $viewedDate,
            'created_at' => $now,
        ]);

        if ($viewable instanceof Post && ! $alreadyViewedPostToday) {
            Post::query()->whereKey($viewable->getKey())->increment('views_count');
        }
    }

    /**
     * @return array{
     *     period_days: int,
     *     views_7d: int,
     *     views_30d: int,
     *     unique_7d: int,
     *     unique_30d: int,
     *     total_views: int,
     *     daily_trend: list<array{date: string, views: int, unique_visitors: int}>,
     *     top_pages: list<array{path: string, views: int, unique_visitors: int}>
     * }
     */
    public function dashboardSummary(int $days = 30): array
    {
        $safeDays = max(1, min($days, 90));
        $today = Carbon::now('Asia/Jakarta')->startOfDay();
        $todayStr = $today->toDateString();
        $start7 = $today->copy()->subDays(6)->toDateString();
        $start30 = $today->copy()->subDays(29)->toDateString();
        $startPeriod = $today->copy()->subDays($safeDays - 1)->toDateString();

        $views7d = PageView::query()
            ->whereBetween('viewed_date', [$start7, $todayStr])
            ->count();

        $unique7d = PageView::query()
            ->whereBetween('viewed_date', [$start7, $todayStr])
            ->distinct('visitor_hash')
            ->count('visitor_hash');

        $views30d = PageView::query()
            ->whereBetween('viewed_date', [$start30, $todayStr])
            ->count();

        $unique30d = PageView::query()
            ->whereBetween('viewed_date', [$start30, $todayStr])
            ->distinct('visitor_hash')
            ->count('visitor_hash');

        $totalViews = PageView::query()->count();

        $rawDaily = PageView::query()
            ->select([
                'viewed_date',
                DB::raw('COUNT(*) as views'),
                DB::raw('COUNT(DISTINCT visitor_hash) as unique_visitors'),
            ])
            ->whereBetween('viewed_date', [$startPeriod, $todayStr])
            ->groupBy('viewed_date')
            ->orderBy('viewed_date')
            ->get()
            ->keyBy(static fn (PageView $row): string => $row->viewed_date->toDateString());

        $dailyTrend = [];
        for ($i = $safeDays - 1; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i)->toDateString();
            $row = $rawDaily->get($date);
            $dailyTrend[] = [
                'date' => $date,
                'views' => $row !== null ? (int) $row->getAttribute('views') : 0,
                'unique_visitors' => $row !== null ? (int) $row->getAttribute('unique_visitors') : 0,
            ];
        }

        $topPages = PageView::query()
            ->select([
                'path',
                DB::raw('COUNT(*) as views'),
                DB::raw('COUNT(DISTINCT visitor_hash) as unique_visitors'),
            ])
            ->whereBetween('viewed_date', [$startPeriod, $todayStr])
            ->groupBy('path')
            ->orderByDesc('views')
            ->limit(10)
            ->get()
            ->map(static fn (PageView $row): array => [
                'path' => $row->path,
                'views' => (int) $row->getAttribute('views'),
                'unique_visitors' => (int) $row->getAttribute('unique_visitors'),
            ])
            ->all();

        return [
            'period_days' => $safeDays,
            'views_7d' => $views7d,
            'views_30d' => $views30d,
            'unique_7d' => $unique7d,
            'unique_30d' => $unique30d,
            'total_views' => $totalViews,
            'daily_trend' => $dailyTrend,
            'top_pages' => $topPages,
        ];
    }

    private function sanitizeReferrer(?string $referer): ?string
    {
        if ($referer === null || trim($referer) === '') {
            return null;
        }

        $parsedHost = parse_url($referer, PHP_URL_HOST);
        if (! is_string($parsedHost) || $parsedHost === '') {
            return null;
        }

        return mb_substr(strtolower($parsedHost), 0, 255);
    }
}
