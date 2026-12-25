<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ __('site.auth.login_title') }} — {{ $siteSettings->get('brand_name', 'RAKAMA') }}</title>

    {{ Vite::fonts() }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0D1C2F] font-sans text-[#52525B] antialiased flex items-center justify-center p-4">
@php
    $brandName = $siteSettings->get('brand_name', 'RAKAMA');
    $brandTagline = $siteSettings->localized('brand_tagline', __('site.brand.tagline'));
@endphp

<div class="w-full max-w-md">
    <div class="mb-6 text-center">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-[15px] bg-[#0389FF] text-lg font-bold text-[#18181B]">
            {{ strtoupper(substr($brandName, 0, 1)) }}
        </div>
        <h1 class="text-2xl font-semibold text-white">{{ $brandName }}</h1>
        <p class="mt-1 text-sm text-[#DEE9F6]/85">{{ $brandTagline }}</p>
    </div>

    <div class="rounded-[15px] border border-[#E4E4E7] bg-white p-6 sm:p-8 shadow-[0px_0.25rem_0.5rem_0px_rgba(0,0,0,0.05),0px_1.5rem_2.2rem_0px_rgba(0,0,0,0.1)]">
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-[#18181B]">{{ __('site.auth.login_title') }}</h2>
            <p class="mt-1 text-sm text-[#71717A]">{{ __('site.auth.login_subtitle') }}</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-[10px] bg-[#FF6C5F] px-4 py-3 text-sm font-medium text-[#18181B]" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-[#3F3F46]">
                    {{ __('site.auth.email') }}
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="admin@rakama.local"
                    class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-4 py-2.5 text-sm text-[#18181B] placeholder-[#71717A] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
                >
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-[#3F3F46]">
                    {{ __('site.auth.password') }}
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-4 py-2.5 text-sm text-[#18181B] placeholder-[#71717A] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
                >
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center gap-2 text-sm text-[#52525B]">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-[#D4D4D8] text-[#0389FF] focus:ring-[#0389FF]"
                    >
                    <span>{{ __('site.auth.remember_me') }}</span>
                </label>
            </div>

            <button
                type="submit"
                class="w-full rounded-[10px] bg-[#212529] px-5 py-3 text-sm font-semibold text-[#EFF1F3] transition-colors hover:bg-[#181B1E] focus:outline-none focus:ring-2 focus:ring-[#0389FF] focus:ring-offset-2"
            >
                {{ __('site.auth.login_button') }}
            </button>
        </form>
    </div>

    <div class="mt-6 text-center">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-sm text-[#DEE9F6] hover:text-white transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>{{ __('site.errors.back_home') }}</span>
        </a>
    </div>
</div>
</body>
</html>
