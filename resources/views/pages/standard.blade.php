@php
    $locale = app()->getLocale();
@endphp

@component('layouts.app', [
    'title' => $page->localized('meta_title') ?: $page->localized('title'),
    'description' => $page->localized('meta_description') ?: $page->localized('excerpt'),
])
    <section class="relative overflow-hidden bg-[#0D1C2F] pt-36 pb-16 text-white md:pt-44 md:pb-20">
        @if ($page->hero_image)
            <img src="{{ \App\Services\MediaStorageService::publicUrl($page->hero_image) }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover opacity-20">
        @endif
        <div class="relative z-10 mx-auto max-w-[1140px] px-4 md:px-6">
            <nav aria-label="Breadcrumb" class="mb-4 flex items-center gap-2 text-xs text-[#DEE9F6]">
                <a href="{{ route('home') }}" wire:navigate class="hover:text-white">{{ __('site.nav.home') }}</a>
                <x-public.icon name="chevron-right" :size="14" />
                <span aria-current="page" class="text-white">{{ $page->localized('title') }}</span>
            </nav>
            <h1 class="max-w-3xl font-serif text-[30px] font-semibold leading-[1.15] tracking-[-0.02em] text-white md:text-[42px] lg:text-[48px]">
                {{ $page->localized('title') }}
            </h1>
            @if ($page->localized('subtitle') !== '')
                <p class="mt-4 max-w-2xl text-base leading-[1.7] text-[#DEE9F6] md:text-lg">
                    {{ $page->localized('subtitle') }}
                </p>
            @endif
        </div>
    </section>

    <section class="bg-white py-12 md:py-16 lg:py-20">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <div class="max-w-4xl">
                <div class="rakama-prose">
                    {!! $sanitizedBody !!}
                </div>
            </div>

            @if ($relatedUnits->isNotEmpty())
                <div class="mt-14 border-t border-[#E4E4E7] pt-12">
                    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                        <h2 class="font-serif text-2xl font-semibold text-[#18181B] md:text-3xl">
                            {{ $page->localized('title') }}
                        </h2>
                        <a
                            href="{{ route('units.index') }}"
                            wire:navigate
                            class="inline-flex min-h-[40px] items-center gap-1.5 text-sm font-semibold text-[#0D1C2F] hover:text-[#0389FF]"
                        >
                            <span>{{ __('site.home.view_all_units') }}</span>
                            <x-public.icon name="arrow-right" :size="16" />
                        </a>
                    </div>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($relatedUnits as $unit)
                            <x-public.unit-card :unit="$unit" />
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($specialUnits->isNotEmpty())
                <div id="unit-kerja-khusus" class="mt-14 scroll-mt-[140px] border-t border-[#E4E4E7] pt-12">
                    <h2 class="mb-8 font-serif text-2xl font-semibold text-[#18181B] md:text-3xl">
                        {{ __('site.units.type_special_unit') }}
                    </h2>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($specialUnits as $unit)
                            <x-public.unit-card :unit="$unit" />
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-14 rounded-[15px] bg-[#0D1C2F] p-8 text-white md:flex md:items-center md:justify-between md:p-10">
                <div class="max-w-xl">
                    <h2 class="font-serif text-2xl font-semibold text-white">
                        {{ __('site.home.cta_title') }}
                    </h2>
                    <p class="mt-2 text-sm leading-[1.7] text-[#DEE9F6] md:text-base">
                        {{ __('site.home.cta_subtitle') }}
                    </p>
                </div>
                <a
                    href="{{ route('contact') }}"
                    wire:navigate
                    class="mt-6 inline-flex min-h-[48px] shrink-0 items-center gap-2 rounded-[10px] bg-[#FFC220] px-6 py-3 text-sm font-semibold text-[#18181B] transition-opacity hover:opacity-90 md:mt-0"
                >
                    <span>{{ __('site.home.cta_button') }}</span>
                    <x-public.icon name="arrow-right" :size="16" />
                </a>
            </div>
        </div>
    </section>
@endcomponent
