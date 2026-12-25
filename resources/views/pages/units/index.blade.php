@php
    $isEn = app()->getLocale() === 'en';

    $padCollection = static function (\Illuminate\Support\Collection $items, int $minCount): \Illuminate\Support\Collection {
        if ($items->isEmpty()) {
            return collect();
        }

        $result = collect();
        while ($result->count() < $minCount) {
            $result = $result->concat($items);
        }

        return $result->values();
    };

    $colA = $showcaseUnits->filter(static fn ($unit, int $index): bool => $index % 2 === 0)->values();
    $colB = $showcaseUnits->filter(static fn ($unit, int $index): bool => $index % 2 === 1)->values();

    if ($colB->isEmpty() && $colA->isNotEmpty()) {
        $colB = $colA;
    }

    $heroColA = $padCollection($colA, 4);
    $heroColB = $padCollection($colB, 4);

    $commercialMarquee = $padCollection($legalUnits->isNotEmpty() ? $legalUnits : $showcaseUnits, 6);
    $foundationSource = $legalUnits->isNotEmpty() ? $legalUnits->reverse()->values() : $showcaseUnits;
    $foundationMarquee = $padCollection($foundationSource, 6);
    $nonLegalMarquee = $padCollection($nonLegalUnits->isNotEmpty() ? $nonLegalUnits : $showcaseUnits, 6);
    $specialMarquee = $padCollection($specialUnits->isNotEmpty() ? $specialUnits : $showcaseUnits, 6);

    $pageTitle = $isEn ? 'Business Units' : 'Unit Usaha';
    $pageDescription = $isEn
        ? 'An integrated portfolio of legal entities, non-legal entities, and special work units supporting sustainable service quality and institutional growth.'
        : 'Portofolio terpadu unit usaha berbadan hukum, non-badan hukum, dan unit kerja khusus yang mendorong mutu layanan serta pertumbuhan institusi secara berkelanjutan.';
@endphp

