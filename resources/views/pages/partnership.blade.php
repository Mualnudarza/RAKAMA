@php
    $locale = app()->getLocale();
    $isEn = $locale === 'en';
    $sections = is_array($page->content_sections ?? null) ? $page->content_sections : [];

    $locKey = static function (array $data, string $base) use ($isEn): string {
        $primary = $isEn ? "{$base}_en" : "{$base}_id";
        $fallback = "{$base}_id";
        $value = $data[$primary] ?? $data[$fallback] ?? '';

        return is_string($value) ? $value : '';
    };

    $locList = static function (array $data, string $base) use ($isEn): array {
        $primary = $isEn ? "{$base}_en" : "{$base}_id";
        $fallback = "{$base}_id";
        $list = $data[$primary] ?? $data[$fallback] ?? [];

        return is_array($list) ? array_values(array_filter($list, static fn ($item): bool => is_string($item) && $item !== '')) : [];
    };

    $intro = is_array($sections['intro'] ?? null) ? $sections['intro'] : [];
    $eyebrow = $locKey($intro, 'eyebrow') ?: ($isEn ? 'RAKAMA STRATEGIC PARTNERSHIPS' : 'KEMITRAAN STRATEGIS RAKAMA');
    $introTitle = $locKey($intro, 'title') ?: $page->localized('title');
    $introDesc = $locKey($intro, 'description') ?: $page->localized('excerpt');

    $allowedIcons = ['briefcase', 'layers', 'trending-up', 'users', 'handshake', 'building-2', 'target', 'shield-check', 'globe'];
    $schemes = is_array($sections['schemes'] ?? null) ? array_values(array_filter($sections['schemes'], 'is_array')) : [];
    $steps = is_array($sections['steps'] ?? null) ? array_values(array_filter($sections['steps'], 'is_array')) : [];

    $readiness = is_array($sections['readiness'] ?? null) ? $sections['readiness'] : [];
    $readinessTitle = $locKey($readiness, 'title') ?: ($isEn ? 'Partner Readiness' : 'Kesiapan Calon Mitra');
    $readinessDesc = $locKey($readiness, 'description');
    $readinessItems = is_array($readiness['items'] ?? null) ? array_values(array_filter($readiness['items'], 'is_array')) : [];

    $cta = is_array($sections['cta'] ?? null) ? $sections['cta'] : [];
    $ctaTitle = $locKey($cta, 'title') ?: __('site.home.cta_title');
    $ctaSubtitle = $locKey($cta, 'subtitle') ?: __('site.home.cta_subtitle');
    $ctaButton = $locKey($cta, 'button') ?: __('site.home.cta_button');

    $hasStructured = $schemes !== [] || $steps !== [] || $readinessItems !== [];
    $partnerList = isset($partners) ? $partners : collect();
@endphp

