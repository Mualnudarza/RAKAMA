@php
    $locale = app()->getLocale();
    $isEn = $locale === 'en';
    $sections = is_array($page->content_sections ?? null) ? $page->content_sections : [];
    $dbFacilities = isset($facilities) && $facilities instanceof \Illuminate\Support\Collection ? $facilities : collect();
    if ($dbFacilities->isNotEmpty()) {
        $facilities = $dbFacilities->map(static fn (\App\Models\Facility $item): array => [
            'badge_location_id' => $item->badge_location_id,
            'badge_location_en' => $item->badge_location_en ?? '',
            'badge_category_id' => $item->badge_category_id,
            'badge_category_en' => $item->badge_category_en ?? '',
            'title_id' => $item->title_id,
            'title_en' => $item->title_en ?? '',
            'description_id' => $item->description_id,
            'description_en' => $item->description_en ?? '',
            'features' => is_array($item->features) ? $item->features : [],
            'images' => is_array($item->images) ? $item->images : [],
        ])->values()->all();
    } else {
        $facilities = is_array($sections['facilities'] ?? null) ? array_values(array_filter($sections['facilities'], 'is_array')) : [];
    }
    $hasFacilities = $facilities !== [];

    $introParagraphs = [];
    if (isset($sections['intro_paragraphs']) && is_array($sections['intro_paragraphs'])) {
        $localizedIntro = $sections['intro_paragraphs'][$locale] ?? $sections['intro_paragraphs']['id'] ?? [];
        if (is_array($localizedIntro)) {
            $introParagraphs = array_values(array_filter($localizedIntro, 'is_string'));
        }
    }

    $highlights = [];
    if (isset($sections['highlights']) && is_array($sections['highlights'])) {
        foreach ($sections['highlights'] as $item) {
            if (is_array($item)) {
                $label = (string) ($item[$locale] ?? $item['id'] ?? '');
                if ($label !== '') {
                    $highlights[] = $label;
                }
            } elseif (is_string($item) && $item !== '') {
                $highlights[] = $item;
            }
        }
    }

    $locKey = static function (array $data, string $base) use ($isEn): string {
        $primary = $isEn ? "{$base}_en" : "{$base}_id";
        $fallback = "{$base}_id";
        $val = $data[$primary] ?? $data[$fallback] ?? '';

        return is_string($val) ? $val : '';
    };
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
            src="{{ \App\Services\MediaStorageService::publicUrl($page->hero_image, '/images/facilities/hero-facilities.svg') }}"
            alt=""
            class="absolute inset-0 h-full w-full object-cover"
        >
        <div class="absolute inset-0 bg-black/15"></div>
    </section>

    {{-- Breadcrumb Strip --}}
    <div class="border-b border-[#E4E4E7]/60 bg-white">
        <div class="mx-auto max-w-[1140px] px-4 py-4 md:px-6">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-sans text-xs text-[#52525B] md:text-[13px]">
                <a href="{{ route('home') }}" wire:navigate class="transition-colors hover:text-[#18181B]">
                    {{ __('site.nav.home') }}
                </a>
                <x-public.icon name="chevron-right" :size="14" class="text-[#A1A1AA]" />
                <a href="{{ route('units.index') }}" wire:navigate class="transition-colors hover:text-[#18181B]">
                    {{ __('site.nav.business_units') }}
                </a>
                <x-public.icon name="chevron-right" :size="14" class="text-[#A1A1AA]" />
                <span aria-current="page" class="font-medium text-[#18181B]">
                    {{ $page->localized('title') }}
                </span>
            </nav>
        </div>
    </div>

    @if ($hasFacilities)
        {{-- Seksi Pengantar Rata Tengah --}}
        <section class="bg-white py-12 md:py-16">
            <div class="mx-auto max-w-[1200px] px-4 text-center md:px-6">
                <h1 class="font-sans text-[32px] leading-[1.15] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[42px]">
                    {{ $page->localized('title') }}
                </h1>

                @foreach ($introParagraphs as $paragraph)
                    <p class="mx-auto mt-4 max-w-3xl font-sans text-[15px] leading-[1.8] text-[#52525B] md:text-base">
                        {{ $paragraph }}
                    </p>
                @endforeach

                @if ($highlights !== [])
                    <div class="mx-auto mt-10 grid max-w-4xl grid-cols-1 gap-6 md:grid-cols-3">
                        @foreach ($highlights as $highlightLabel)
                            <div class="flex items-center justify-center gap-3 px-2 py-2">
                                <svg
                                    viewBox="0 0 28 56"
                                    fill="none"
                                    aria-hidden="true"
                                    class="h-12 w-6 shrink-0 text-[#A1A1AA]"
                                >
                                    <path d="M22 51C13 42 10 29 14 14C15.5 9 18 5.5 21 3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
                                    <path d="M16 44C10 43.5 6.5 40 5.5 36C9.5 35.8 13.2 38.2 16 44Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round" />
                                    <path d="M12.5 34C6.5 32.5 3.5 28.5 3.2 24.5C7.2 24.8 10.6 27.8 12.5 34Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round" />
                                    <path d="M12 24C6.8 21.5 5 17 5.5 13C9.2 14.2 11.5 17.8 12 24Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round" />
                                    <path d="M14.5 14C11.2 10.2 11 6 12.8 3C15.2 5.4 16 9.2 14.5 14Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round" />
                                    <path d="M17.5 41C21.5 38.5 24 34.8 24.5 31C20.8 31.8 18.2 35.2 17.5 41Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round" />
                                    <path d="M14.5 30.5C19 28.2 21.8 24.8 22.4 21C18.6 21.6 15.8 24.8 14.5 30.5Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round" />
                                    <path d="M14.5 20.5C18.6 18.2 21 15 21.5 11.5C18 12.2 15.6 15.2 14.5 20.5Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round" />
                                </svg>
                                <span class="font-sans text-sm leading-[1.35] font-semibold text-[#18181B] md:text-[15px]">
                                    {{ $highlightLabel }}
                                </span>
                                <svg
                                    viewBox="0 0 28 56"
                                    fill="none"
                                    aria-hidden="true"
                                    class="h-12 w-6 shrink-0 -scale-x-100 text-[#A1A1AA]"
                                >
                                    <path d="M22 51C13 42 10 29 14 14C15.5 9 18 5.5 21 3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
                                    <path d="M16 44C10 43.5 6.5 40 5.5 36C9.5 35.8 13.2 38.2 16 44Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round" />
                                    <path d="M12.5 34C6.5 32.5 3.5 28.5 3.2 24.5C7.2 24.8 10.6 27.8 12.5 34Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round" />
                                    <path d="M12 24C6.8 21.5 5 17 5.5 13C9.2 14.2 11.5 17.8 12 24Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round" />
                                    <path d="M14.5 14C11.2 10.2 11 6 12.8 3C15.2 5.4 16 9.2 14.5 14Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round" />
                                    <path d="M17.5 41C21.5 38.5 24 34.8 24.5 31C20.8 31.8 18.2 35.2 17.5 41Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round" />
                                    <path d="M14.5 30.5C19 28.2 21.8 24.8 22.4 21C18.6 21.6 15.8 24.8 14.5 30.5Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round" />
                                    <path d="M14.5 20.5C18.6 18.2 21 15 21.5 11.5C18 12.2 15.6 15.2 14.5 20.5Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round" />
                                </svg>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- 4 Seksi Alternating 2-Kolom Sticky Split (TANPA overflow-hidden pada ancestor kolom sticky) --}}
        <div class="bg-white pt-6 pb-16 md:pt-10 md:pb-24">
            <div class="mx-auto max-w-[1140px] space-y-20 px-4 md:space-y-28 md:px-6">
                @foreach ($facilities as $index => $facility)
                    @php
                        $isEven = ($index % 2) === 0;
                        $locationLabel = $locKey($facility, 'badge_location');
                        $categoryLabel = $locKey($facility, 'badge_category');
                        $facilityTitle = $locKey($facility, 'title');
                        $facilityDesc = $locKey($facility, 'description');
                        $features = is_array($facility['features'] ?? null) ? array_values(array_filter($facility['features'], 'is_array')) : [];
                        $images = is_array($facility['images'] ?? null) ? array_values(array_filter($facility['images'], 'is_string')) : [];
                    @endphp
                    <section data-facility-block="{{ $index + 1 }}" class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12">
                        {{-- Kolom Teks Sticky --}}
                        <div class="lg:col-span-6 {{ $isEven ? 'lg:order-1' : 'lg:order-2' }}">
                            <div class="sticky-below-header lg:sticky lg:self-start">
                                @if ($locationLabel !== '' || $categoryLabel !== '')
                                    <div class="inline-flex flex-wrap items-center gap-2 rounded-[8px] border border-[#E4E4E7] bg-white px-3 py-1.5 font-sans text-xs font-semibold text-[#18181B]">
                                        <x-public.icon name="map-pin" :size="13" class="text-[#18181B]" />
                                        @if ($locationLabel !== '')
                                            <span>{{ $locationLabel }}</span>
                                        @endif
                                        @if ($locationLabel !== '' && $categoryLabel !== '')
                                            <span aria-hidden="true" class="text-[#D4D4D8]">|</span>
                                        @endif
                                        @if ($categoryLabel !== '')
                                            <span>{{ $categoryLabel }}</span>
                                        @endif
                                    </div>
                                @endif

                                <h2 class="mt-5 font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[36px]">
                                    {{ $facilityTitle }}
                                </h2>

                                @if ($facilityDesc !== '')
                                    <p class="mt-4 font-sans text-[15px] leading-[1.8] text-[#52525B] md:text-base">
                                        {{ $facilityDesc }}
                                    </p>
                                @endif

                                @if ($features !== [])
                                    <div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        @foreach ($features as $feature)
                                            @php
                                                $featureIcon = is_string($feature['icon'] ?? null) ? $feature['icon'] : 'check-circle';
                                                $featureLabel = $locKey($feature, 'label');
                                            @endphp
                                            @if ($featureLabel !== '')
                                                <div class="flex items-start gap-3">
                                                    <x-public.icon :name="$featureIcon" :size="18" class="mt-0.5 text-[#18181B]" />
                                                    <span class="font-sans text-sm leading-[1.5] font-medium text-[#18181B]">
                                                        {{ $featureLabel }}
                                                    </span>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Kolom Foto: Staggered 4-Photo Collage --}}
                        <div class="lg:col-span-6 {{ $isEven ? 'lg:order-2' : 'lg:order-1' }}">
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 md:gap-6">
                                <div class="flex flex-col gap-5 md:gap-6">
                                    @if (isset($images[0]))
                                        <div class="h-[280px] overflow-hidden rounded-[10px] bg-[#0D1C2F] sm:h-[340px] md:h-[380px]">
                                            <img
                                                src="{{ $images[0] }}"
                                                alt="{{ $facilityTitle }} 1"
                                                loading="lazy"
                                                class="h-full w-full object-cover transition-transform duration-500 ease-out hover:scale-105"
                                            >
                                        </div>
                                    @endif
                                    @if (isset($images[1]))
                                        <div class="h-[200px] overflow-hidden rounded-[10px] bg-[#0D1C2F] sm:h-[220px] md:h-[250px]">
                                            <img
                                                src="{{ $images[1] }}"
                                                alt="{{ $facilityTitle }} 2"
                                                loading="lazy"
                                                class="h-full w-full object-cover transition-transform duration-500 ease-out hover:scale-105"
                                            >
                                        </div>
                                    @endif
                                </div>
                                <div class="flex flex-col gap-5 md:gap-6">
                                    @if (isset($images[2]))
                                        <div class="h-[200px] overflow-hidden rounded-[10px] bg-[#0D1C2F] sm:h-[220px] md:h-[250px]">
                                            <img
                                                src="{{ $images[2] }}"
                                                alt="{{ $facilityTitle }} 3"
                                                loading="lazy"
                                                class="h-full w-full object-cover transition-transform duration-500 ease-out hover:scale-105"
                                            >
                                        </div>
                                    @endif
                                    @if (isset($images[3]))
                                        <div class="h-[280px] overflow-hidden rounded-[10px] bg-[#0D1C2F] sm:h-[340px] md:h-[380px]">
                                            <img
                                                src="{{ $images[3] }}"
                                                alt="{{ $facilityTitle }} 4"
                                                loading="lazy"
                                                class="h-full w-full object-cover transition-transform duration-500 ease-out hover:scale-105"
                                            >
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </section>
                @endforeach
            </div>
        </div>
    @else
        {{-- Fallback aman bila content_sections['facilities'] kosong --}}
        <section class="bg-white py-12 md:py-16">
            <div class="mx-auto max-w-[1140px] px-4 md:px-6">
                <h1 class="font-sans text-[32px] leading-[1.15] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[42px]">
                    {{ $page->localized('title') }}
                </h1>
                @if ($page->localized('excerpt') !== '')
                    <p class="mt-4 max-w-3xl font-sans text-base leading-[1.7] text-[#52525B] md:text-lg">
                        {{ $page->localized('excerpt') }}
                    </p>
                @endif
                <div class="rakama-prose mt-8 max-w-4xl">
                    {!! $sanitizedBody !!}
                </div>
            </div>
        </section>
    @endif
@endcomponent
