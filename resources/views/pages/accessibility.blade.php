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
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <div class="rakama-prose">
                        {!! $sanitizedBody !!}
                    </div>
                </div>

                <aside class="space-y-6 lg:col-span-4">
                    <div class="rounded-[15px] border border-[#E4E4E7] bg-[#FAFAFA] p-6">
                        <div class="mb-3 inline-flex h-11 w-11 items-center justify-center rounded-full bg-[#0D1C2F] text-[#DEE9F6]">
                            <x-public.icon name="accessibility" :size="22" />
                        </div>
                        <h2 class="text-base font-semibold text-[#18181B]">
                            {{ __('site.accessibility.widget_title') }}
                        </h2>
                        <p class="mt-2 text-sm leading-[1.6] text-[#52525B]">
                            {{ $locale === 'en'
                                ? 'Use the floating accessibility button at the bottom-right corner of every page to adjust text size, contrast, grayscale, link underlines, and motion preferences.'
                                : 'Gunakan tombol aksesibilitas melayang di sudut kanan bawah pada setiap halaman untuk mengatur skala teks, kontras tinggi, skala abu-abu, garis bawah tautan, dan animasi.' }}
                        </p>
                    </div>

                    <div class="rounded-[10px] border border-[#E4E4E7] bg-white p-6">
                        <h3 class="mb-3 text-sm font-semibold text-[#18181B]">
                            {{ $locale === 'en' ? 'Legal & Compliance' : 'Ketentuan & Kepatuhan' }}
                        </h3>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ route('pages.terms') }}" wire:navigate class="text-[#3F3F46] hover:text-[#0389FF]">{{ __('site.nav.terms_of_use') }}</a></li>
                            <li><a href="{{ route('pages.privacy') }}" wire:navigate class="text-[#3F3F46] hover:text-[#0389FF]">{{ __('site.nav.privacy_policy') }}</a></li>
                            <li><a href="{{ route('contact') }}" wire:navigate class="text-[#3F3F46] hover:text-[#0389FF]">{{ __('site.nav.contact') }}</a></li>
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endcomponent
