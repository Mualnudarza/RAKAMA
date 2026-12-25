@props([
    'post',
    'variant' => 'home',
])

@php
    $categoryName = $post->category?->localized('name') ?? '';
    $categorySlug = $post->category?->slug ?? '';
    $image = \App\Services\MediaStorageService::publicUrl($post->featured_image, '/images/news/news-1.svg');
    $date = $post->published_at ?? $post->created_at;
    $excerpt = $post->localized('excerpt');
@endphp

@if ($variant === 'blog')
    <article {{ $attributes->merge(['class' => 'group overflow-hidden rounded-t-[12px] rounded-b-[6px] bg-white shadow-[0_1px_5px_rgba(0,0,0,0.12)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_8px_24px_rgba(0,0,0,0.14)]']) }}>
        <a href="{{ route('blog.show', $post->slug) }}" wire:navigate class="block aspect-video w-full overflow-hidden bg-[#F4F4F5]">
            <img
                src="{{ $image }}"
                alt="{{ $post->localized('title') }}"
                loading="lazy"
                draggable="false"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
            >
        </a>

        <div class="p-5 md:p-6">
            @if ($categoryName !== '')
                <div>
                    <a
                        href="{{ route('blog.category', $categorySlug) }}"
                        wire:navigate
                        class="inline-flex items-center rounded-[4px] bg-[rgba(78,88,98,0.15)] px-2.5 py-1 text-[12px] font-semibold leading-none text-[#212529] transition-colors hover:bg-[rgba(78,88,98,0.22)]"
                    >
                        {{ $categoryName }}
                    </a>
                </div>
            @endif

            <h3 class="mt-3 font-sans text-[20px] font-semibold leading-[1.3] tracking-[-0.02em] text-[#18181B] md:text-[22px]">
                <a href="{{ route('blog.show', $post->slug) }}" wire:navigate class="transition-colors hover:text-[#0D1C2F] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#18181B]">
                    {{ $post->localized('title') }}
                </a>
            </h3>

            @if ($excerpt !== '')
                <p class="mt-3 line-clamp-4 font-sans text-[15px] leading-[1.65] text-[#52525B]">
                    {{ $excerpt }}
                </p>
            @endif

            <div class="mt-5 flex items-center justify-between gap-3 text-xs text-[#52525B]">
                @if ($date)
                    <time datetime="{{ $date->toDateString() }}" class="inline-flex items-center gap-1.5">
                        <x-public.icon name="clock" :size="14" />
                        <span>{{ $date->translatedFormat('d M Y') }}</span>
                    </time>
                @endif

                <a
                    href="{{ route('blog.show', $post->slug) }}"
                    wire:navigate
                    class="ml-auto inline-flex items-center gap-1 font-semibold text-[#52525B] transition-colors hover:text-[#18181B]"
                >
                    <span>{{ __('site.blog.read_more') }}</span>
                    <x-public.icon name="chevron-right" :size="14" />
                </a>
            </div>
        </div>
    </article>
@else
    <article {{ $attributes->merge(['class' => 'group flex flex-col overflow-hidden rounded-[4px] bg-white shadow-[0_1px_6px_rgba(0,0,0,0.06)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_8px_24px_rgba(0,0,0,0.10)]']) }}>
        <div class="px-5 pt-5">
            <a href="{{ route('blog.show', $post->slug) }}" wire:navigate class="block h-[200px] w-full overflow-hidden rounded-[4px] bg-[#F4F4F5]">
                <img
                    src="{{ $image }}"
                    alt="{{ $post->localized('title') }}"
                    loading="lazy"
                    draggable="false"
                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                >
            </a>
        </div>

        <div class="flex flex-1 flex-col p-5">
            @if ($categoryName !== '')
                <div>
                    <a
                        href="{{ route('blog.category', $categorySlug) }}"
                        wire:navigate
                        class="inline-flex items-center rounded-[4px] bg-[rgba(78,88,98,0.12)] px-2.5 py-1 text-[12px] font-semibold leading-none text-[#212529] transition-colors hover:bg-[rgba(78,88,98,0.2)]"
                    >
                        {{ $categoryName }}
                    </a>
                </div>
            @endif

            <h3 class="mt-3 font-sans text-[19px] font-semibold leading-[1.35] text-[#18181B]">
                <a href="{{ route('blog.show', $post->slug) }}" wire:navigate class="transition-colors hover:text-[#0D1C2F] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0389FF]">
                    {{ $post->localized('title') }}
                </a>
            </h3>

            @if ($variant === 'archive' && $excerpt !== '')
                <p class="mt-2.5 line-clamp-2 text-sm leading-[1.6] text-[#52525B]">
                    {{ $excerpt }}
                </p>
            @endif

            @if ($date)
                <div class="mt-auto pt-4">
                    <time datetime="{{ $date->toDateString() }}" class="inline-flex items-center gap-1.5 text-[13px] text-[#52525B]">
                        <x-public.icon name="clock" :size="13" />
                        <span>{{ $date->translatedFormat('d M Y') }}</span>
                    </time>
                </div>
            @endif
        </div>
    </article>
@endif
