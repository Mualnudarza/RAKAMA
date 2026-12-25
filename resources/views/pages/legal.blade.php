@php
    $locale = app()->getLocale();
    $legalLinks = [
        ['route' => 'pages.terms', 'label' => __('site.nav.terms_of_use'), 'slug' => 'terms-of-use'],
        ['route' => 'pages.privacy', 'label' => __('site.nav.privacy_policy'), 'slug' => 'privacy-policy'],
        ['route' => 'pages.accessibility', 'label' => __('site.nav.accessibility'), 'slug' => 'accessibility'],
    ];
@endphp

@component('layouts.app', [
    'title' => $page->localized('meta_title') ?: $page->localized('title'),
    'description' => $page->localized('meta_description') ?: $page->localized('excerpt'),
])
    <section class="bg-[#0D1C2F] pt-36 pb-14 text-white md:pt-44 md:pb-16">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <nav aria-label="Breadcrumb" class="mb-4 flex items-center gap-2 text-xs text-[#DEE9F6]">
                <a href="{{ route('home') }}" wire:navigate class="hover:text-white">{{ __('site.nav.home') }}</a>
                <x-public.icon name="chevron-right" :size="14" />
                <span aria-current="page" class="text-white">{{ $page->localized('title') }}</span>
            </nav>
            <h1 class="max-w-3xl font-serif text-[30px] font-semibold leading-[1.15] tracking-[-0.02em] text-white md:text-[42px]">
                {{ $page->localized('title') }}
            </h1>
            @if ($page->localized('subtitle') !== '')
                <p class="mt-3 max-w-2xl text-base leading-[1.7] text-[#DEE9F6]">
                    {{ $page->localized('subtitle') }}
                </p>
            @endif
        </div>
    </section>

    <section class="bg-white py-12 md:py-16 lg:py-20">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                <aside class="lg:col-span-3">
                    <div class="rounded-[10px] border border-[#E4E4E7] bg-[#FAFAFA] p-4">
                        <ul class="space-y-1 text-sm">
                            @foreach ($legalLinks as $link)
                                <li>
                                    <a
                                        href="{{ route($link['route']) }}"
                                        wire:navigate
                                        class="flex min-h-[42px] items-center rounded-[10px] px-3 transition-colors {{ $page->slug === $link['slug'] ? 'bg-[#0D1C2F] font-semibold text-white' : 'text-[#3F3F46] hover:bg-white hover:text-[#18181B]' }}"
                                    >
                                        {{ $link['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </aside>

                <div class="lg:col-span-9">
                    <div class="rakama-prose">
                        {!! $sanitizedBody !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endcomponent
