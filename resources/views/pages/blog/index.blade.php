@php
    $pageTitle = $activeCategory
        ? $activeCategory->localized('name').' - '.__('site.blog.title')
        : __('site.blog.title');
    $pageDescription = $activeCategory
        ? ($activeCategory->localized('description') ?: __('site.blog.subtitle'))
        : __('site.blog.subtitle');
@endphp

@component('layouts.app', [
    'title' => $pageTitle,
    'description' => $pageDescription,
])
    <section class="relative flex min-h-[280px] flex-col items-center justify-center overflow-hidden bg-black pt-24 pb-20 text-center text-white md:min-h-[440px] md:pt-28 md:pb-24">
        <img
            src="/images/profile/hero-profile.svg"
            alt=""
            aria-hidden="true"
            class="absolute inset-0 h-full w-full object-cover opacity-55"
        >

        <div class="relative z-10 mx-auto flex w-full max-w-[1440px] flex-col items-center px-4 md:px-6 lg:px-8">
            <h1 class="font-sans text-[28px] font-semibold leading-[1.2] tracking-[-0.02em] text-white md:text-[40px]">
                {{ $activeCategory ? $activeCategory->localized('name') : __('site.blog.title') }}
            </h1>

            <nav aria-label="Breadcrumb" class="mt-3 flex flex-wrap items-center justify-center gap-2 text-sm font-medium text-[#E4E4E7]">
                <a
                    href="{{ route('home') }}"
                    wire:navigate
                    class="transition-colors hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                >
                    {{ __('site.nav.home') }}
                </a>
                @if ($activeCategory)
                    <span aria-hidden="true" class="text-white/60">/</span>
                    <a
                        href="{{ route('blog.index') }}"
                        wire:navigate
                        class="transition-colors hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                    >
                        {{ __('site.nav.blog') }}
                    </a>
                    <span aria-hidden="true" class="text-white/60">/</span>
                    <span aria-current="page" class="text-white">{{ $activeCategory->localized('name') }}</span>
                @endif
            </nav>
        </div>

        <svg
            aria-hidden="true"
            viewBox="0 0 1440 100"
            preserveAspectRatio="none"
            class="pointer-events-none absolute right-0 bottom-0 left-0 block h-[44px] w-full sm:h-[60px] md:h-[80px]"
        >
            <path
                d="M0,46 C260,94 520,10 820,54 C1090,94 1280,26 1440,50 L1440,100 L0,100 Z"
                fill="#FFFFFF"
                fill-opacity="0.2"
            />
            <path
                d="M0,62 C290,26 600,98 920,58 C1160,28 1320,66 1440,60 L1440,100 L0,100 Z"
                fill="#FFFFFF"
                fill-opacity="0.55"
            />
            <path
                d="M0,78 C360,46 720,100 1080,68 C1240,54 1360,72 1440,76 L1440,100 L0,100 Z"
                fill="#FFFFFF"
            />
        </svg>
    </section>

    <section class="w-full bg-white py-10 md:py-14">
        <div class="w-full px-3 md:px-5">
            <livewire:public.blog-index :initial-category-slug="$activeCategory?->slug" />
        </div>
    </section>
@endcomponent
