@props([
    'image',
    'title',
    'subtitle' => '',
    'ctaLabel' => '',
    'ctaUrl' => '',
    'eyebrow' => '',
])

<section class="group relative flex min-h-[440px] w-full items-center overflow-hidden bg-[#0D1C2F] md:min-h-[500px]">
    <img
        src="{{ $image }}"
        alt="{{ $title }}"
        class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
    >
    <div class="absolute inset-0 bg-black/40 transition-colors duration-400 group-hover:bg-black/60"></div>

    <div class="relative z-10 flex w-full flex-col items-start justify-center px-6 py-16 md:px-12 md:py-20 lg:px-16">
        @if ($eyebrow !== '')
            <span class="mb-4 inline-flex items-center rounded-[6px] bg-white/15 px-3 py-1 text-xs font-semibold tracking-wide text-white backdrop-blur-xs">
                {{ $eyebrow }}
            </span>
        @endif

        <h2 class="w-full max-w-none font-sans text-[30px] font-semibold leading-[1.12] tracking-[-0.02em] text-white md:text-[42px] lg:text-[45px]">
            {{ $title }}
        </h2>

        @if ($subtitle !== '')
            <p class="mt-5 w-full max-w-none text-[15px] leading-[1.75] text-white/90 md:text-[17px]">
                {{ $subtitle }}
            </p>
        @endif

        @if ($ctaLabel !== '' && $ctaUrl !== '')
            <a
                href="{{ $ctaUrl }}"
                @if (!str_starts_with($ctaUrl, 'http')) wire:navigate @endif
                class="mt-8 inline-flex min-h-[44px] items-center gap-2 rounded-[10px] bg-white px-6 py-3 text-sm font-semibold text-[#18181B] shadow-sm transition-colors hover:bg-[#F4F4F5] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0389FF]"
            >
                <span>{{ $ctaLabel }}</span>
                <x-public.icon name="chevron-right" :size="16" />
            </a>
        @endif
    </div>
</section>