@component('layouts.app', [
    'title' => $pageTitle,
    'description' => $pageDescription,
])
    {{-- Hero #050E1A with 2-column vertical infinite marquee --}}
    <section class="relative flex min-h-[82vh] items-center overflow-hidden bg-[#050E1A] pt-28 pb-12 text-white lg:min-h-[860px] lg:pt-24 lg:pb-12">
        <div class="mx-auto w-full max-w-[1140px] px-4 md:px-6">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-6">
                    <nav aria-label="Breadcrumb" class="mb-5 flex items-center gap-2 text-xs text-[#DEE9F6]/80">
                        <a href="{{ route('home') }}" wire:navigate class="transition-colors hover:text-white">{{ __('site.nav.home') }}</a>
                        <x-public.icon name="chevron-right" :size="14" />
                        <span aria-current="page" class="text-white">{{ __('site.nav.business_units') }}</span>
                    </nav>

                    <h1 class="font-sans text-[34px] font-semibold leading-[1.15] tracking-[-0.02em] text-white md:text-[44px] lg:text-[52px]">
                        {{ $isEn ? 'Integrated Business Units Driving Sustainable Growth' : 'Unit Usaha Terpadu untuk Pertumbuhan Berkelanjutan' }}
                    </h1>

                    <p class="mt-5 max-w-xl text-[17px] leading-[1.75] text-[#DEE9F6] md:text-[18px]">
                        {{ $pageDescription }}
                    </p>
                </div>

                @if ($heroColA->isNotEmpty())
                    <div class="relative grid h-[460px] grid-cols-2 gap-4 overflow-hidden lg:col-span-6 lg:h-[740px]">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 z-10 h-20 bg-gradient-to-b from-[#050E1A] to-transparent lg:h-28"></div>
                        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-10 h-20 bg-gradient-to-t from-[#050E1A] to-transparent lg:h-28"></div>

                        <div class="overflow-hidden">
                            <div class="animate-marquee-y flex flex-col">
                                @for ($copy = 0; $copy < 2; $copy++)
                                    <div class="flex flex-col gap-4 pb-4" @if ($copy === 1) aria-hidden="true" @endif>
                                        @foreach ($heroColA as $item)
                                            <a
                                                href="{{ route('units.show', $item->slug) }}"
                                                wire:navigate
                                                @if ($copy === 1) tabindex="-1" @endif
                                                class="group block overflow-hidden rounded-[12px] border border-white/10 bg-[#0D1C2F] transition-colors hover:border-white/25"
                                            >
                                                <div class="overflow-hidden">
                                                    <img
                                                        src="{{ \App\Services\MediaStorageService::publicUrl($item->cover_image, '/images/units/unit-cover-1.svg') }}"
                                                        alt="{{ $copy === 0 ? $item->localized('name') : '' }}"
                                                        loading="lazy"
                                                        class="aspect-[4/3] w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                                    >
                                                </div>
                                                <div class="px-3.5 py-2.5 text-xs font-semibold leading-snug text-[#DEE9F6] transition-colors group-hover:text-white">
                                                    {{ $item->localized('name') }}
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                @endfor
                            </div>
                        </div>

                        <div class="overflow-hidden">
                            <div class="animate-marquee-y flex flex-col" style="animation-duration: 48s; animation-direction: reverse;">
                                @for ($copy = 0; $copy < 2; $copy++)
                                    <div class="flex flex-col gap-4 pb-4" @if ($copy === 1) aria-hidden="true" @endif>
                                        @foreach ($heroColB as $item)
                                            <a
                                                href="{{ route('units.show', $item->slug) }}"
                                                wire:navigate
                                                @if ($copy === 1) tabindex="-1" @endif
                                                class="group block overflow-hidden rounded-[12px] border border-white/10 bg-[#0D1C2F] transition-colors hover:border-white/25"
                                            >
                                                <div class="overflow-hidden">
                                                    <img
                                                        src="{{ \App\Services\MediaStorageService::publicUrl($item->cover_image, '/images/units/unit-cover-2.svg') }}"
                                                        alt="{{ $copy === 0 ? $item->localized('name') : '' }}"
                                                        loading="lazy"
                                                        class="aspect-[4/3] w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                                    >
                                                </div>
                                                <div class="px-3.5 py-2.5 text-xs font-semibold leading-snug text-[#DEE9F6] transition-colors group-hover:text-white">
                                                    {{ $item->localized('name') }}
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Section 1: Legal Entity Category Header --}}
    <section class="bg-white py-14 md:py-16">
        <div class="mx-auto max-w-[1140px] px-4 text-center md:px-6">
            <h2 class="font-sans text-[32px] font-semibold leading-[1.2] tracking-[-0.02em] text-[#18181B] md:text-[40px]">
                {{ $isEn ? 'Legal Entity Business Units' : 'Unit Usaha Berbadan Hukum' }}
            </h2>
            <p class="mx-auto mt-4 max-w-3xl text-[15px] leading-[1.8] text-[#52525B]">
                {{ $isEn
                    ? 'Independent legal entities operating under transparent governance standards to expand commercial capacity, manage strategic assets, and strengthen education and social services.'
                    : 'Entitas berbadan hukum mandiri yang dikelola dengan prinsip tata kelola transparan untuk memperkuat kapasitas komersial, optimalisasi aset strategis, serta layanan pendidikan dan sosial.' }}
            </p>
        </div>
    </section>

    {{-- Section 2: Entity Block 1 - Commercial Business Entities --}}
    <section class="bg-white pb-16 md:pb-24">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-6">
                    <img
                        src="/images/units/entity-commercial.svg"
                        alt="{{ $isEn ? 'Illustration of commercial business entities' : 'Ilustrasi entitas bisnis komersial' }}"
                        loading="lazy"
                        class="aspect-[8/7] w-full rounded-[15px] border border-[#E9ECEF] object-cover"
                    >
                </div>

                <div class="lg:col-span-6">
                    <h3 class="font-sans text-[26px] font-semibold leading-[1.25] tracking-[-0.015em] text-[#18181B] md:text-[32px]">
                        {{ $isEn ? 'Commercial Business Entities' : 'Entitas Bisnis Komersial' }}
                    </h3>

                    <div class="mt-3">
                        <span class="inline-flex items-center rounded-[20px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-1 text-xs font-semibold text-[#18181B]">
                            {{ $isEn ? 'Commercial Entity' : 'Entitas Komersial' }}
                        </span>
                    </div>

                    <div class="mt-5 space-y-3.5 text-[15px] leading-[1.8] text-[#52525B]">
                        <p>
                            {{ $isEn
                                ? 'RAKAMA oversees commercial legal entities focused on hospitality, convention facilities, property stewardship, and business services with disciplined financial accountability.'
                                : 'RAKAMA mengoordinasikan entitas komersial berbadan hukum yang bergerak di sektor perhotelan, gedung konvensi, pengelolaan properti, serta layanan bisnis dengan akuntabilitas keuangan terukur.' }}
                        </p>
                        <p>
                            {{ $isEn
                                ? 'Each entity operates with agile market responsiveness while reinvesting measurable value into institutional resilience and service excellence.'
                                : 'Setiap entitas bergerak adaptif mengikuti kebutuhan pasar sekaligus mengembalikan nilai tambah secara berkelanjutan bagi ketahanan dan mutu layanan institusi.' }}
                        </p>
                    </div>

                    @if ($commercialMarquee->isNotEmpty())
                        <div class="relative mt-6 overflow-hidden py-1">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 z-10 w-10 bg-gradient-to-r from-white to-transparent"></div>
                            <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 z-10 w-10 bg-gradient-to-l from-white to-transparent"></div>
                            <div class="animate-marquee-x flex items-center" style="animation-duration: 36s;">
                                @for ($copy = 0; $copy < 2; $copy++)
                                    <div class="flex shrink-0 items-center gap-3 pr-3" @if ($copy === 1) aria-hidden="true" @endif>
                                        @foreach ($commercialMarquee as $unit)
                                            <a
                                                href="{{ route('units.show', $unit->slug) }}"
                                                wire:navigate
                                                @if ($copy === 1) tabindex="-1" @endif
                                                class="group inline-flex shrink-0 items-center gap-2.5 rounded-[10px] border border-[#E4E4E7] bg-[#FAFAFA] px-3.5 py-2.5 text-[#52525B] grayscale transition-all duration-300 hover:border-[#D4D4D8] hover:bg-white hover:text-[#18181B] hover:grayscale-0"
                                            >
                                                <img
                                                    src="{{ \App\Services\MediaStorageService::publicUrl($unit->logo_path ?: $unit->cover_image, '/images/units/unit-cover-1.svg') }}"
                                                    alt=""
                                                    loading="lazy"
                                                    class="h-7 w-7 shrink-0 rounded-[6px] object-contain"
                                                >
                                                <span class="whitespace-nowrap text-xs font-semibold">{{ $unit->localized('name') }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endfor
                            </div>
                        </div>
                    @endif

                    <div class="mt-7">
                        <a
                            href="{{ route('units.legal') }}"
                            wire:navigate
                            class="inline-flex min-h-[44px] items-center gap-2 rounded-[10px] border border-[#212529] px-5 py-2.5 text-sm font-semibold text-[#18181B] transition-colors hover:bg-[#212529] hover:text-white"
                        >
                            <span>{{ $isEn ? 'Learn More' : 'Lihat Selengkapnya' }}</span>
                            <x-public.icon name="arrow-right" :size="16" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 3: Entity Block 2 - Education & Social Entities --}}
    <section class="bg-white pb-16 md:pb-24">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-6">
                    <img
                        src="/images/units/entity-foundation.svg"
                        alt="{{ $isEn ? 'Illustration of education and social entities' : 'Ilustrasi entitas pendidikan dan sosial' }}"
                        loading="lazy"
                        class="aspect-[8/7] w-full rounded-[15px] border border-[#E9ECEF] object-cover"
                    >
                </div>

                <div class="lg:col-span-6">
                    <h3 class="font-sans text-[26px] font-semibold leading-[1.25] tracking-[-0.015em] text-[#18181B] md:text-[32px]">
                        {{ $isEn ? 'Education & Social Entities' : 'Entitas Pendidikan & Sosial' }}
                    </h3>

                    <div class="mt-3">
                        <span class="inline-flex items-center rounded-[20px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-1 text-xs font-semibold text-[#18181B]">
                            {{ $isEn ? 'Education & Community' : 'Pendidikan & Sosial' }}
                        </span>
                    </div>

                    <div class="mt-5 space-y-3.5 text-[15px] leading-[1.8] text-[#52525B]">
                        <p>
                            {{ $isEn
                                ? 'Alongside commercial growth, RAKAMA fosters legal entities dedicated to healthcare access, competency development, and community-oriented service programs.'
                                : 'Selain penguatan aspek komersial, RAKAMA mengembangkan entitas berbadan hukum yang berfokus pada layanan kesehatan, pengembangan kompetensi, dan program sosial kemasyarakatan.' }}
                        </p>
                        <p>
                            {{ $isEn
                                ? 'Collaborative programs bridge professional standards with inclusive public benefits across stakeholders and partner ecosystems.'
                                : 'Program kolaboratif dijalankan dengan standar profesional agar manfaat layanan dapat dirasakan secara inklusif oleh pemangku kepentingan dan masyarakat luas.' }}
                        </p>
                    </div>

                    @if ($foundationMarquee->isNotEmpty())
                        <div class="relative mt-6 overflow-hidden py-1">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 z-10 w-10 bg-gradient-to-r from-white to-transparent"></div>
                            <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 z-10 w-10 bg-gradient-to-l from-white to-transparent"></div>
                            <div class="animate-marquee-x flex items-center" style="animation-duration: 42s;">
                                @for ($copy = 0; $copy < 2; $copy++)
                                    <div class="flex shrink-0 items-center gap-3 pr-3" @if ($copy === 1) aria-hidden="true" @endif>
                                        @foreach ($foundationMarquee as $unit)
                                            <a
                                                href="{{ route('units.show', $unit->slug) }}"
                                                wire:navigate
                                                @if ($copy === 1) tabindex="-1" @endif
                                                class="group inline-flex shrink-0 items-center gap-2.5 rounded-[10px] border border-[#E4E4E7] bg-[#FAFAFA] px-3.5 py-2.5 text-[#52525B] grayscale transition-all duration-300 hover:border-[#D4D4D8] hover:bg-white hover:text-[#18181B] hover:grayscale-0"
                                            >
                                                <img
                                                    src="{{ \App\Services\MediaStorageService::publicUrl($unit->logo_path ?: $unit->cover_image, '/images/units/unit-cover-2.svg') }}"
                                                    alt=""
                                                    loading="lazy"
                                                    class="h-7 w-7 shrink-0 rounded-[6px] object-contain"
                                                >
                                                <span class="whitespace-nowrap text-xs font-semibold">{{ $unit->localized('name') }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endfor
                            </div>
                        </div>
                    @endif

                    <div class="mt-7">
                        <a
                            href="{{ route('units.legal') }}"
                            wire:navigate
                            class="inline-flex min-h-[44px] items-center gap-2 rounded-[10px] border border-[#212529] px-5 py-2.5 text-sm font-semibold text-[#18181B] transition-colors hover:bg-[#212529] hover:text-white"
                        >
                            <span>{{ $isEn ? 'Learn More' : 'Lihat Selengkapnya' }}</span>
                            <x-public.icon name="arrow-right" :size="16" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 4: Non-Legal & Special Units Category Header --}}
    <section class="border-t border-[#E4E4E7]/60 bg-white py-14 md:py-16">
        <div class="mx-auto max-w-[1140px] px-4 text-center md:px-6">
            <h2 class="font-sans text-[32px] font-semibold leading-[1.2] tracking-[-0.02em] text-[#18181B] md:text-[40px]">
                {{ $isEn ? 'Non-Legal Entities & Special Work Units' : 'Unit Usaha Non-Badan Hukum & Unit Kerja Khusus' }}
            </h2>
            <p class="mx-auto mt-4 max-w-3xl text-[15px] leading-[1.8] text-[#52525B]">
                {{ $isEn
                    ? 'Operational units and specialized teams coordinated directly within the institutional framework to sustain daily services, culinary and retail hubs, energy efficiency, and digital transformation.'
                    : 'Unit operasional dan tim khusus yang terintegrasi langsung dalam struktur institusi untuk menopang layanan harian, sentra kuliner dan ritel, efisiensi energi, serta transformasi digital.' }}
            </p>
        </div>
    </section>

    {{-- Section 5: Entity Block 3 - Non-Legal Business Units --}}
    <section class="bg-white pb-16 md:pb-24">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-6">
                    <div class="relative overflow-hidden rounded-[15px] border border-[#E9ECEF] bg-[#050E1A]">
                        <img
                            src="/images/units/entity-non-legal.svg"
                            alt="{{ $isEn ? 'Illustration of non-legal business units' : 'Ilustrasi unit usaha non-badan hukum' }}"
                            loading="lazy"
                            class="aspect-[8/7] w-full object-cover"
                        >
                        <div class="absolute right-5 bottom-5 left-5 flex items-center gap-3 rounded-[10px] bg-white p-4 shadow-lg sm:right-auto sm:max-w-[360px]">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#F4F4F5] text-[#18181B]">
                                <x-public.icon name="check" :size="18" strokeWidth="2" />
                            </span>
                            <p class="text-xs font-medium leading-relaxed text-[#18181B]">
                                {{ $isEn
                                    ? 'Integrated daily operations under direct institutional oversight and quality standards.'
                                    : 'Operasional harian terintegrasi di bawah pengawasan dan standar mutu institusi.' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <h3 class="font-sans text-[26px] font-semibold leading-[1.25] tracking-[-0.015em] text-[#18181B] md:text-[32px]">
                        {{ $isEn ? 'Non-Legal Entity Business Units' : 'Unit Usaha Non-Badan Hukum' }}
                    </h3>

                    <div class="mt-3">
                        <span class="inline-flex items-center rounded-[20px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-1 text-xs font-semibold text-[#18181B]">
                            {{ $isEn ? 'Integrated Operations' : 'Operasional Terintegrasi' }}
                        </span>
                    </div>

                    <p class="mt-5 text-[15px] leading-[1.8] text-[#52525B]">
                        {{ $isEn
                            ? 'These units deliver accessible training, culinary hubs, retail outlets, and supporting services directly coordinated under RAKAMA to maintain consistent quality, convenience, and fair value for the community.'
                            : 'Unit usaha ini menghadirkan layanan pelatihan, sentra kuliner, gerai ritel, dan jasa pendukung yang dikoordinasikan langsung oleh RAKAMA untuk menjaga konsistensi mutu, kemudahan akses, serta nilai manfaat bagi seluruh pengguna.' }}
                    </p>

                    @if ($nonLegalMarquee->isNotEmpty())
                        <div class="relative mt-6 overflow-hidden py-1">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 z-10 w-10 bg-gradient-to-r from-white to-transparent"></div>
                            <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 z-10 w-10 bg-gradient-to-l from-white to-transparent"></div>
                            <div class="animate-marquee-x flex items-center" style="animation-duration: 38s;">
                                @for ($copy = 0; $copy < 2; $copy++)
                                    <div class="flex shrink-0 items-center gap-3 pr-3" @if ($copy === 1) aria-hidden="true" @endif>
                                        @foreach ($nonLegalMarquee as $unit)
                                            <a
                                                href="{{ route('units.show', $unit->slug) }}"
                                                wire:navigate
                                                @if ($copy === 1) tabindex="-1" @endif
                                                class="group inline-flex shrink-0 items-center gap-2.5 rounded-[10px] border border-[#E4E4E7] bg-[#FAFAFA] px-3.5 py-2.5 text-[#52525B] grayscale transition-all duration-300 hover:border-[#D4D4D8] hover:bg-white hover:text-[#18181B] hover:grayscale-0"
                                            >
                                                <img
                                                    src="{{ \App\Services\MediaStorageService::publicUrl($unit->logo_path ?: $unit->cover_image, '/images/units/unit-cover-3.svg') }}"
                                                    alt=""
                                                    loading="lazy"
                                                    class="h-7 w-7 shrink-0 rounded-[6px] object-contain"
                                                >
                                                <span class="whitespace-nowrap text-xs font-semibold">{{ $unit->localized('name') }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endfor
                            </div>
                        </div>
                    @endif

                    <div class="mt-7">
                        <a
                            href="{{ route('units.non-legal') }}"
                            wire:navigate
                            class="inline-flex min-h-[44px] items-center gap-2 rounded-[10px] border border-[#212529] px-5 py-2.5 text-sm font-semibold text-[#18181B] transition-colors hover:bg-[#212529] hover:text-white"
                        >
                            <span>{{ $isEn ? 'Learn More' : 'Lihat Selengkapnya' }}</span>
                            <x-public.icon name="arrow-right" :size="16" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 6: Entity Block 4 - Special Work Units (UKK) --}}
    <section class="bg-white pb-20 md:pb-24">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-6">
                    <div class="relative overflow-hidden rounded-[15px] border border-[#E9ECEF] bg-[#050E1A]">
                        <img
                            src="/images/units/entity-special-unit.svg"
                            alt="{{ $isEn ? 'Illustration of special work units' : 'Ilustrasi unit kerja khusus' }}"
                            loading="lazy"
                            class="aspect-[8/7] w-full object-cover"
                        >
                        <div class="absolute right-5 bottom-5 left-5 flex items-center gap-3 rounded-[10px] bg-white p-4 shadow-lg sm:right-auto sm:max-w-[360px]">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#F4F4F5] text-[#18181B]">
                                <x-public.icon name="check" :size="18" strokeWidth="2" />
                            </span>
                            <p class="text-xs font-medium leading-relaxed text-[#18181B]">
                                {{ $isEn
                                    ? 'Focused technical mandates supporting efficiency, sustainability, and digital readiness.'
                                    : 'Mandat teknis terfokus yang mendukung efisiensi, keberlanjutan, dan kesiapan digital.' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <h3 class="font-sans text-[26px] font-semibold leading-[1.25] tracking-[-0.015em] text-[#18181B] md:text-[32px]">
                        {{ $isEn ? 'Special Work Units (UKK)' : 'Unit Kerja Khusus (UKK)' }}
                    </h3>

                    <div class="mt-3">
                        <span class="inline-flex items-center rounded-[20px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-1 text-xs font-semibold text-[#18181B]">
                            {{ $isEn ? 'Strategic Service Mandate' : 'Mandat Layanan Strategis' }}
                        </span>
                    </div>

                    <p class="mt-5 text-[15px] leading-[1.8] text-[#52525B]">
                        {{ $isEn
                            ? 'Special Work Units carry targeted technical responsibilities such as energy conservation, waste stewardship, information systems, and operational analytics to reinforce the entire RAKAMA ecosystem.'
                            : 'Unit Kerja Khusus mengemban mandat teknis terarah seperti konservasi energi, pengelolaan limbah terpadu, sistem informasi, dan analitik operasional untuk memperkuat seluruh ekosistem RAKAMA.' }}
                    </p>

                    @if ($specialMarquee->isNotEmpty())
                        <div class="relative mt-6 overflow-hidden py-1">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 z-10 w-10 bg-gradient-to-r from-white to-transparent"></div>
                            <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 z-10 w-10 bg-gradient-to-l from-white to-transparent"></div>
                            <div class="animate-marquee-x flex items-center" style="animation-duration: 40s;">
                                @for ($copy = 0; $copy < 2; $copy++)
                                    <div class="flex shrink-0 items-center gap-3 pr-3" @if ($copy === 1) aria-hidden="true" @endif>
                                        @foreach ($specialMarquee as $unit)
                                            <a
                                                href="{{ route('units.show', $unit->slug) }}"
                                                wire:navigate
                                                @if ($copy === 1) tabindex="-1" @endif
                                                class="group inline-flex shrink-0 items-center gap-2.5 rounded-[10px] border border-[#E4E4E7] bg-[#FAFAFA] px-3.5 py-2.5 text-[#52525B] grayscale transition-all duration-300 hover:border-[#D4D4D8] hover:bg-white hover:text-[#18181B] hover:grayscale-0"
                                            >
                                                <img
                                                    src="{{ \App\Services\MediaStorageService::publicUrl($unit->logo_path ?: $unit->cover_image, '/images/units/unit-cover-4.svg') }}"
                                                    alt=""
                                                    loading="lazy"
                                                    class="h-7 w-7 shrink-0 rounded-[6px] object-contain"
                                                >
                                                <span class="whitespace-nowrap text-xs font-semibold">{{ $unit->localized('name') }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endfor
                            </div>
                        </div>
                    @endif

                    <div class="mt-7">
                        <a
                            href="{{ route('units.non-legal') . '#unit-kerja-khusus' }}"
                            wire:navigate
                            class="inline-flex min-h-[44px] items-center gap-2 rounded-[10px] border border-[#212529] px-5 py-2.5 text-sm font-semibold text-[#18181B] transition-colors hover:bg-[#212529] hover:text-white"
                        >
                            <span>{{ $isEn ? 'Learn More' : 'Lihat Selengkapnya' }}</span>
                            <x-public.icon name="arrow-right" :size="16" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endcomponent
