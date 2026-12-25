<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class LocaleController extends Controller
{
    public function switch(Request $request, string $lang): RedirectResponse
    {
        if (! in_array($lang, SetLocale::ALLOWED_LOCALES, true)) {
            abort(404);
        }

        $request->session()->put('locale', $lang);
        app()->setLocale($lang);

        $previous = url()->previous();
        $appHost = parse_url(url('/'), PHP_URL_HOST);
        $previousHost = parse_url($previous, PHP_URL_HOST);

        // Redirect back only to same-host internal URLs to prevent open redirects.
        if (
            is_string($previous)
            && $previous !== ''
            && is_string($appHost)
            && $previousHost === $appHost
            && ! str_contains($previous, '/locale/')
        ) {
            return redirect()->to($previous);
        }

        return redirect()->route('home');
    }
}
