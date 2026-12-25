@props([
    'title' => null,
    'description' => null,
    'partners' => null,
])

@php
    $locale = app()->getLocale();
    $brandName = $siteSettings->get('brand_name', __('site.brand.name'));
    $pageTitle = $title ? $title.' - '.$brandName : $brandName.' - '.$siteSettings->localized('brand_tagline', __('site.brand.tagline'));
    $pageDescription = $description ?: $siteSettings->localized('brand_description', __('site.brand.tagline'));
    $ogLocale = $locale === 'en' ? 'en_US' : 'id_ID';
    $inLanguage = $locale === 'en' ? 'en-US' : 'id-ID';
@endphp

<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($pageDescription), 160) }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="{{ $ogLocale }}">
    <meta property="og:site_name" content="{{ $brandName }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($pageDescription), 160) }}">
    <meta property="og:url" content="{{ url()->current() }}">

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $brandName,
            'url' => url('/'),
            'inLanguage' => $inLanguage,
            'email' => $siteSettings->get('contact_email') ?: null,
            'telephone' => $siteSettings->get('contact_phone') ?: null,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    {{-- Anti-flicker accessibility state loader --}}
    <script>
        (function () {
            try {
                var raw = localStorage.getItem('rakama_a11y');
                if (!raw) return;
                var s = JSON.parse(raw);
                var r = document.documentElement;
                if ([100, 112, 125, 138].indexOf(Number(s.scale)) !== -1 && Number(s.scale) !== 100) {
                    r.style.fontSize = Number(s.scale) + '%';
                }
                if (s.highContrast) r.classList.add('a11y-high-contrast');
                if (s.grayscale) r.classList.add('a11y-grayscale');
                if (s.underlineLinks) r.classList.add('a11y-highlight-links', 'a11y-underline-links');
                if (s.reduceMotion) r.classList.add('a11y-reduce-motion');
            } catch (e) {}
        })();
    </script>

    {{ Vite::fonts() }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body
    class="min-h-screen bg-white text-[#52525B] antialiased overflow-x-clip"
    x-data="{ searchOpen: false }"
    @open-search.window="searchOpen = true; $nextTick(() => { const input = document.getElementById('global-search-input'); if (input) input.focus(); })"
    @close-search.window="searchOpen = false"
    @keydown.escape.window="searchOpen = false"
>
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-[10px] focus:bg-[#0D1C2F] focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white focus:shadow-lg"
    >
        {{ __('site.brand.skip_to_content') }}
    </a>

    <x-public.header />

    <main id="main-content" tabindex="-1" class="outline-none">
        {{ $slot }}
    </main>

    <x-public.footer :partners="$partners" />

    <livewire:public.global-search-modal />

    <x-public.a11y-widget />

    @livewireScripts
</body>
</html>
