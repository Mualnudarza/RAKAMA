<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\AnalyticsService;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class TrackPageView
{
    /**
     * @var list<string>
     */
    private const EXCLUDED_PREFIXES = [
        'admin',
        'livewire',
        'locale',
        'storage',
        'build',
        'sitemap.xml',
        'up',
    ];

    public function __construct(
        private readonly AnalyticsService $analytics,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (! $this->shouldTrack($request, $response)) {
            return;
        }

        $viewable = $request->attributes->get('viewable');
        $model = $viewable instanceof Model ? $viewable : null;

        try {
            $this->analytics->record($request, $model);
        } catch (Throwable) {
            // Analytics must never interrupt or fail a public response.
        }
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        if ($response->getStatusCode() !== Response::HTTP_OK) {
            return false;
        }

        $contentType = strtolower((string) $response->headers->get('content-type', ''));
        if ($contentType !== '' && ! str_contains($contentType, 'text/html')) {
            return false;
        }

        $trimmedPath = ltrim($request->path(), '/');
        foreach (self::EXCLUDED_PREFIXES as $prefix) {
            if ($trimmedPath === $prefix || str_starts_with($trimmedPath, $prefix.'/')) {
                return false;
            }
        }

        return ! $this->analytics->isBot($request->userAgent());
    }
}