@component('layouts.app', [
    'title' => $page->localized('meta_title') ?: $page->localized('title'),
    'description' => $page->localized('meta_description') ?: $page->localized('excerpt'),
])
    {{-- Header Spacer Gelap (di belakang topbar + header transparan) --}}
    <div class="h-[105px] w-full bg-[#050E1A] md:h-[117px]"></div>

    {{-- Banner Foto Polos (tanpa teks visual & tanpa tombol) --}}
    <section class="relative h-[240px] w-full overflow-hidden bg-[#0D1C2F] md:h-[300px]">
        <img
            src="{{ \App\Services\MediaStorageService::publicUrl($page->hero_image, '/images/partnership/hero-partnership.svg') }}"
            alt=""
            aria-hidden="true"
            class="absolute inset-0 h-full w-full object-cover"
        >
        <div class="absolute inset-0 bg-black/20"></div>
    </section>

    {{-- Breadcrumb Strip --}}
    <div class="border-b border-[#E4E4E7]/70 bg-white">
        <div class="mx-auto max-w-[1140px] px-4 py-4 md:px-6">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-sans text-xs text-[#52525B] md:text-[13px]">
                <a href="{{ route('home') }}" wire:navigate class="transition-colors hover:text-[#18181B]">
                    {{ __('site.nav.home') }}
                </a>
                <x-public.icon name="chevron-right" :size="14" class="text-[#A1A1AA]" />
                <span aria-current="page" class="font-medium text-[#18181B]">
                    {{ $introTitle }}
                </span>
            </nav>
        </div>
    </div>

    @if ($hasStructured)
        {{-- Blok Pengantar Centered --}}
        <section class="bg-white py-14 md:py-20">
            <div class="mx-auto max-w-[1140px] px-4 text-center md:px-6">
                <p class="font-sans text-xs font-semibold tracking-[0.09em] text-[#0D1C2F] uppercase md:text-sm">
                    {{ $eyebrow }}
                </p>
                <h1 class="mt-3 font-sans text-[32px] leading-[1.15] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[46px] lg:text-[52px]">
                    {{ $introTitle }}
                </h1>
                @if ($introDesc !== '')
                    <p class="mx-auto mt-5 max-w-3xl font-sans text-[15px] leading-[1.75] text-[#52525B] md:text-base">
                        {{ $introDesc }}
                    </p>
                @endif
            </div>
        </section>

        {{-- Blok 1: Skema Kemitraan (3 kolom editorial garis atas tegas) --}}
        @if ($schemes !== [])
            <section id="skema-kemitraan" class="scroll-mt-[148px] border-t border-[#E4E4E7]/70 bg-white py-14 md:py-20">
                <div class="mx-auto max-w-[1140px] px-4 md:px-6">
                    <div class="max-w-2xl">
                        <h2 class="font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[34px]">
                            {{ $isEn ? 'Partnership Schemes' : 'Skema Kemitraan' }}
                        </h2>
                        <p class="mt-3 font-sans text-[15px] leading-[1.75] text-[#52525B]">
                            {{ $isEn ? 'Three structured collaboration models tailored to asset profile, operational scale, and long-term value.' : 'Tiga model kerja sama utama yang disesuaikan dengan karakter aset, skala operasional, dan target nilai jangka panjang.' }}
                        </p>
                    </div>

                    <div class="mt-10 grid grid-cols-1 gap-10 md:grid-cols-3 md:gap-8">
                        @foreach ($schemes as $scheme)
                            @php
                                $rawIcon = is_string($scheme['icon'] ?? null) ? $scheme['icon'] : 'briefcase';
                                $iconName = in_array($rawIcon, $allowedIcons, true) ? $rawIcon : 'briefcase';
                                $schemeTitle = $locKey($scheme, 'title');
                                $schemeDesc = $locKey($scheme, 'description');
                                $schemeScope = $locList($scheme, 'scope');
                            @endphp
                            <article class="flex h-full flex-col border-t-2 border-[#0D1C2F] pt-6">
                                <div class="text-[#18181B]">
                                    <x-public.icon :name="$iconName" :size="24" strokeWidth="1.6" />
                                </div>
                                <h3 class="mt-5 font-sans text-xl leading-snug font-semibold text-[#18181B]">
                                    {{ $schemeTitle }}
                                </h3>
                                @if ($schemeDesc !== '')
                                    <p class="mt-3 font-sans text-[15px] leading-[1.7] text-[#52525B]">
                                        {{ $schemeDesc }}
                                    </p>
                                @endif
                                @if ($schemeScope !== [])
                                    <ul class="mt-5 space-y-2.5 border-t border-[#E4E4E7] pt-4 font-sans text-sm leading-relaxed text-[#3F3F46]">
                                        @foreach ($schemeScope as $point)
                                            <li class="flex items-start gap-2.5">
                                                <x-public.icon name="check" :size="15" class="mt-1 shrink-0 text-[#0D1C2F]" strokeWidth="2" />
                                                <span>{{ $point }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- Blok 2: Alur Kerja Sama (4 langkah horizontal desktop, vertikal rapi mobile) --}}
        @if ($steps !== [])
            <section id="alur-kerja-sama" class="scroll-mt-[148px] border-t border-[#E4E4E7]/70 bg-[#FAFAFA] py-14 md:py-20">
                <div class="mx-auto max-w-[1140px] px-4 md:px-6">
                    <div class="max-w-2xl">
                        <h2 class="font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[34px]">
                            {{ $isEn ? 'Cooperation Workflow' : 'Alur Kerja Sama' }}
                        </h2>
                        <p class="mt-3 font-sans text-[15px] leading-[1.75] text-[#52525B]">
                            {{ $isEn ? 'A disciplined four-stage process from initial submission through ongoing performance oversight.' : 'Empat tahapan terukur mulai dari penjajakan awal hingga pemantauan kinerja bersama.' }}
                        </p>
                    </div>

                    <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-4 md:gap-6">
                        @foreach ($steps as $index => $step)
                            @php
                                $stepNumber = is_string($step['number'] ?? null) && $step['number'] !== ''
                                    ? $step['number']
                                    : str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                                $stepTitle = $locKey($step, 'title');
                                $stepDesc = $locKey($step, 'description');
                            @endphp
                            <div class="relative flex flex-col border-b border-[#E4E4E7] pb-6 last:border-b-0 last:pb-0 md:border-b-0 md:pb-0">
                                <div class="flex items-center gap-4">
                                    <span class="font-sans text-[36px] leading-none font-semibold tracking-[-0.03em] text-[#71717A] tabular-nums md:text-[42px]">
                                        {{ $stepNumber }}
                                    </span>
                                    @if (!$loop->last)
                                        <span aria-hidden="true" class="hidden h-px flex-1 bg-[#D4D4D8] md:block"></span>
                                    @endif
                                </div>
                                <h3 class="mt-5 font-sans text-lg leading-snug font-semibold text-[#18181B]">
                                    {{ $stepTitle }}
                                </h3>
                                @if ($stepDesc !== '')
                                    <p class="mt-2.5 font-sans text-sm leading-[1.7] text-[#52525B]">
                                        {{ $stepDesc }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- Blok 3: Kesiapan Calon Mitra (2 kolom asimetris) --}}
        @if ($readinessItems !== [])
            <section id="kesiapan-mitra" class="scroll-mt-[148px] border-t border-[#E4E4E7]/70 bg-white py-14 md:py-20">
                <div class="mx-auto max-w-[1140px] px-4 md:px-6">
                    <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12">
                        <div class="lg:col-span-5">
                            <h2 class="font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[34px]">
                                {{ $readinessTitle }}
                            </h2>
                            @if ($readinessDesc !== '')
                                <p class="mt-4 font-sans text-[15px] leading-[1.75] text-[#52525B]">
                                    {{ $readinessDesc }}
                                </p>
                            @endif
                        </div>

                        <div class="lg:col-span-7">
                            <div class="divide-y divide-[#E4E4E7] border-t border-b border-[#E4E4E7]">
                                @foreach ($readinessItems as $item)
                                    @php
                                        $itemTitle = $locKey($item, 'title');
                                        $itemDesc = $locKey($item, 'description');
                                    @endphp
                                    <div class="flex items-start gap-4 py-6">
                                        <span class="mt-0.5 inline-flex shrink-0 text-[#0D1C2F]">
                                            <x-public.icon name="check-circle" :size="20" strokeWidth="1.75" />
                                        </span>
                                        <div>
                                            <h3 class="font-sans text-base leading-snug font-semibold text-[#18181B] md:text-lg">
                                                {{ $itemTitle }}
                                            </h3>
                                            @if ($itemDesc !== '')
                                                <p class="mt-1.5 font-sans text-sm leading-[1.7] text-[#52525B] md:text-[15px]">
                                                    {{ $itemDesc }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- Blok 4: Ekosistem Mitra Terhubung --}}
        @if ($partnerList->isNotEmpty())
            <section id="ekosistem-mitra" class="scroll-mt-[148px] border-t border-[#E4E4E7]/70 bg-[#FAFAFA] py-14 md:py-16">
                <div class="mx-auto max-w-[1140px] px-4 md:px-6">
                    <div class="mx-auto max-w-2xl text-center">
                        <h2 class="font-sans text-[24px] leading-[1.25] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[30px]">
                            {{ $isEn ? 'Connected Partner Ecosystem' : 'Ekosistem Mitra Terhubung' }}
                        </h2>
                        <p class="mt-3 font-sans text-sm leading-[1.7] text-[#52525B] md:text-[15px]">
                            {{ $isEn ? 'Selected institutions and enterprises collaborating within the RAKAMA network.' : 'Sebagian institusi dan badan usaha yang terhubung dalam jaringan kolaborasi RAKAMA.' }}
                        </p>
                    </div>

                    <div class="mt-10 grid grid-cols-2 items-center gap-6 sm:grid-cols-3 lg:grid-cols-5">
                        @foreach ($partnerList as $partner)
                            @if ($partner->url)
                                <a
                                    href="{{ $partner->url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="{{ $partner->name }}"
                                    class="flex h-20 items-center justify-center rounded-[10px] border border-[#E4E4E7]/80 bg-white px-4 py-3 grayscale transition-all duration-200 hover:border-[#D4D4D8] hover:grayscale-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0D1C2F]"
                                >
                                    @if ($partner->logo_path)
                                        <img
                                            src="{{ $partner->logo_path }}"
                                            alt="{{ $partner->name }}"
                                            loading="lazy"
                                            class="max-h-11 w-auto max-w-full object-contain"
                                        >
                                    @else
                                        <span class="text-center font-sans text-xs font-semibold text-[#52525B]">{{ $partner->name }}</span>
                                    @endif
                                </a>
                            @else
                                <div class="flex h-20 items-center justify-center rounded-[10px] border border-[#E4E4E7]/80 bg-white px-4 py-3 grayscale transition-all duration-200 hover:border-[#D4D4D8] hover:grayscale-0">
                                    @if ($partner->logo_path)
                                        <img
                                            src="{{ $partner->logo_path }}"
                                            alt="{{ $partner->name }}"
                                            loading="lazy"
                                            class="max-h-11 w-auto max-w-full object-contain"
                                        >
                                    @else
                                        <span class="text-center font-sans text-xs font-semibold text-[#52525B]">{{ $partner->name }}</span>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    @else
        {{-- Fallback Aman ke Sanitized Body --}}
        <section class="bg-white py-14 md:py-20">
            <div class="mx-auto max-w-[1140px] px-4 md:px-6">
                <h1 class="font-sans text-[32px] leading-[1.15] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[42px]">
                    {{ $page->localized('title') }}
                </h1>
                @if ($page->localized('subtitle') !== '')
                    <p class="mt-4 max-w-3xl font-sans text-base leading-[1.75] text-[#52525B]">
                        {{ $page->localized('subtitle') }}
                    </p>
                @endif
                <div class="rakama-prose mt-10 max-w-4xl">
                    {!! $sanitizedBody !!}
                </div>
            </div>
        </section>
    @endif

    {{-- Blok Penutup CTA Profesional (langsung menyambung ke Footer global) --}}
    <section class="border-t border-[#E4E4E7]/70 bg-white py-14 md:py-20">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <div class="flex flex-col gap-6 rounded-[15px] bg-[#0D1C2F] p-8 text-white md:flex-row md:items-center md:justify-between md:p-10">
                <div class="max-w-xl">
                    <h2 class="font-sans text-2xl leading-snug font-semibold tracking-[-0.02em] text-white md:text-[28px]">
                        {{ $ctaTitle }}
                    </h2>
                    @if ($ctaSubtitle !== '')
                        <p class="mt-2.5 font-sans text-sm leading-[1.7] text-[#DEE9F6] md:text-[15px]">
                            {{ $ctaSubtitle }}
                        </p>
                    @endif
                </div>
                <a
                    href="{{ route('contact') }}"
                    wire:navigate
                    class="inline-flex min-h-[48px] shrink-0 items-center justify-center gap-2 rounded-[10px] bg-white px-6 py-3 font-sans text-sm font-semibold text-[#0D1C2F] transition-colors hover:bg-[#F4F4F5] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                >
                    <span>{{ $ctaButton }}</span>
                    <x-public.icon name="arrow-right" :size="16" />
                </a>
            </div>
        </div>
    </section>
@endcomponent
