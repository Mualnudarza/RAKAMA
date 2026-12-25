<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class SetLocale
{
    /**
     * @var list<string>
     */
    public const ALLOWED_LOCALES = ['id', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $default = (string) config('app.locale', 'id');
        if (! in_array($default, self::ALLOWED_LOCALES, true)) {
            $default = 'id';
        }

        $locale = $request->hasSession()
            ? (string) $request->session()->get('locale', $default)
            : $default;

        if (! in_array($locale, self::ALLOWED_LOCALES, true)) {
            $locale = $default;
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
