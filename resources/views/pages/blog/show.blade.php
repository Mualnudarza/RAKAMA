@php
    $locale = app()->getLocale();
    $categoryName = $post->category?->localized('name') ?? '';
    $categorySlug = $post->category?->slug ?? '';
    $publishedDate = $post->published_at ?? $post->created_at;
    $image = \App\Services\MediaStorageService::publicUrl($post->featured_image, '/images/news/news-1.svg');
@endphp

@component('layouts.app', [
    'title' => $post->localized('meta_title') ?: $post->localized('title'),
    'description' => $post->localized('meta_description') ?: $post->localized('excerpt'),
])
    <section class="bg-[#0D1C2F] pt-36 pb-16 text-white md:pt-44 md:pb-20">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-2 text-xs text-[#DEE9F6]">
                <a href="{{ route('home') }}" wire:navigate class="hover:text-white">{{ __('site.nav.home') }}</a>
                <x-public.icon name="chevron-right" :size="14" />
                <a href="{{ route('blog.index') }}" wire:navigate class="hover:text-white">{{ __('site.nav.blog') }}</a>
                @if ($categoryName !== '')
                    <x-public.icon name="chevron-right" :size="14" />
                    <a href="{{ route('blog.category', $categorySlug) }}" wire:navigate class="hover:text-white">{{ $categoryName }}</a>
                @endif
            </nav>

            @if ($categoryName !== '')
                <a
                    href="{{ route('blog.category', $categorySlug) }}"
                    wire:navigate
                    class="mb-4 inline-flex items-center rounded-[4px] bg-white/15 px-2.5 py-1 text-[12px] font-semibold leading-none text-white transition-colors hover:bg-white/25"
                >
                    {{ $categoryName }}
                </a>
            @endif

            <h1 class="max-w-4xl font-sans text-[28px] font-semibold leading-[1.2] tracking-[-0.02em] text-white md:text-[38px] lg:text-[44px]">
                {{ $post->localized('title') }}
            </h1>

            <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-[#DEE9F6]">
                @if ($publishedDate)
                    <span class="inline-flex items-center gap-1.5">
                        <x-public.icon name="calendar" :size="15" />
                        <time datetime="{{ $publishedDate->toDateString() }}">
                            {{ $publishedDate->translatedFormat('d F Y') }}
                        </time>
                    </span>
                @endif
                <span class="inline-flex items-center gap-1.5">
                    <x-public.icon name="clock" :size="15" />
                    <span>{{ $readingMinutes }} {{ $locale === 'en' ? 'min read' : 'menit baca' }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <x-public.icon name="eye" :size="15" />
                    <span>{{ number_format((int) $post->views_count) }} {{ __('site.blog.views') }}</span>
                </span>
                @if ($post->author)
                    <span class="inline-flex items-center gap-1.5">
                        <x-public.icon name="users" :size="15" />
                        <span>{{ $post->author->name }}</span>
                    </span>
                @endif
            </div>
        </div>
    </section>

    <article class="bg-white py-12 md:py-16 lg:py-20">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <div class="mx-auto max-w-3xl">
                <div class="mb-8 overflow-hidden rounded-[15px] border border-[#E4E4E7] bg-[#F4F4F5] shadow-sm">
                    <img src="{{ $image }}" alt="{{ $post->localized('title') }}" class="aspect-video w-full object-cover">
                </div>

                @if ($post->localized('excerpt') !== '')
                    <p class="mb-8 font-sans text-lg leading-[1.7] text-[#3F3F46] md:text-[19px]">
                        {{ $post->localized('excerpt') }}
                    </p>
                @endif

                <div class="rakama-prose">
                    {!! $sanitizedBody !!}
                </div>

                <div class="mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-[#E4E4E7] pt-6">
                    <a
                        href="{{ route('blog.index') }}"
                        wire:navigate
                        class="inline-flex min-h-[44px] items-center gap-2 rounded-[10px] border border-[#D4D4D8] bg-white px-5 py-2.5 text-sm font-semibold text-[#18181B] transition-colors hover:bg-[#F4F4F5]"
                    >
                        <x-public.icon name="arrow-left" :size="16" />
                        <span>{{ __('site.blog.back_to_archive') }}</span>
                    </a>
                </div>
            </div>

            @if ($relatedPosts->isNotEmpty())
                <div class="mt-16 border-t border-[#E4E4E7] pt-12">
                    <h2 class="mb-8 font-sans text-2xl font-semibold tracking-[-0.02em] text-[#18181B] md:text-3xl">
                        {{ __('site.blog.related_posts') }}
                    </h2>
                    <div class="grid grid-cols-1 items-start gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($relatedPosts as $related)
                            <x-public.post-card :post="$related" variant="blog" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </article>
@endcomponent
